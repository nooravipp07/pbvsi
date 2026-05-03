<?php

namespace App\Http\Controllers;

use App\Models\KtaLog;
use App\Models\Club;
use App\Models\PesertaDidik;
use App\Services\KtaService;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KtaController extends Controller
{
    protected $ktaService;

    public function __construct(KtaService $ktaService)
    {
        $this->ktaService = $ktaService;
    }

    private function isAdminClub(): bool
    {
        return Auth::user()?->role === 'admin_club';
    }

    private function adminClubPesertaIds()
    {
        $adminClubId = (int) (Auth::user()?->id_club ?? 0);

        return PesertaDidik::query()
            ->where('id_club', $adminClubId)
            ->pluck('id');
    }

    private function adminClubCanAccessPeserta(int $pesertaId): bool
    {
        $adminClubId = (int) (Auth::user()?->id_club ?? 0);

        return PesertaDidik::query()
            ->where('id', $pesertaId)
            ->where('id_club', $adminClubId)
            ->exists();
    }

    public function index(Request $request)
    {
        // Only Superadmin & Admin Pengcab can access
        if (!in_array(Auth::user()->role, ['superadmin', 'admin_pengcab'])) {
            abort(403, 'Akses ditolak.');
        }

        // 1. Antrian Cetak: Atlet aktif yang belum punya KTA VALID
        $antrianCetak = PesertaDidik::with('club')
            ->where('status', 'aktif')
            ->whereDoesntHave('ktaLogs', function($q) {
                $q->where('status_kta', 'valid');
            })
            ->when($request->filled('id_club'), fn($q) => $q->where('id_club', $request->id_club))
            ->latest()
            ->get();

        // 2. Riwayat KTA
        $query = KtaLog::with(['peserta.club']);
        
        if ($request->filled('id_club')) {
            $query->whereHas('peserta', fn($q) => $q->where('id_club', $request->id_club));
        }

        if ($request->filled('status')) {
            $query->where('status_kta', $request->status);
        }

        $ktaLogs = $query->latest()->paginate(20)->withQueryString();
        $clubs = Club::where('status', 'aktif')->get();

        return view('kta.index', compact('antrianCetak', 'ktaLogs', 'clubs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peserta' => 'required|exists:peserta_didik,id'
        ]);

        try {
            if ($this->isAdminClub()) {
                $owned = $this->adminClubCanAccessPeserta((int) $request->id_peserta);
                if (!$owned) {
                    return back()->with('error', 'Anda hanya dapat menerbitkan KTA peserta di club Anda.');
                }
            }
            $this->ktaService->generateKta($request->id_peserta);
            return back()->with('success', 'KTA berhasil diterbitkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menerbitkan KTA: ' . $e->getMessage());
        }
    }

    public function download($id)
    {
        $kta = KtaLog::findOrFail($id);
        if ($this->isAdminClub()) {
            $owned = $this->adminClubCanAccessPeserta((int) $kta->id_peserta);
            if (!$owned) {
                abort(403, 'Unauthorized action.');
            }
        }
        
        // Always re-generate to ensure latest settings (Signature, Stamp, etc.) are applied
        $templateId = request()->integer('template_id');
        $pdf = $this->ktaService->generatePdf([$kta->id_peserta], $templateId ?: null);
        return $pdf->download("KTA_{$kta->no_kta}.pdf");
    }

    public function revoke($id)
    {
        $kta = KtaLog::findOrFail($id);
        if ($this->isAdminClub()) {
            $owned = $this->adminClubCanAccessPeserta((int) $kta->id_peserta);
            if (!$owned) {
                abort(403, 'Unauthorized action.');
            }
        }
        $kta->update(['status_kta' => 'dicabut']);
        return back()->with('success', 'KTA telah dicabut.');
    }

    public function cetakMasal(Request $request)
    {
        $ids = $request->ids;
        if (empty($ids)) return back()->with('error', 'Pilih KTA terlebih dahulu.');

        // Get peserta IDs from KTA Logs
        $pesertaIds = KtaLog::whereIn('id', $ids)->pluck('id_peserta')->toArray();
        if ($this->isAdminClub()) {
            $adminClubId = (int) (Auth::user()?->id_club ?? 0);
            $allowed = PesertaDidik::whereIn('id', $pesertaIds)
                ->where('id_club', $adminClubId)
                ->pluck('id')
                ->toArray();
            if (count($allowed) !== count($pesertaIds)) {
                return back()->with('error', 'Sebagian data tidak diizinkan untuk dicetak.');
            }
        }
        
        $templateId = $request->integer('template_id');
        $pdf = $this->ktaService->generatePdf($pesertaIds, $templateId ?: null);
        return $pdf->stream('KTA_Masal.pdf');
    }

    public function verify($token)
    {
        $peserta = PesertaDidik::with('club')
            ->where('qr_code_token', $token)
            ->first();

        if (!$peserta) {
            return view('kta.verify', ['error' => 'Data atlet tidak ditemukan dalam sistem database resmi PBVSI Kabupaten Bandung.']);
        }

        $kta = KtaLog::where('id_peserta', $peserta->id)
            ->where('status_kta', 'valid')
            ->whereDate('tgl_berlaku', '>=', now())
            ->latest()
            ->first();

        if (!$kta) {
            // Check if there's any KTA at all (maybe expired or revoked)
            $anyKta = KtaLog::where('id_peserta', $peserta->id)->latest()->first();
            if ($anyKta) {
                $status = ($anyKta->status_kta === 'dicabut') ? 'KTA DICABUT' : 'MASA BERLAKU HABIS';
                return view('kta.verify', [
                    'peserta' => $peserta,
                    'kta' => $anyKta,
                    'error' => "KTA ditemukan namun berstatus: $status."
                ]);
            }
            return view('kta.verify', [
                'peserta' => $peserta,
                'error' => 'KTA untuk atlet ini belum pernah diterbitkan.'
            ]);
        }

        $settings = Setting::where('group', 'kta')->pluck('value', 'key');
        return view('kta.verify', compact('peserta', 'kta', 'settings'));
    }
}

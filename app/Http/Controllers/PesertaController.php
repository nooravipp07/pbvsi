<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidik;
use App\Models\Club;
use App\Models\KtaLog;
use App\Models\Setting;
use App\Http\Requests\PesertaRequest;
use App\Helpers\NoRegHelper;
use App\Services\QrCodeService;
use App\Services\KtaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PesertaController extends Controller
{
    private function isAdminClub(): bool
    {
        return Auth::user()?->role === 'admin_club';
    }

    private function authorizeAdminClubPeserta(PesertaDidik $peserta): void
    {
        if (!$this->isAdminClub()) {
            return;
        }

        $adminClubId = (int) (Auth::user()?->id_club ?? 0);
        $isSameClub = (int) $peserta->id_club === $adminClubId;

        if (!$isSameClub) {
            abort(403, 'Admin Club hanya dapat mengakses peserta di club Anda.');
        }
    }

    public function __construct(
        private readonly KtaService $ktaService
    ) {}

    /**
     * Handle peserta mutation to a different club.
     * Old KTA records are removed, then participant is queued for re-verification.
     */
    private function handleMutasiKlub(PesertaDidik $peserta, int $newClubId): void
    {
        // Remove historical generated KTA files before deleting logs.
        $peserta->ktaLogs()
            ->whereNotNull('file_kta_path')
            ->pluck('file_kta_path')
            ->each(function ($path) {
                if (is_string($path) && $path !== '') {
                    Storage::disk('local')->delete($path);
                }
            });

        // Remove old KTA traces from previous club.
        $peserta->ktaLogs()->delete();

        $peserta->update([
            'id_club' => $newClubId,
            'no_registrasi' => NoRegHelper::generateNomorRegistrasi($newClubId),
            'qr_code_token' => QrCodeService::generateToken(),
            'tgl_registrasi' => now(),
            'status' => 'pending',
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PesertaDidik::with('club');

        if ($this->isAdminClub()) {
            $adminClubId = (int) (Auth::user()?->id_club ?? 0);
            $query->where('id_club', $adminClubId);
        }

        // Filters
        if ($request->filled('id_club')) {
            $query->byClub($request->id_club);
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('posisi')) {
            $query->where('posisi_bermain', $request->posisi);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('no_registrasi', 'LIKE', "%{$search}%")
                  ->orWhere('nisn', 'LIKE', "%{$search}%");
            });
        }

        $pesertas = $query->latest()->paginate(20)->withQueryString();
        $clubs = $this->isAdminClub()
            ? Club::where('id', Auth::user()->id_club)->get()
            : Club::all();

        return view('peserta.index', compact('pesertas', 'clubs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        if ($user?->role === 'admin_club' && $user->id_club) {
            $clubs = Club::where('status', 'aktif')->where('id', $user->id_club)->get();
        } else {
            $clubs = Club::where('status', 'aktif')->get();
        }
        return view('peserta.create', compact('clubs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PesertaRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            if (Auth::user()?->role === 'admin_club') {
                $data['id_club'] = Auth::user()->id_club;
            }
            
            // Handle Photo
            if ($request->hasFile('foto')) {
                $data['foto_path'] = $request->file('foto')->store('photos', 'public');
            }

            // Technical Data
            $data['no_registrasi'] = NoRegHelper::generateNomorRegistrasi($data['id_club']);
            $data['qr_code_token'] = QrCodeService::generateToken();
            $data['tgl_registrasi'] = now();
            $data['created_by'] = Auth::id();
            $data['status'] = 'pending'; // Default status

            $peserta = PesertaDidik::create($data);

            DB::commit();
            return redirect()->route('peserta.index')->with('success', 'Pendaftaran Peserta Berhasil. Menunggu persetujuan Admin Pengcab.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi Kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PesertaDidik $pesertum)
    {
        $this->authorizeAdminClubPeserta($pesertum);
        $pesertum->load(['club', 'creator']);
        $ktaLogs = KtaLog::where('id_peserta', $pesertum->id)->latest()->get();
        
        return view('peserta.show', compact('pesertum', 'ktaLogs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PesertaDidik $pesertum)
    {
        $this->authorizeAdminClubPeserta($pesertum);
        $user = Auth::user();
        if ($user?->role === 'admin_club' && $user->id_club) {
            $clubs = Club::where('status', 'aktif')->where('id', $user->id_club)->get();
        } else {
            $clubs = Club::where('status', 'aktif')->get();
        }
        return view('peserta.edit', compact('pesertum', 'clubs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PesertaRequest $request, PesertaDidik $pesertum)
    {
        $this->authorizeAdminClubPeserta($pesertum);
        try {
            DB::beginTransaction();

            $data = $request->validated();

            if (Auth::user()?->role === 'admin_club') {
                $data['id_club'] = Auth::user()->id_club;
            }

            // Handle Photo
            if ($request->hasFile('foto')) {
                if ($pesertum->foto_path) {
                    Storage::disk('public')->delete($pesertum->foto_path);
                }
                $data['foto_path'] = $request->file('foto')->store('photos', 'public');
            }

            $clubChanged = (int) $pesertum->id_club !== (int) $data['id_club'];

            if ($clubChanged) {
                // Update biodata first, keep old club until mutasi process finalizes.
                $dataNonClub = $data;
                unset($dataNonClub['id_club']);

                $pesertum->fill($dataNonClub);
                $pesertum->save();

                $this->handleMutasiKlub($pesertum, (int) $data['id_club']);
            } else {
                $pesertum->update($data);
            }

            DB::commit();
            $message = $clubChanged
                ? 'Mutasi peserta berhasil. Data KTA lama dihapus, status kembali pending untuk verifikasi dan penerbitan KTA ulang.'
                : 'Data Peserta Berhasil Diperbarui.';
            return redirect()->route('peserta.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi Kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PesertaDidik $pesertum)
    {
        $this->authorizeAdminClubPeserta($pesertum);
        // Soft Check: Cannot delete if has active KTA
        $hasActiveKta = KtaLog::where('id_peserta', $pesertum->id)
            ->where('status_kta', 'valid')
            ->exists();

        if ($hasActiveKta) {
            return back()->with('error', 'Tidak dapat menghapus peserta dengan KTA aktif.');
        }

        try {
            if ($pesertum->foto_path) {
                Storage::disk('public')->delete($pesertum->foto_path);
            }
            $pesertum->delete();
            return redirect()->route('peserta.index')->with('success', 'Data Peserta Berhasil Dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi Kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Public Verification endpoint for QR
     */
    public function verify($token)
    {
        $peserta = PesertaDidik::with('club')->where('qr_code_token', $token)->firstOrFail();
        
        return view('peserta.verify', compact('peserta'));
    }

    /**
     * Print KTA for single member
     */
    public function cetakKta($id)
    {
        $peserta = PesertaDidik::findOrFail($id);
        $this->authorizeAdminClubPeserta($peserta);
        $templateId = request()->integer('template_id');
        $pdf = $this->ktaService->generatePdf([$peserta->id], $templateId ?: null);
        return $pdf->download("KTA_{$peserta->nama_lengkap}.pdf");
    }

    /**
     * Bulk print KTA (4 per A4 Landscape)
     */
    public function cetakMasal(Request $request)
    {
        $ids = $request->ids; // Array of peserta IDs from checkbox
        if (empty($ids)) return back()->with('error', 'Pilih peserta terlebih dahulu.');
        $templateId = $request->integer('template_id');
        $pdf = $this->ktaService->generatePdf($ids, $templateId ?: null);
        return $pdf->stream('KTA_Masal.pdf');
    }
}

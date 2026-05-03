<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidik;
use App\Models\Club;
use App\Models\KtaLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isClubAdmin = $user->role === 'admin_club';
        
        // 1. Base Stats
        if ($isClubAdmin) {
            $stats = [
                'total_atlet' => PesertaDidik::where('id_club', $user->id_club)->count(),
                'atlet_aktif' => PesertaDidik::where('id_club', $user->id_club)->where('status', 'aktif')->count(),
                'atlet_pending' => PesertaDidik::where('id_club', $user->id_club)->where('status', 'pending')->count(),
                'mutasi_pending' => \App\Models\MutasiAtlet::where('id_club_asal', $user->id_club)->where('status', 'pending')->count(),
            ];
            
            $pesertaQuery = PesertaDidik::where('id_club', $user->id_club);
        } else {
            $stats = [
                'total_atlet' => PesertaDidik::count(),
                'atlet_aktif' => PesertaDidik::where('status', 'aktif')->count(),
                'total_club' => Club::count(),
                'club_pending' => Club::where('status', 'pending')->count(),
                'atlet_pending' => PesertaDidik::where('status', 'pending')->count(),
                'mutasi_pending' => \App\Models\MutasiAtlet::where('status', 'pending')->count(),
            ];
            
            $pesertaQuery = PesertaDidik::query();
        }

        // 2. Charts Data
        $kecamatanData = (clone $pesertaQuery)
            ->select('kecamatan', DB::raw('count(*) as total'))
            ->groupBy('kecamatan')
            ->get();

        $posisiData = (clone $pesertaQuery)
            ->select('posisi_bermain', DB::raw('count(*) as total'))
            ->whereNotNull('posisi_bermain')
            ->groupBy('posisi_bermain')
            ->get();

        // 3. Pending List (for Admin/Superadmin)
        $pendingPesertas = [];
        $pendingClubs = [];
        if (!$isClubAdmin) {
            $pendingPesertas = PesertaDidik::with('club')->where('status', 'pending')->latest()->limit(5)->get();
            $pendingClubs = Club::where('status', 'pending')->latest()->limit(5)->get();
        }

        return view('dashboard', compact('stats', 'kecamatanData', 'posisiData', 'pendingPesertas', 'pendingClubs'));
    }

    public function verifikasiPeserta(Request $request, $id)
    {
        $peserta = PesertaDidik::findOrFail($id);
        $peserta->update(['status' => 'aktif']);

        return back()->with('success', "Peserta {$peserta->nama_lengkap} berhasil diverifikasi.");
    }

    public function tolakPeserta(Request $request, $id)
    {
        $peserta = PesertaDidik::findOrFail($id);
        $peserta->update(['status' => 'nonaktif']);

        return back()->with('info', "Pendaftaran {$peserta->nama_lengkap} telah ditolak.");
    }
}

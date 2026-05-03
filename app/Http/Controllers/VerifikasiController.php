<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidik;
use App\Models\Club;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $pesertas = PesertaDidik::with('club')
            ->where('status', 'pending')
            ->when($request->filled('id_club'), fn($q) => $q->where('id_club', $request->id_club))
            ->when($request->filled('search'), fn($q) => $q->where(function($q2) use ($request) {
                $q2->where('nama_lengkap', 'like', '%' . $request->search . '%')
                   ->orWhere('no_registrasi', 'like', '%' . $request->search . '%');
            }))
            ->latest()->paginate(15, ['*'], 'p_page')->withQueryString();

        $clubs_pending = Club::where('status', 'pending')
            ->when($request->filled('search_club'), fn($q) => $q->where('nama_club', 'like', '%' . $request->search_club . '%'))
            ->latest()->paginate(15, ['*'], 'c_page')->withQueryString();

        $clubs = Club::where('status', 'aktif')->get();

        return view('verifikasi.index', compact('pesertas', 'clubs_pending', 'clubs'));
    }

    public function setujui(Request $request, $id)
    {
        $peserta = PesertaDidik::findOrFail($id);
        $peserta->update(['status' => 'aktif']);

        return back()->with('success', "Pendaftaran {$peserta->nama_lengkap} berhasil disetujui.");
    }

    public function tolak(Request $request, $id)
    {
        $peserta = PesertaDidik::findOrFail($id);
        $peserta->update(['status' => 'nonaktif']);

        return back()->with('info', "Pendaftaran {$peserta->nama_lengkap} telah ditolak.");
    }

    public function setujuiClub(Request $request, $id)
    {
        $club = Club::findOrFail($id);
        $club->update(['status' => 'aktif']);

        return back()->with('success', "Pendaftaran Club {$club->nama_club} berhasil disetujui.");
    }

    public function tolakClub(Request $request, $id)
    {
        $club = Club::findOrFail($id);
        $club->update(['status' => 'nonaktif']);

        return back()->with('info', "Pendaftaran Club {$club->nama_club} telah ditolak.");
    }
}

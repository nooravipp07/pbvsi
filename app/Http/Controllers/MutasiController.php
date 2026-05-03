<?php

namespace App\Http\Controllers;

use App\Models\MutasiAtlet;
use App\Models\PesertaDidik;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    public function index()
    {
        $query = MutasiAtlet::with(['peserta', 'clubAsal', 'clubTujuan', 'requester']);

        if (Auth::user()->role === 'admin_club') {
            $clubId = Auth::user()->id_club;
            $query->where(function($q) use ($clubId) {
                $q->where('id_club_asal', $clubId)
                  ->orWhere('id_club_tujuan', $clubId);
            });
        }

        $mutasi = $query->latest()->paginate(10);

        return view('mutasi.index', compact('mutasi'));
    }

    public function create(Request $request)
    {
        $peserta = PesertaDidik::findOrFail($request->peserta_id);
        
        // Ensure only the club admin of the athlete can request mutation
        if (Auth::user()->role === 'admin_club' && $peserta->id_club !== Auth::user()->id_club) {
            abort(403, 'Unauthorized action.');
        }

        $clubs = Club::where('id', '!=', $peserta->id_club)->where('status', 'aktif')->get();

        return view('mutasi.create', compact('peserta', 'clubs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peserta' => 'required|exists:peserta_didik,id',
            'jenis_mutasi' => 'required|in:pindah,keluar,pinjam',
            'id_club_tujuan' => 'required_if:jenis_mutasi,pindah,pinjam|nullable|exists:clubs,id',
            'tgl_mutasi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $peserta = PesertaDidik::findOrFail($request->id_peserta);

        MutasiAtlet::create([
            'id_peserta' => $request->id_peserta,
            'jenis_mutasi' => $request->jenis_mutasi,
            'id_club_asal' => $peserta->id_club,
            'id_club_tujuan' => $request->id_club_tujuan,
            'tgl_mutasi' => $request->tgl_mutasi,
            'keterangan' => $request->keterangan,
            'status' => 'pending',
            'requested_by' => Auth::id(),
        ]);

        return redirect()->route('mutasi.index')->with('success', 'Permohonan mutasi berhasil diajukan.');
    }

    public function approve(Request $request, MutasiAtlet $mutasi)
    {
        if (!in_array(Auth::user()->role, ['superadmin', 'admin_pengcab'])) {
            abort(403, 'Unauthorized action.');
        }

        DB::transaction(function () use ($mutasi, $request) {
            $mutasi->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'catatan_admin' => $request->catatan_admin,
            ]);

            $peserta = $mutasi->peserta;

            // 1. Cabut KTA lama jika ada (karena data club/status akan berubah)
            \App\Models\KtaLog::where('id_peserta', $peserta->id)
                ->where('status_kta', 'valid')
                ->update(['status_kta' => 'dicabut']);
            
            if ($mutasi->jenis_mutasi === 'pindah') {
                // Update ke Club Baru, tapi status PENDING agar diverifikasi ulang & cetak KTA baru
                $peserta->update([
                    'id_club' => $mutasi->id_club_tujuan,
                    'status' => 'pending' 
                ]);
            } elseif ($mutasi->jenis_mutasi === 'keluar') {
                // Status keluar, tetap ada di database untuk history
                $peserta->update(['status' => 'keluar']);
            } elseif ($mutasi->jenis_mutasi === 'pinjam') {
                // Status pinjam, masuk ke proses verifikasi ulang untuk KTA sementara/pinjam
                $peserta->update(['status' => 'pending']);
            }
        });

        return redirect()->route('mutasi.index')->with('success', 'Permohonan mutasi disetujui. Peserta sekarang masuk ke antrian verifikasi untuk penerbitan KTA baru.');
    }

    public function reject(Request $request, MutasiAtlet $mutasi)
    {
        if (!in_array(Auth::user()->role, ['superadmin', 'admin_pengcab'])) {
            abort(403, 'Unauthorized action.');
        }

        $mutasi->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('mutasi.index')->with('success', 'Permohonan mutasi telah ditolak.');
    }
}

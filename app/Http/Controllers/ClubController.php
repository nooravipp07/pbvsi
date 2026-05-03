<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubPelatih;
use App\Http\Requests\ClubRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ClubController extends Controller
{
    private function isAdminClub(): bool
    {
        return Auth::user()?->role === 'admin_club';
    }

    private function authorizeAdminClub(Club $club): void
    {
        if (!$this->isAdminClub()) {
            return;
        }

        $adminClubId = Auth::user()?->id_club;
        if (!$adminClubId || (int) $club->id !== (int) $adminClubId) {
            abort(403, 'Admin Club hanya dapat mengakses club miliknya sendiri.');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Club::query();

        if ($this->isAdminClub()) {
            $adminClubId = Auth::user()?->id_club;
            if (!$adminClubId) {
                $clubs = Club::query()->whereRaw('1 = 0')->paginate(15);
                return view('club.index', compact('clubs'));
            }
            $query->where('id', $adminClubId);
        }

        // Filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_club', 'LIKE', "%{$search}%")
                  ->orWhere('kode_club', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', 'LIKE', "%{$request->kecamatan}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clubs = $query->paginate(15)->withQueryString();

        return view('club.index', compact('clubs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if ($this->isAdminClub()) {
            return redirect()->route('club.index')->with('error', 'Admin Club tidak dapat menambahkan club baru.');
        }
        return view('club.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClubRequest $request)
    {
        if ($this->isAdminClub()) {
            return redirect()->route('club.index')->with('error', 'Admin Club tidak dapat menambahkan club baru.');
        }
        try {
            DB::beginTransaction();

            // Handle logo upload
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
            }

            // Create club
            $club = Club::create([
                'kode_club' => strtoupper($request->kode_club),
                'nama_club' => $request->nama_club,
                'nama_singkat' => $request->nama_singkat,
                'nama_ketua' => $request->nama_ketua,
                'alamat_domisili' => $request->alamat_domisili,
                'dasar_hukum' => $request->dasar_hukum,
                'alamat_latihan' => $request->alamat_latihan,
                'kepemilikan_lapangan' => $request->kepemilikan_lapangan,
                'kecamatan' => $request->kecamatan,
                'no_telp_club' => $request->no_telp_club,
                'tgl_berdiri' => $request->tgl_berdiri,
                'status' => 'pending', // Default to pending for approval
                'logo_path' => $logoPath,
            ]);

            // Create pelatih
            if ($request->has('pelatih')) {
                foreach ($request->pelatih as $index => $pelatihData) {
                    if (!empty($pelatihData['nama_pelatih'])) {
                        ClubPelatih::create([
                            'id_club' => $club->id,
                            'nama_pelatih' => $pelatihData['nama_pelatih'],
                            'urutan' => $index + 1,
                            'status' => $pelatihData['status'] ?? 'aktif',
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('club.index')->with('success', 'Club berhasil didaftarkan dan menunggu persetujuan Admin Pengcab.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal mendaftarkan club: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Club $club)
    {
        $this->authorizeAdminClub($club);
        $club->load(['pelatih']);
        
        // Statistik atlet dari tabel peserta_didik
        $stats = [
            'total_atlet' => \App\Models\PesertaDidik::where('id_club', $club->id)->count(),
            'atlet_aktif' => \App\Models\PesertaDidik::where('id_club', $club->id)->where('status', 'aktif')->count(),
            'total_pelatih' => $club->pelatih()->count(),
        ];

        return view('club.show', compact('club', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Club $club)
    {
        $this->authorizeAdminClub($club);
        $club->load('pelatih');
        return view('club.edit', compact('club'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClubRequest $request, Club $club)
    {
        $this->authorizeAdminClub($club);
        try {
            DB::beginTransaction();

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo
                if ($club->logo_path) {
                    Storage::disk('public')->delete($club->logo_path);
                }
                $club->logo_path = $request->file('logo')->store('logos', 'public');
            }

            // Update club data
            $club->update([
                'kode_club' => strtoupper($request->kode_club),
                'nama_club' => $request->nama_club,
                'nama_singkat' => $request->nama_singkat,
                'nama_ketua' => $request->nama_ketua,
                'alamat_domisili' => $request->alamat_domisili,
                'dasar_hukum' => $request->dasar_hukum,
                'alamat_latihan' => $request->alamat_latihan,
                'kepemilikan_lapangan' => $request->kepemilikan_lapangan,
                'kecamatan' => $request->kecamatan,
                'no_telp_club' => $request->no_telp_club,
                'tgl_berdiri' => $request->tgl_berdiri,
                'status' => $request->status ?? $club->status,
            ]);

            // Update pelatih
            if ($request->has('pelatih')) {
                // Delete existing pelatih
                $club->pelatih()->delete();
                
                // Create new pelatih
                foreach ($request->pelatih as $index => $pelatihData) {
                    if (!empty($pelatihData['nama_pelatih'])) {
                        ClubPelatih::create([
                            'id_club' => $club->id,
                            'nama_pelatih' => $pelatihData['nama_pelatih'],
                            'urutan' => $index + 1,
                            'status' => $pelatihData['status'] ?? 'aktif',
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('club.index')->with('success', 'Data club berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Club $club)
    {
        if ($this->isOperator()) {
            return redirect()->route('club.index')->with('error', 'Operator tidak dapat menghapus club.');
        }
        try {
            // Debug logging
            Log::info('=== CLUB DELETE PROCESS STARTED ===', [
                'club_id' => $club->id,
                'club_name' => $club->nama_club,
                'timestamp' => now()->toDateTimeString()
            ]);

            // Cek apakah ada peserta aktif
            $hasActiveParticipants = DB::table('peserta_didik')
                ->where('id_club', $club->id)
                ->where('status', 'aktif')
                ->exists();

            Log::info('Active participants check', [
                'club_id' => $club->id,
                'has_active' => $hasActiveParticipants
            ]);

            if ($hasActiveParticipants) {
                Log::warning('Delete blocked: active participants found', [
                    'club_id' => $club->id
                ]);
                return back()->with('error', 'Tidak dapat menghapus club yang masih memiliki peserta aktif.');
            }

            DB::beginTransaction();
            Log::info('Transaction started', ['club_id' => $club->id]);

            // Hapus pelatih terkait
            $pelatihCount = DB::table('club_pelatih')->where('id_club', $club->id)->count();
            Log::info('Deleting pelatih', ['club_id' => $club->id, 'count' => $pelatihCount]);
            DB::table('club_pelatih')->where('id_club', $club->id)->delete();

            // Hapus peserta terkait
            $pesertaCount = DB::table('peserta_didik')->where('id_club', $club->id)->count();
            Log::info('Deleting peserta', ['club_id' => $club->id, 'count' => $pesertaCount]);
            DB::table('peserta_didik')->where('id_club', $club->id)->delete();

            // Hapus logo jika ada
            if ($club->logo_path) {
                Log::info('Deleting logo', ['logo_path' => $club->logo_path]);
                $deleted = Storage::disk('public')->delete($club->logo_path);
                Log::info('Logo deletion result', ['deleted' => $deleted, 'path' => $club->logo_path]);
            }

            // Hapus club
            Log::info('Deleting club', ['club_id' => $club->id]);
            $club->delete();

            DB::commit();
            Log::info('=== CLUB DELETE PROCESS COMPLETED SUCCESSFULLY ===', [
                'club_id' => $club->id,
                'timestamp' => now()->toDateTimeString()
            ]);

            return redirect()->route('club.index')->with('success', 'Club berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('=== CLUB DELETE PROCESS FAILED ===', [
                'club_id' => $club->id ?? 'unknown',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Gagal menghapus club: ' . $e->getMessage());
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubPelatih;
use App\Http\Requests\ClubRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClubController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Club::query();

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
        return view('club.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClubRequest $request)
    {
        try {
            $clubData = $request->validated();
            $clubData['kode_club'] = strtoupper($clubData['kode_club']);
            
            DB::beginTransaction();
            
            // Handle logo upload if present
            if ($request->hasFile('logo')) {
                $clubData['logo_path'] = $request->file('logo')->store('logos', 'public');
            }

            $club = Club::create($clubData);

            // Save pelatih (max 5)
            if ($request->has('nama_pelatih')) {
                foreach ($request->nama_pelatih as $index => $nama) {
                    if (!empty($nama)) {
                        ClubPelatih::create([
                            'id_club' => $club->id,
                            'nama_pelatih' => $nama,
                            'urutan' => $request->urutan_pelatih[$index] ?? ($index + 1),
                            'status' => 'aktif'
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('club.index')->with('success', 'Club berhasil didaftarkan.');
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
        $club->load('pelatih');
        return view('club.edit', compact('club'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClubRequest $request, Club $club)
    {
        try {
            DB::beginTransaction();

            $clubData = $request->validated();

            if ($request->hasFile('logo')) {
                // Delete old logo
                if ($club->logo_path) {
                    Storage::disk('public')->delete($club->logo_path);
                }
                $clubData['logo_path'] = $request->file('logo')->store('logos', 'public');
            }

            $club->update($clubData);

            // Sync pelatih: simple approach delete and recreate
            $club->pelatih()->delete();
            if ($request->has('nama_pelatih')) {
                foreach ($request->nama_pelatih as $index => $nama) {
                    if (!empty($nama)) {
                        ClubPelatih::create([
                            'id_club' => $club->id,
                            'nama_pelatih' => $nama,
                            'urutan' => $request->urutan_pelatih[$index] ?? ($index + 1),
                            'status' => 'aktif'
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
        // Soft check: can't delete if there are active participants
        // Assuming PesertaDidik has id_club and status
        $hasActiveParticipants = DB::table('peserta_didik')
            ->where('id_club', $club->id)
            ->where('status', 'aktif')
            ->exists();

        if ($hasActiveParticipants) {
            return back()->with('error', 'Tidak dapat menghapus club yang masih memiliki peserta aktif.');
        }

        try {
            if ($club->logo_path) {
                Storage::disk('public')->delete($club->logo_path);
            }
            $club->delete();
            return redirect()->route('club.index')->with('success', 'Club berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus club: ' . $e->getMessage());
        }
    }
}

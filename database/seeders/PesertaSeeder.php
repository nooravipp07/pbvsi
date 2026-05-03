<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\PesertaDidik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PesertaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clubs = Club::all();
        $superAdmin = User::where('role', 'superadmin')->first();

        foreach ($clubs as $club) {
            for ($i = 1; $i <= 5; $i++) {
                $year = date('Y');
                $sequence = str_pad($i, 4, '0', STR_PAD_LEFT);
                $noReg = "PBVSI-KBB-{$club->kode_club}-{$year}-{$sequence}";

                PesertaDidik::updateOrCreate(
                    ['no_registrasi' => $noReg],
                    [
                        'tgl_registrasi' => now(),
                        // Deterministic for repeatable seeding & avoiding unique collisions
                        'nik' => str_pad((string) (3200000000000000 + ($club->id * 1000) + $i), 16, '0', STR_PAD_LEFT),
                        'nama_lengkap' => "Atlet {$i} {$club->nama_singkat}",
                        'jenis_kelamin' => $i % 2 == 0 ? 'P' : 'L',
                        'tempat_lahir' => 'Bandung',
                        'tgl_lahir' => '2010-01-01',
                        'agama' => 'Islam',
                        'nisn' => str_pad((string) (1000000000 + ($club->id * 1000) + $i), 10, '0', STR_PAD_LEFT),
                        'alamat_lengkap' => 'Alamat dummy no ' . $i,
                        'desa_kelurahan' => 'Desa Dummy',
                        'kecamatan' => $club->kecamatan,
                        'kabupaten_kota' => 'Bandung Barat',
                        'no_telp' => '08' . str_pad((string) (($club->id * 1000000) + ($i * 12345)), 9, '0', STR_PAD_LEFT),
                        'nama_orang_tua' => 'Ortu ' . $i,
                        'no_telp_ortu' => '08' . str_pad((string) (($club->id * 1000000) + ($i * 54321)), 9, '0', STR_PAD_LEFT),
                        'posisi_bermain' => ['Setter', 'Libero', 'Spiker', 'Blocker'][($i - 1) % 4],
                        'foto_path' => 'photos/dummy.jpg',
                        'id_club' => $club->id,
                        'status' => 'aktif',
                        'tgl_berlaku_sd' => now()->addYears(2),
                        'qr_code_token' => Str::random(64),
                        'created_by' => $superAdmin?->id,
                    ]
                );
            }
        }
    }
}

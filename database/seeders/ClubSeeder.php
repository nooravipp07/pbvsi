<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\ClubPelatih;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clubs = [
            [
                'kode_club' => 'MJY',
                'nama_club' => 'Maju Jaya Volley',
                'nama_singkat' => 'MJV',
                'nama_ketua' => 'Budi Santoso',
                'alamat_domisili' => 'Jl. Raya Padalarang No. 123',
                'dasar_hukum' => 'SK-001/MJV/2024',
                'alamat_latihan' => 'GOR Padalarang',
                'kepemilikan_lapangan' => 'sewa',
                'kecamatan' => 'Padalarang',
                'status' => 'aktif',
            ],
            [
                'kode_club' => 'GLX',
                'nama_club' => 'Galaxy Stars',
                'nama_singkat' => 'GXS',
                'nama_ketua' => 'Agus Hermawan',
                'alamat_domisili' => 'Kec. Ngamprah, Kab. Bandung Barat',
                'dasar_hukum' => 'SK-042/GXS/2023',
                'alamat_latihan' => 'Lapangan Galaxy Ngamprah',
                'kepemilikan_lapangan' => 'milik_sendiri',
                'kecamatan' => 'Ngamprah',
                'status' => 'aktif',
            ],
            [
                'kode_club' => 'TRD',
                'nama_club' => 'Tornado Volley Club',
                'nama_singkat' => 'TRD',
                'nama_ketua' => 'Dedi Mulyadi',
                'alamat_domisili' => 'Lembang, Bandung Barat',
                'dasar_hukum' => 'SK-010/TRD/2025',
                'alamat_latihan' => 'GOR Lembang',
                'kepemilikan_lapangan' => 'sewa',
                'kecamatan' => 'Lembang',
                'status' => 'aktif',
            ],
        ];

        foreach ($clubs as $clubData) {
            $club = Club::updateOrCreate(
                ['kode_club' => $clubData['kode_club']],
                $clubData
            );

            // Seed 2 pelatih per club
            for ($i = 1; $i <= 2; $i++) {
                ClubPelatih::updateOrCreate(
                    [
                        'id_club' => $club->id,
                        'urutan' => $i,
                    ],
                    [
                        'nama_pelatih' => 'Pelatih ' . $i . ' ' . $club->nama_singkat,
                        'status' => 'aktif',
                    ]
                );
            }
        }
    }
}

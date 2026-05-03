<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Admin
        User::updateOrCreate(
            ['email' => 'admin@pbvsi-kbb.id'],
            [
                'name' => 'Super Admin PBVSI',
                'password' => Hash::make('pbvsi2025'),
                'role' => 'superadmin',
                'is_active' => 1,
            ]
        );

        // 2. Admin Pengcab
        User::updateOrCreate(
            ['email' => 'pengcab@pbvsi-kbb.id'],
            [
                'name' => 'Admin Pengcab Bandung',
                'password' => Hash::make('pbvsi2025'),
                'role' => 'admin_pengcab',
                'is_active' => 1,
            ]
        );

        // 3. Admin Club (Maju Jaya)
        $club = \App\Models\Club::where('kode_club', 'MJY')->first();
        User::updateOrCreate(
            ['email' => 'club@maju-jaya.id'],
            [
                'name' => 'Admin Club Maju Jaya',
                'password' => Hash::make('pbvsi2025'),
                'role' => 'admin_club',
                'id_club' => $club ? $club->id : null,
                'is_active' => 1,
            ]
        );
    }
}

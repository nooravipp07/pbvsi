<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create SuperAdmin
        User::create([
            'name' => 'Super Admin PBVSI',
            'email' => 'superadmin@pbvsi.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'is_active' => 1,
        ]);

        // Create Admin example
        User::create([
            'name' => 'Admin Pengcab',
            'email' => 'admin@pbvsi.com',
            'password' => Hash::make('password'),
            'role' => 'admin_pengcab',
            'is_active' => 1,
        ]);

        // Create Admin Club example
        User::create([
            'name' => 'Admin Club',
            'email' => 'operator@pbvsi.com',
            'password' => Hash::make('password'),
            'role' => 'admin_club',
            'is_active' => 1,
        ]);
    }
}

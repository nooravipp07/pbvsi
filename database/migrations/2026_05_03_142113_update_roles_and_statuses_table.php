<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update User Roles
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'admin_pengcab', 'admin_club') NOT NULL DEFAULT 'admin_club'");

        // Copy and map existing roles
        DB::table('users')->where('role', 'operator')->update(['role' => 'admin_club']);
        DB::table('users')->where('role', 'admin')->update(['role' => 'admin_pengcab']); 

        // Update Club Status
        DB::statement("ALTER TABLE clubs MODIFY COLUMN status ENUM('aktif', 'nonaktif', 'pending') NOT NULL DEFAULT 'pending'");

        // Update Peserta Status
        DB::statement("ALTER TABLE peserta_didik MODIFY COLUMN status ENUM('aktif', 'nonaktif', 'pending', 'pindah', 'keluar', 'pinjam') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert User Roles
        DB::table('users')->where('role', 'admin_club')->update(['role' => 'operator']);
        DB::table('users')->where('role', 'admin_pengcab')->update(['role' => 'admin']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'operator') NOT NULL DEFAULT 'operator'");

        // Revert Club Status
        DB::table('clubs')->where('status', 'pending')->update(['status' => 'nonaktif']);
        DB::statement("ALTER TABLE clubs MODIFY COLUMN status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif'");

        // Revert Peserta Status
        DB::table('peserta_didik')->whereIn('status', ['pindah', 'pinjam'])->update(['status' => 'aktif']);
        DB::table('peserta_didik')->where('status', 'keluar')->update(['status' => 'nonaktif']);
        DB::statement("ALTER TABLE peserta_didik MODIFY COLUMN status ENUM('aktif', 'nonaktif', 'pending') NOT NULL DEFAULT 'pending'");
    }
};

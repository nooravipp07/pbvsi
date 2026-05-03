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
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_club', 10)->unique();
            $table->string('nama_club', 100);
            $table->string('nama_singkat', 30)->nullable();
            $table->string('nama_ketua', 100);
            $table->text('alamat_domisili');
            $table->string('dasar_hukum', 255)->nullable();
            $table->text('alamat_latihan');
            $table->enum('kepemilikan_lapangan', ['sewa', 'milik_sendiri']);
            $table->string('kecamatan', 60);
            $table->string('no_telp_club', 20)->nullable();
            $table->string('logo_path', 255)->nullable();
            $table->date('tgl_berdiri')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};

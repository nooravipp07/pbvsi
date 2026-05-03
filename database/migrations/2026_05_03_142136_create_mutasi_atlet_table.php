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
        Schema::create('mutasi_atlet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_peserta')->constrained('peserta_didik')->onDelete('cascade');
            $table->enum('jenis_mutasi', ['pindah', 'keluar', 'pinjam']);
            $table->foreignId('id_club_asal')->constrained('clubs');
            $table->foreignId('id_club_tujuan')->nullable()->constrained('clubs');
            $table->date('tgl_mutasi');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('requested_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_atlet');
    }
};

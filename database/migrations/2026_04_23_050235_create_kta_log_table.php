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
        Schema::create('kta_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_peserta')->constrained('peserta_didik');
            $table->string('no_kta', 25)->unique();
            $table->date('tgl_terbit');
            $table->date('tgl_berlaku');
            $table->string('diterbitkan_oleh', 100);
            $table->string('jabatan_ttd', 100);
            $table->string('file_kta_path', 255)->nullable();
            $table->enum('status_kta', ['valid', 'kadaluarsa', 'dicabut'])->default('valid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kta_log');
    }
};

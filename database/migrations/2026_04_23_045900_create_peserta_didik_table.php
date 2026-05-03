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
        Schema::create('peserta_didik', function (Blueprint $table) {
            $table->id();
            $table->string('no_registrasi', 25)->unique();
            $table->date('tgl_registrasi');
            $table->string('nik', 255)->unique(); // Encrypted AES-256
            $table->string('nama_lengkap', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 60);
            $table->date('tgl_lahir');
            $table->string('agama', 20);
            $table->string('nisn', 10)->unique()->nullable();
            $table->text('alamat_lengkap');
            $table->string('rt_rw', 10)->nullable();
            $table->string('desa_kelurahan', 60);
            $table->string('kecamatan', 60);
            $table->string('kabupaten_kota', 60);
            $table->string('kode_pos', 10)->nullable();
            $table->string('no_telp', 20);
            $table->string('email', 100)->nullable();
            $table->string('nama_orang_tua', 100);
            $table->string('no_telp_ortu', 20);
            $table->smallInteger('tinggi_badan')->nullable();
            $table->smallInteger('berat_badan')->nullable();
            $table->string('posisi_bermain', 40)->nullable();
            $table->string('foto_path', 255);
            $table->foreignId('id_club')->constrained('clubs');
            $table->enum('status', ['aktif', 'nonaktif', 'pending'])->default('pending');
            $table->date('tgl_berlaku_sd');
            $table->string('qr_code_token', 64)->unique()->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_didik');
    }
};

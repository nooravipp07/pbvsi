<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\PesertaDidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifikasiQrTest extends TestCase
{
    use RefreshDatabase;

    protected $peserta;

    protected function setUp(): void
    {
        parent::setUp();
        $club = Club::create([
            'kode_club' => 'MJY',
            'nama_club' => 'Maju Jaya',
            'nama_ketua' => 'Budi',
            'alamat_domisili' => 'Alamat',
            'alamat_latihan' => 'GOR',
            'kepemilikan_lapangan' => 'sewa',
            'kecamatan' => 'Lembang',
            'status' => 'aktif'
        ]);

        $this->peserta = PesertaDidik::create([
            'no_registrasi' => 'PBVSI-KBB-MJY-2026-0001',
            'tgl_registrasi' => now(),
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Atlet Terverifikasi',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tgl_lahir' => '2010-01-01',
            'agama' => 'Islam',
            'nisn' => '1234567890',
            'alamat_lengkap' => 'Jl. Alamat',
            'desa_kelurahan' => 'Desa',
            'kecamatan' => 'Lembang',
            'kabupaten_kota' => 'Bandung Barat',
            'no_telp' => '08123456789',
            'nama_orang_tua' => 'Ortu',
            'no_telp_ortu' => '08123456789',
            'id_club' => $club->id,
            'status' => 'aktif',
            'tgl_berlaku_sd' => now()->addYear(),
            'qr_code_token' => 'valid-token-123',
            'foto_path' => 'photos/atlet.jpg'
        ]);
    }

    public function test_qr_valid_menampilkan_data()
    {
        $response = $this->get(route('peserta.verify', ['token' => 'valid-token-123']));

        $response->assertStatus(200);
        // Assert uppercase because of possible display transformation
        $response->assertSee(strtoupper('Atlet Terverifikasi'));
        $response->assertSee('Maju Jaya');
    }

    public function test_qr_invalid_menampilkan_pesan_error()
    {
        $response = $this->get(route('peserta.verify', ['token' => 'token-salah-999']));

        // Verify that the view shows error message
        $response->assertStatus(200);
        $response->assertSee('Data atlet tidak ditemukan');
    }
}

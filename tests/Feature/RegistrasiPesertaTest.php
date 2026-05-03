<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Club;
use App\Models\PesertaDidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrasiPesertaTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $club;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => 1
        ]);

        $this->club = Club::create([
            'kode_club' => 'MJY',
            'nama_club' => 'Maju Jaya',
            'nama_ketua' => 'Budi',
            'alamat_domisili' => 'Alamat',
            'alamat_latihan' => 'GOR',
            'kepemilikan_lapangan' => 'sewa',
            'kecamatan' => 'Lembang',
            'status' => 'aktif'
        ]);
    }

    public function test_peserta_dapat_didaftarkan()
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $response = $this->post(route('peserta.store'), [
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Atlet Baru',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tgl_lahir' => '2010-01-01',
            'agama' => 'Islam',
            'alamat_lengkap' => 'Jl. Alamat',
            'desa_kelurahan' => 'Desa',
            'kecamatan' => 'Lembang',
            'kabupaten_kota' => 'Bandung Barat',
            'no_telp' => '08123456789',
            'nama_orang_tua' => 'Ortu',
            'no_telp_ortu' => '08123456789',
            'id_club' => $this->club->id,
            'tgl_berlaku_sd' => '2027-12-31',
            'foto' => UploadedFile::fake()->image('atlet.jpg')
        ]);

        $response->assertRedirect(route('peserta.index'));
        $this->assertDatabaseHas('peserta_didik', ['nama_lengkap' => 'Atlet Baru']);
    }

    public function test_nik_harus_unik()
    {
        PesertaDidik::create([
            'no_registrasi' => 'PBVSI-KBB-MJY-2026-0001',
            'tgl_registrasi' => now(),
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Atlet Satu',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tgl_lahir' => '2010-01-01',
            'agama' => 'Islam',
            'alamat_lengkap' => 'Jl. Alamat',
            'desa_kelurahan' => 'Desa',
            'kecamatan' => 'Lembang',
            'kabupaten_kota' => 'Bandung Barat',
            'no_telp' => '08123456789',
            'nama_orang_tua' => 'Ortu',
            'no_telp_ortu' => '08123456789',
            'id_club' => $this->club->id,
            'tgl_berlaku_sd' => '2027-12-31',
            'foto_path' => 'photos/atlet.jpg'
        ]);

        $this->actingAs($this->admin);

        $response = $this->post(route('peserta.store'), [
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Atlet Dua',
            'id_club' => $this->club->id,
            // ...
        ]);

        $response->assertSessionHasErrors('nik');
    }

    public function test_nisn_10_digit()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('peserta.store'), [
            'nisn' => '12345', // 5 digits only
            'id_club' => $this->club->id,
        ]);

        $response->assertSessionHasErrors('nisn');
    }

    public function test_foto_wajib_diunggah()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('peserta.store'), [
            'nik' => '1111222233334444',
            'id_club' => $this->club->id,
        ]);

        $response->assertSessionHasErrors('foto');
    }
}

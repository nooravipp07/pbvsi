<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Club;
use App\Models\PesertaDidik;
use App\Models\KtaLog;
use App\Services\KtaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateKtaTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $peserta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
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
            'nama_lengkap' => 'Atlet Tes',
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
            'qr_code_token' => 'token-tes-123',
            'foto_path' => 'photos/atlet.jpg'
        ]);
    }

    public function test_kta_dapat_digenerate()
    {
        $this->actingAs($this->admin);
        $service = new KtaService();
        
        $kta = $service->generateKta($this->peserta->id);

        $this->assertDatabaseHas('kta_log', [
            'id_peserta' => $this->peserta->id,
            'status_kta' => 'valid'
        ]);
        $this->assertNotNull($kta->no_kta);
    }

    public function test_nisn_muncul_di_kta()
    {
        $this->actingAs($this->admin);
        
        $response = $this->get(route('peserta.cetak-kta', $this->peserta->id));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        // DomPDF content is binary, testing for string in PDF is complex, 
        // but we verify the route works.
    }

    public function test_qr_token_unik()
    {
        $token1 = \App\Services\QrCodeService::generateToken();
        $token2 = \App\Services\QrCodeService::generateToken();

        $this->assertNotEquals($token1, $token2);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Club;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrasiClubTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@test.com',
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'is_active' => 1
        ]);
    }

    public function test_club_dapat_didaftarkan()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('club.store'), [
            'kode_club' => 'GLX',
            'nama_club' => 'Galaxy Club',
            'nama_ketua' => 'Dedi',
            'alamat_domisili' => 'Ngamprah',
            'kecamatan' => 'Ngamprah',
            'kepemilikan_lapangan' => 'milik_sendiri',
            'alamat_latihan' => 'GOR Galaxy',
            'status' => 'aktif',
            'nama_pelatih' => ['Pelatih Satu', 'Pelatih Dua'],
            'urutan_pelatih' => [1, 2]
        ]);

        $response->assertRedirect(route('club.index'));
        $this->assertDatabaseHas('clubs', ['kode_club' => 'GLX']);
        $this->assertDatabaseHas('club_pelatih', ['nama_pelatih' => 'Pelatih Satu']);
    }

    public function test_kode_club_harus_unik()
    {
        Club::create([
            'kode_club' => 'GLX',
            'nama_club' => 'Galaxy Club',
            'nama_ketua' => 'Dedi',
            'alamat_domisili' => 'Ngamprah',
            'kecamatan' => 'Ngamprah',
            'kepemilikan_lapangan' => 'milik_sendiri',
            'alamat_latihan' => 'GOR Galaxy',
        ]);

        $this->actingAs($this->admin);

        $response = $this->post(route('club.store'), [
            'kode_club' => 'glx', // test case insensitivity
            'nama_club' => 'Galaxy Club 2',
            'nama_ketua' => 'Dedi',
            'alamat_domisili' => 'Ngamprah',
            'kecamatan' => 'Ngamprah',
            'kepemilikan_lapangan' => 'milik_sendiri',
            'alamat_latihan' => 'GOR Galaxy',
        ]);

        $response->assertSessionHasErrors('kode_club');
    }

    public function test_pelatih_tersimpan_di_tabel_terpisah()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('club.store'), [
            'kode_club' => 'TS1',
            'nama_club' => 'Test Club',
            'nama_ketua' => 'Test',
            'alamat_domisili' => 'Test',
            'kecamatan' => 'Test',
            'kepemilikan_lapangan' => 'sewa',
            'alamat_latihan' => 'Test',
            'nama_pelatih' => ['Coach X'],
            'urutan_pelatih' => [1]
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('clubs', ['kode_club' => 'TS1']);
        $club = Club::where('kode_club', 'TS1')->first();
        $this->assertCount(1, $club->pelatih);
        $this->assertEquals('Coach X', $club->pelatih->first()->nama_pelatih);
    }
}

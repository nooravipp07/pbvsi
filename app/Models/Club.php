<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = [
        'kode_club', 'nama_club', 'nama_singkat', 'nama_ketua', 'alamat_domisili', 
        'dasar_hukum', 'alamat_latihan', 'kepemilikan_lapangan', 'kecamatan', 
        'no_telp_club', 'logo_path', 'tgl_berdiri', 'status'
    ];

    protected $casts = [
        'tgl_berdiri' => 'date',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'id_club');
    }

    public function pelatih()
    {
        return $this->hasMany(ClubPelatih::class, 'id_club');
    }

    public function peserta()
    {
        return $this->hasMany(PesertaDidik::class, 'id_club');
    }
}

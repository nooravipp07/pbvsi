<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Crypt;

class PesertaDidik extends Model
{
    protected $table = 'peserta_didik';

    protected $fillable = [
        'no_registrasi',
        'tgl_registrasi',
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'agama',
        'nisn',
        'alamat_lengkap',
        'rt_rw',
        'desa_kelurahan',
        'kecamatan',
        'kabupaten_kota',
        'kode_pos',
        'no_telp',
        'email',
        'nama_orang_tua',
        'no_telp_ortu',
        'tinggi_badan',
        'berat_badan',
        'posisi_bermain',
        'foto_path',
        'id_club',
        'status',
        'tgl_berlaku_sd',
        'qr_code_token',
        'created_by'
    ];

    protected $casts = [
        'tgl_registrasi' => 'date',
        'tgl_lahir' => 'date',
        'tgl_berlaku_sd' => 'date',
        'tinggi_badan' => 'integer',
        'berat_badan' => 'integer',
    ];

    /**
     * Mutator for NIK: Encrypt before saving
     */
    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = Crypt::encryptString($value);
    }

    /**
     * Accessor for NIK: Decrypt after retrieving
     */
    public function getNikAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value;
        }
    }

    /**
     * Scope: Filter active members
     */
    public function scopeAktif(Builder $query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope: Filter pending members
     */
    public function scopePending(Builder $query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Filter by Club ID
     */
    public function scopeByClub(Builder $query, $clubId)
    {
        return $query->where('id_club', $clubId);
    }

    /**
     * Relation: Belongs to a Club
     */
    public function club()
    {
        return $this->belongsTo(Club::class, 'id_club');
    }

    /**
     * Relation: Has Many KTA Logs
     */
    public function ktaLogs()
    {
        return $this->hasMany(KtaLog::class, 'id_peserta');
    }

    /**
     * Relation: Belongs to a User (Creator)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relation: Has Many Mutations
     */
    public function mutasi()
    {
        return $this->hasMany(MutasiAtlet::class, 'id_peserta');
    }
}

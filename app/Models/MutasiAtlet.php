<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiAtlet extends Model
{
    protected $table = 'mutasi_atlet';

    protected $fillable = [
        'id_peserta',
        'jenis_mutasi',
        'id_club_asal',
        'id_club_tujuan',
        'tgl_mutasi',
        'keterangan',
        'status',
        'requested_by',
        'approved_by',
        'approved_at',
        'catatan_admin',
    ];

    protected $casts = [
        'tgl_mutasi' => 'date',
        'approved_at' => 'datetime',
    ];

    public function peserta()
    {
        return $this->belongsTo(PesertaDidik::class, 'id_peserta');
    }

    public function clubAsal()
    {
        return $this->belongsTo(Club::class, 'id_club_asal');
    }

    public function clubTujuan()
    {
        return $this->belongsTo(Club::class, 'id_club_tujuan');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

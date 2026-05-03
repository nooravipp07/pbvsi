<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KtaLog extends Model
{
    protected $table = 'kta_log';

    protected $fillable = [
        'id_peserta',
        'no_kta',
        'tgl_terbit',
        'tgl_berlaku',
        'diterbitkan_oleh',
        'jabatan_ttd',
        'file_kta_path',
        'status_kta'
    ];

    protected $casts = [
        'tgl_terbit' => 'date',
        'tgl_berlaku' => 'date',
    ];

    public function peserta()
    {
        return $this->belongsTo(PesertaDidik::class, 'id_peserta');
    }
}

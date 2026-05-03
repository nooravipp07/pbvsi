<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClubPelatih extends Model
{
    protected $table = 'club_pelatih';

    protected $fillable = [
        'id_club',
        'nama_pelatih',
        'urutan',
        'status'
    ];

    public function club()
    {
        return $this->belongsTo(Club::class, 'id_club');
    }
}

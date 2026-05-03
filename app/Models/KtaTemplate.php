<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KtaTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'paper_width_mm',
        'paper_height_mm',
        'front',
        'back',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'front' => 'array',
        'back' => 'array',
    ];

    public static function active(): ?self
    {
        return self::query()->where('is_active', true)->latest()->first();
    }

    public static function activeAll()
    {
        return self::query()->where('is_active', true)->latest()->get();
    }
}


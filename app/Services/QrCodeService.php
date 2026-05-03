<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class QrCodeService
{
    /**
     * Generate unique SHA-256 token for each member.
     */
    public static function generateToken(): string
    {
        return hash('sha256', Str::uuid() . microtime());
    }

    /**
     * Generate QR Code as Base64 Image string.
     */
    public static function generateQrImage(string $token): string
    {
        $verificationUrl = route('peserta.verify', ['token' => $token]);

        return base64_encode(
            QrCode::format('svg')
                ->size(220)
                ->margin(0)
                ->errorCorrection('H')
                ->generate($verificationUrl)
        );
    }
}

<?php

namespace App\Helpers;

use App\Models\Club;
use App\Models\PesertaDidik;

class NoRegHelper
{
    /**
     * Generate Registration Number: PBVSI-KBB-[KODE]-[TAHUN]-[NNNN]
     * Reset sequence to 0001 every new year per club.
     */
    public static function generateNomorRegistrasi($idClub)
    {
        $club = Club::findOrFail($idClub);
        $year = date('Y');
        $kodeClub = $club->kode_club;

        // Find the latest registration number for this club in the current year
        $latestPeserta = PesertaDidik::where('id_club', $idClub)
            ->whereYear('tgl_registrasi', $year)
            ->orderBy('no_registrasi', 'desc')
            ->first();

        if ($latestPeserta) {
            // Extract the sequence number from the format PBVSI-KBB-KODE-YEAR-NNNN
            $parts = explode('-', $latestPeserta->no_registrasi);
            $lastSequence = (int) end($parts);
            $newSequence = str_pad($lastSequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newSequence = '0001';
        }

        return "PBVSI-KBB-{$kodeClub}-{$year}-{$newSequence}";
    }
}

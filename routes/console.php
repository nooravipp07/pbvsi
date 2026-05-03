<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pbvsi:purge-data {--force : Jalankan tanpa prompt}', function () {
    if (!$this->option('force')) {
        $this->error('Perintah ini akan MENGHAPUS seluruh data club, peserta, dan penerbitan KTA.');
        $this->line('Jalankan ulang dengan: php artisan pbvsi:purge-data --force');
        return 1;
    }

    // Note: TRUNCATE + FOREIGN_KEY_CHECKS can auto-commit on MySQL,
    // so we intentionally do this outside a transaction.
    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');

    // 1) Penerbitan KTA
    \Illuminate\Support\Facades\DB::table('kta_log')->truncate();

    // 2) Peserta
    \Illuminate\Support\Facades\DB::table('peserta_didik')->truncate();

    // 3) Relasi pelatih club
    \Illuminate\Support\Facades\DB::table('club_pelatih')->truncate();

    // 4) Club
    \Illuminate\Support\Facades\DB::table('clubs')->truncate();

    // Lepas relasi club dari user (operator) biar tidak menyisakan FK/logic broken
    if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'id_club')) {
        \Illuminate\Support\Facades\DB::table('users')->update(['id_club' => null]);
    }

    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

    $this->info('Selesai. Data club, peserta, dan kta_log sudah dikosongkan.');
    return 0;
})->purpose('Hapus data club/peserta/penerbitan KTA (truncate)');

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\KtaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\KtaTemplateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\MutasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Verification Route (No Auth)
Route::get('/v/{token}', [KtaController::class, 'verify'])->name('peserta.verify');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Verifikasi Peserta & Club (Dedicated Module for Approval)
    Route::middleware('role:superadmin,admin_pengcab')->group(function () {
        Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::patch('/verifikasi/{id}/setujui', [VerifikasiController::class, 'setujui'])->name('verifikasi.setujui');
        Route::patch('/verifikasi/{id}/tolak', [VerifikasiController::class, 'tolak'])->name('verifikasi.tolak');
        
        Route::patch('/verifikasi/club/{id}/setujui', [VerifikasiController::class, 'setujuiClub'])->name('verifikasi.club.setujui');
        Route::patch('/verifikasi/club/{id}/tolak', [VerifikasiController::class, 'tolakClub'])->name('verifikasi.club.tolak');
        
        // Mutasi Approval
        Route::patch('/mutasi/{mutasi}/approve', [MutasiController::class, 'approve'])->name('mutasi.approve');
        Route::patch('/mutasi/{mutasi}/reject', [MutasiController::class, 'reject'])->name('mutasi.reject');
    });

    // Mutasi Atlet (Request & History)
    Route::get('/mutasi', [MutasiController::class, 'index'])->name('mutasi.index');
    Route::get('/mutasi/create', [MutasiController::class, 'create'])->name('mutasi.create');
    Route::post('/mutasi', [MutasiController::class, 'store'])->name('mutasi.store');

    // Club Management
    Route::middleware('role:superadmin,admin_pengcab,admin_club')->group(function () {
        Route::resource('club', ClubController::class);
    });

    // Peserta Didik Management
    Route::resource('peserta', PesertaController::class);
    
    // KTA Management (Only Superadmin & Admin Pengcab)
    Route::middleware('role:superadmin,admin_pengcab')->group(function () {
        Route::get('/kta', [KtaController::class, 'index'])->name('kta.index');
        Route::post('/kta/terbit', [KtaController::class, 'store'])->name('kta.store');
        Route::get('/kta/{id}/download', [KtaController::class, 'download'])->name('kta.download');
        Route::patch('/kta/{id}/revoke', [KtaController::class, 'revoke'])->name('kta.revoke');
        Route::post('/kta/cetak-masal', [KtaController::class, 'cetakMasal'])->name('kta.cetak-masal');
        Route::get('/peserta/{id}/cetak-kta', [PesertaController::class, 'cetakKta'])->name('peserta.cetak-kta');
    });

    // Laporan & Export
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/csv', [LaporanController::class, 'exportCsv'])->name('laporan.csv');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Management (Superadmin Only for CRUD)
    Route::resource('user', UserController::class);
    Route::patch('/user/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('user.toggle-active');

    // Setting Management (Superadmin & Admin Pengcab)
    Route::middleware('role:superadmin,admin_pengcab')->group(function () {
        Route::get('/setting/kta', [SettingController::class, 'kta'])->name('setting.kta');
        Route::put('/setting/kta', [SettingController::class, 'updateKta'])->name('setting.kta.update');

        // KTA Templates (Multi Template Builder)
        Route::get('/setting/kta-templates', [KtaTemplateController::class, 'index'])->name('kta-templates.index');
        Route::post('/setting/kta-templates', [KtaTemplateController::class, 'store'])->name('kta-templates.store');
        Route::delete('/setting/kta-templates/{ktaTemplate}', [KtaTemplateController::class, 'destroy'])->name('kta-templates.destroy');
        Route::patch('/setting/kta-templates/{ktaTemplate}/active', [KtaTemplateController::class, 'setActive'])->name('kta-templates.active');
        Route::get('/setting/kta-templates/{ktaTemplate}/builder', [KtaTemplateController::class, 'builder'])->name('kta-templates.builder');
        Route::post('/setting/kta-templates/{ktaTemplate}/builder', [KtaTemplateController::class, 'saveBuilder'])->name('kta-templates.builder.save');
        Route::post('/setting/kta-templates/{ktaTemplate}/background', [KtaTemplateController::class, 'uploadBackground'])->name('kta-templates.background');
    });
});

require __DIR__.'/auth.php';

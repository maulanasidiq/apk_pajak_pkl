<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PajakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AuditLogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ======================
// PUBLIC
// ======================
Route::get('/', fn() => view('welcome'));

// ======================
// AUTHENTICATED (SEMUA ROLE)
// ======================
Route::middleware(['auth'])->group(function () {

    // DASHBOARD USER
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ======================
// USER (WAJIB PAJAK)
// ======================
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('pajak', PajakController::class);

    Route::post('/pajak/{pajak}/ajukan', [PajakController::class, 'ajukan'])
        ->name('pajak.ajukan');

    Route::post('/pajak/{pajak}/upload-bukti', [PajakController::class, 'uploadBukti'])
        ->name('pajak.upload-bukti');

    Route::get('/pembayaran', [PajakController::class, 'riwayat'])
        ->name('pembayaran.index');
});


// ======================
// PETUGAS
// ======================
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pembayaran', [PajakController::class, 'verifikasiIndex'])
            ->name('pembayaran.index');

        Route::post('/pembayaran/{pajak}/approve', [PajakController::class, 'approve'])
            ->name('pembayaran.approve');

        Route::post('/pembayaran/{pajak}/reject', [PajakController::class, 'reject'])
            ->name('pembayaran.reject');
    });

// ======================
// ADMIN
// ======================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserController::class);

        Route::get('/audit-log', [AuditLogController::class, 'index'])
            ->name('audit-log');

        Route::get('/rekap-pajak', [\App\Http\Controllers\Admin\RekapPajakController::class, 'index'])
            ->name('rekap-pajak');

        Route::get(
            '/rekap-pajak/export/pdf',
            [\App\Http\Controllers\Admin\RekapPajakController::class, 'exportPdf']
        )->name('rekap-pajak.export.pdf');

        Route::get(
            '/rekap-pajak/export/excel',
            [\App\Http\Controllers\Admin\RekapPajakController::class, 'exportExcel']
        )->name('rekap-pajak.export.excel');

        Route::get(
            '/laporan-tunggakan',
            [\App\Http\Controllers\Admin\LaporanTunggakanController::class, 'index']
        )->name('laporan-tunggakan');

        Route::get(
            '/laporan-tunggakan/pdf',
            [\App\Http\Controllers\Admin\LaporanTunggakanController::class, 'exportPdf']
        )->name('laporan-tunggakan.pdf');

        Route::get(
            '/laporan-tunggakan/excel',
            [\App\Http\Controllers\Admin\LaporanTunggakanController::class, 'exportExcel']
        )->name('laporan-tunggakan.excel');
    });

require __DIR__ . '/auth.php';

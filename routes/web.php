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
use App\Http\Controllers\Admin\KinerjaPetugasController;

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

    Route::resource('kendaraan', KendaraanController::class);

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

    Route::resource('pajak', PajakController::class);

    Route::post('/pajak/{pajak}/ajukan', [PajakController::class, 'ajukan'])
        ->name('pajak.ajukan');

    Route::post('/pajak/{pajak}/upload-bukti', [PajakController::class, 'uploadBukti'])
        ->name('pajak.upload-bukti');

    Route::get('/pembayaran', [PajakController::class, 'riwayat'])
        ->name('pembayaran.index');

    // routes/web.php
    Route::get('/pajak/{id}/sklp', [PajakController::class, 'cetakSKLP'])->name('pajak.sklp');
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

        Route::get('/kinerja-petugas', [\App\Http\Controllers\Admin\KinerjaPetugasController::class, 'index'])
            ->name('kinerja-petugas');

        // Tambahkan di dalam Route::prefix('admin')->name('admin.')->group(...)
        Route::get('/statistik-jenis', [\App\Http\Controllers\Admin\StatistikJenisController::class, 'index'])->name('statistik-jenis');
        Route::get('/statistik-jenis/export/excel', [\App\Http\Controllers\Admin\StatistikJenisController::class, 'exportExcel'])->name('statistik-jenis.excel');
        Route::get('/statistik-jenis/export/pdf', [\App\Http\Controllers\Admin\StatistikJenisController::class, 'exportPdf'])->name('statistik-jenis.pdf');

        // routes/web.php di dalam Route::prefix('admin')->name('admin.')->group(...)
        Route::get('/audit-log/pdf', [AuditLogController::class, 'exportPdf'])->name('audit-log.pdf');
        Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
        Route::get('/kendaraan/pdf', [KendaraanController::class, 'exportPdf'])->name('kendaraan.pdf');
        Route::get('/kendaraan/create', [KendaraanController::class, 'create'])->name('kendaraan.create');
        Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
        Route::get('/kendaraan/{kendaraan}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
        Route::put('/kendaraan/{kendaraan}', [KendaraanController::class, 'update'])->name('kendaraan.update');
    });

require __DIR__ . '/auth.php';

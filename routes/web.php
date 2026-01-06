<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PajakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Welcome
Route::get('/', function () {
    return view('welcome');
});

// ======================
// AUTHENTICATED USER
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

    // KENDARAAN
    Route::resource('kendaraan', KendaraanController::class);

    // PAJAK
    Route::resource('pajak', PajakController::class);

    // BAYAR PAJAK
    Route::post('/pajak/{pajak}/bayar', [PajakController::class, 'bayar'])
        ->name('pajak.bayar');

    // RIWAYAT PEMBAYARAN
    Route::get('/pembayaran', [PajakController::class, 'riwayat'])
        ->name('pembayaran.index');
});

// ======================
// ADMIN
// ======================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))
        ->name('admin.dashboard');
});

// ======================
// PETUGAS
// ======================
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', fn() => view('petugas.dashboard'))
        ->name('petugas.dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', fn() => view('admin.dashboard'))
        ->name('dashboard');

    Route::resource('users', UserController::class);
});

require __DIR__ . '/auth.php';

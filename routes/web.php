<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PemeliharaanController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
|
| Semua route utama aplikasi Inventaris Barang.
| Admin harus login sebelum mengakses fitur.
|
*/

// ===============================
// 🔐 AUTH (Login / Logout)
// ===============================
Route::get('login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('login', [AuthController::class, 'login'])
    ->name('login.process')
    ->middleware('guest');

Route::post('logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ===============================
// 🧭 PROTECTED ROUTES (Hanya Admin Login)
// ===============================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Barang
    Route::resource('barang', BarangController::class);

    // Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);
    Route::get('peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');
    Route::get('peminjaman/export/pdf', [PeminjamanController::class, 'exportPDF'])
        ->name('peminjaman.export.pdf');

    // Pemeliharaan
    Route::resource('pemeliharaan', PemeliharaanController::class);
    Route::get('pemeliharaan/export/pdf', [PemeliharaanController::class, 'exportPDF'])
        ->name('pemeliharaan.export.pdf');
});

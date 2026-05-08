<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\LaporanController;




// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Barang
    Route::resource('barang', BarangController::class);

    // Transaksi Masuk
    Route::resource('transaksi-masuk', TransaksiMasukController::class)->except(['edit', 'update']);

    // Transaksi Keluar
    Route::resource('transaksi-keluar', TransaksiKeluarController::class)->except(['edit', 'update']);

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::match(['get', 'post'], '/laporan/masuk', [LaporanController::class, 'masuk'])->name('laporan.masuk');
    Route::match(['get', 'post'], '/laporan/keluar', [LaporanController::class, 'keluar'])->name('laporan.keluar');
    Route::match(['get', 'post'], '/laporan/gabungan', [LaporanController::class, 'gabungan'])->name('laporan.gabungan');
});

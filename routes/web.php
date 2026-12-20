<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersediaanController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PromosiController;
use App\Http\Controllers\LaporanController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Pemilik dan pemasaran
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)
        ->except(['show'])->parameters(['pelanggan' => 'pelanggan']);

    Route::resource('transaksi', TransaksiController::class)
        ->only(['index', 'store', 'show', 'edit', 'update'])->parameters(['transaksi' => 'transaksi']);

    Route::get('/promosi', [PromosiController::class, 'index'])->name('promosi.index');
    Route::post('/promosi', [PromosiController::class, 'store'])->name('promosi.store');

    // Laporan: pemilik melihat semua (transaksi + persediaan), pemasaran hanya penjualan miliknya.
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Khusus pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::get('/persediaan', [PersediaanController::class, 'index'])->name('persediaan.index');
        Route::post('/persediaan', [PersediaanController::class, 'store'])->name('persediaan.store');
        Route::post('/persediaan/kurangi', [PersediaanController::class, 'kurangi'])->name('persediaan.kurangi');

        Route::get('/harga', [HargaController::class, 'index'])->name('harga.index');
        Route::post('/harga', [HargaController::class, 'store'])->name('harga.store');
    });
});
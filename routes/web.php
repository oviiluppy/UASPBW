<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PersediaanController;
use App\Http\Controllers\PromosiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    // Pemilik dan pemasaran
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pelanggan', PelangganController::class)
        ->except(['show', 'destroy'])->parameters(['pelanggan' => 'pelanggan']);

    Route::resource('transaksi', TransaksiController::class)
        ->only(['index', 'store', 'show', 'edit', 'update'])->parameters(['transaksi' => 'transaksi']);

    Route::get('/promosi', [PromosiController::class, 'index'])->name('promosi.index');
    Route::post('/promosi', [PromosiController::class, 'store'])->name('promosi.store');
    Route::post('/promosi/foto', [PromosiController::class, 'simpanFoto'])->name('promosi.foto.store');
    Route::delete('/promosi/foto', [PromosiController::class, 'hapusFoto'])->name('promosi.foto.destroy');
    Route::delete('/promosi/riwayat', [PromosiController::class, 'hapusSemuaRiwayat'])->name('promosi.riwayat.destroy');
    Route::delete('/promosi/{promosi}', [PromosiController::class, 'destroy'])->name('promosi.destroy');

    // Laporan: pemilik melihat semua (transaksi + persediaan), pemasaran hanya penjualan miliknya.
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/profil', [AkunController::class, 'profil'])->name('profil.index');
    Route::put('/profil', [AkunController::class, 'simpanProfil'])->name('profil.update');

    // Khusus pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
        Route::patch('/pelanggan/{pelanggan}/status', [PelangganController::class, 'ubahStatus'])->name('pelanggan.status');
        Route::get('/pegawai', [AkunController::class, 'pegawai'])->name('pegawai.index');
        Route::post('/pegawai', [AkunController::class, 'tambahPegawai'])->name('pegawai.store');
        Route::patch('/pegawai/{user}/status', [AkunController::class, 'ubahStatusPegawai'])->name('pegawai.status');
        Route::put('/pegawai/{user}/reset-sandi', [AkunController::class, 'resetSandi'])->name('pegawai.reset-sandi');
        Route::get('/persediaan', [PersediaanController::class, 'index'])->name('persediaan.index');
        Route::post('/persediaan', [PersediaanController::class, 'store'])->name('persediaan.store');
        Route::post('/persediaan/kurangi', [PersediaanController::class, 'kurangi'])->name('persediaan.kurangi');

        Route::get('/harga', [HargaController::class, 'index'])->name('harga.index');
        Route::post('/harga', [HargaController::class, 'store'])->name('harga.store');
    });
});

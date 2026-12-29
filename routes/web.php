<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\GaleriWisataController;
use App\Http\Controllers\JenisTiketController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ObjekWisataController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Satu halaman untuk semua: info wisata untuk wisatawan + form login untuk pengelola.
Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('publik');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1');
});

// Semua rute lain dilindungi autentikasi.
Route::middleware('auth')->group(function () {
    Route::get('/beranda', BerandaController::class)->name('beranda');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Admin dan Petugas
    Route::middleware(RoleMiddleware::class.':admin,petugas')->group(function () {
        Route::resource('kunjungan', KunjunganController::class)->except(['destroy']);
        Route::get('/jenis-tiket', [JenisTiketController::class, 'index'])->name('jenis-tiket.index');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });

    // Hanya Admin
    Route::middleware(RoleMiddleware::class.':admin')->group(function () {
        Route::delete('/kunjungan/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');
        Route::resource('wisata', ObjekWisataController::class)->only(['index', 'update']);
        Route::resource('galeri', GaleriWisataController::class)->only(['store', 'destroy']);
        Route::resource('fasilitas', FasilitasController::class)->except(['show'])->parameters(['fasilitas' => 'fasilitas']);
        Route::resource('jenis-tiket', JenisTiketController::class)->except(['index', 'show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
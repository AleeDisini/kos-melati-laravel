<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\TipeKamarController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [KamarController::class, 'index'])->name('kamar.index');
Route::get('/detail', [KamarController::class, 'detail'])->name('kamar.detail');

// Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Wajib Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pesanan: Bisa dibuka Admin, Petugas, dan User Biasa (Pelanggan)
    Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesananController::class, 'store'])->name('pesan.store');
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('pesanan-saya.index');

    // KHUSUS Admin: Hanya Admin yang boleh menghapus pesanan
    Route::middleware('role:admin')->group(function () {
        Route::delete('/pesanan-saya/{id}', [PesananController::class, 'destroy'])->name('pesanan-saya.destroy');
    });

    // Pengelolaan pesanan dan tipe kamar (Khusus Admin & Petugas)
    Route::middleware('role:admin,petugas')->group(function () {
        // Hanya Admin dan Petugas yang dapat mengubah pesanan pelanggan
        Route::get('/pesanan-saya/{id}/edit', [PesananController::class, 'edit'])->name('pesanan-saya.edit');
        Route::put('/pesanan-saya/{id}', [PesananController::class, 'update'])->name('pesanan-saya.update');

        Route::get('/admin/kamar', [TipeKamarController::class, 'index'])->name('admin.kamar.index');
        Route::get('/admin/kamar/create', [TipeKamarController::class, 'create'])->name('admin.kamar.create');
        Route::post('/admin/kamar', [TipeKamarController::class, 'store'])->name('admin.kamar.store');
        Route::get('/admin/kamar/{id}/edit', [TipeKamarController::class, 'edit'])->name('admin.kamar.edit');
        Route::put('/admin/kamar/{id}', [TipeKamarController::class, 'update'])->name('admin.kamar.update');
    });
});

// API endpoint for deployment practicum
Route::get('/api/tipe-kamar', function () {
    return \Illuminate\Support\Facades\DB::table('tipe_kamar')->get();
});
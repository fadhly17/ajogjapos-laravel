<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

// Rute Publik (Self-Order Pelanggan via QR)
Route::get('/order', [OrderController::class, 'index'])->name('order.index');
Route::post('/order/kirim', [OrderController::class, 'kirim'])->name('order.kirim');
Route::get('/order/struk/{id}', [OrderController::class, 'struk'])->name('order.struk');
Route::post('/order/struk/{id}/qris-simulasi', [OrderController::class, 'bayarQrisSimulasi'])->name('order.qris.simulasi');
Route::post('/midtrans-callback', [OrderController::class, 'midtransCallback'])->name('midtrans.callback');

// Rute Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Khusus User yang Sudah Login
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        if (auth()->user()->peran === 'Kasir') {
            return redirect()->route('kasir.index');
        }
        return redirect()->route('dashboard');
    });

    // Dashboard (Pemilik & Admin)
    Route::middleware(['role:Pemilik,Admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Kelola Kategori & Menu
        Route::get('/kategori', [MenuController::class, 'indexKategori'])->name('kategori.index');
        Route::post('/kategori', [MenuController::class, 'storeKategori'])->name('kategori.store');
        Route::delete('/kategori/{id}', [MenuController::class, 'destroyKategori'])->name('kategori.destroy');

        Route::get('/menu', [MenuController::class, 'indexMenu'])->name('menu.index');
        Route::post('/menu', [MenuController::class, 'storeMenu'])->name('menu.store');
        Route::put('/menu/{id}', [MenuController::class, 'updateMenu'])->name('menu.update');
        Route::post('/menu/{id}/toggle', [MenuController::class, 'toggleMenu'])->name('menu.toggle');
        Route::delete('/menu/{id}', [MenuController::class, 'destroyMenu'])->name('menu.destroy');
    });

    // Kasir POS (Pemilik, Admin, Kasir)
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/bayar', [KasirController::class, 'bayar'])->name('kasir.bayar');
    Route::post('/kasir/simpan', [KasirController::class, 'simpan'])->name('kasir.simpan');

    // Riwayat & Struk
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatController::class, 'detail'])->name('riwayat.detail');

    // Antrian Pesanan Masuk & QR Menu Kasir
    Route::get('/pesanan', [OrderController::class, 'antrian'])->name('pesanan.index');
    Route::post('/pesanan/status', [OrderController::class, 'updateStatus'])->name('pesanan.status');
    Route::get('/pesanan/cek-baru', [OrderController::class, 'cekBaru'])->name('pesanan.cek_baru');
    Route::get('/qr-kasir', [OrderController::class, 'qrKasir'])->name('order.qr');

    // Kelola Pengguna (Admin Only)
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/pengguna', [\App\Http\Controllers\PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna/{id}/reset', [\App\Http\Controllers\PenggunaController::class, 'resetPassword'])->name('pengguna.reset');
        Route::delete('/pengguna/{id}', [\App\Http\Controllers\PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    });
});

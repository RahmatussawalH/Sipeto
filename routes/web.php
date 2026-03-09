<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranPLNController;
use App\Http\Controllers\PembayaranPDAMController;
use App\Http\Controllers\PembayaranTokenController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendPasswordReset'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('barang', BarangController::class);
        Route::get('barang/stok/hampir-habis', [BarangController::class, 'stokHampirHabis'])->name('barang.stok.hampir-habis');
        Route::get('barang/stok/habis', [BarangController::class, 'stokHabis'])->name('barang.stok.habis');
        Route::get('barang/stok/hampir-habis/cetak', [BarangController::class, 'cetakStokHampirHabis'])->name('barang.stok.hampir-habis.cetak');
        Route::get('barang/stok/habis/cetak', [BarangController::class, 'cetakStokHabis'])->name('barang.stok.habis.cetak');
        Route::resource('transaksi', TransaksiController::class);
        Route::get('transaksi/{id}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');

        // Data Pelanggan (untuk PLN dan PDAM)
        Route::resource('pelanggan', PelangganController::class);
        Route::get('pelanggan-api/{id}', [PelangganController::class, 'getByIdPelanggan']);

        // Pembayaran PLN
        Route::get('pembayaran-pln/create', [PembayaranPLNController::class, 'create'])->name('pembayaran.pln.create');
        Route::post('pembayaran-pln/store', [PembayaranPLNController::class, 'store'])->name('pembayaran.pln.store');
        Route::get('pembayaran-pln', [PembayaranPLNController::class, 'index'])->name('pembayaran.pln.index');
        Route::get('pembayaran-pln/{id}/cetak', [PembayaranPLNController::class, 'cetak'])->name('pembayaran.pln.cetak');
        Route::delete('pembayaran-pln/{id}', [PembayaranPLNController::class, 'destroy'])->name('pembayaran.pln.destroy');
        Route::get('pembayaran-pln-api/{id_pelanggan}', [PembayaranPLNController::class, 'getPelanggan']);

        // Pembayaran PDAM
        Route::get('pembayaran-pdam/create', [PembayaranPDAMController::class, 'create'])->name('pembayaran.pdam.create');
        Route::post('pembayaran-pdam/store', [PembayaranPDAMController::class, 'store'])->name('pembayaran.pdam.store');
        Route::get('pembayaran-pdam', [PembayaranPDAMController::class, 'index'])->name('pembayaran.pdam.index');
        Route::get('pembayaran-pdam/{id}/cetak', [PembayaranPDAMController::class, 'cetak'])->name('pembayaran.pdam.cetak');
        Route::delete('pembayaran-pdam/{id}', [PembayaranPDAMController::class, 'destroy'])->name('pembayaran.pdam.destroy');
        Route::get('pembayaran-pdam-api/{id_pelanggan}', [PembayaranPDAMController::class, 'getPelanggan']);

        // Pembayaran Token
        Route::get('pembayaran-token/create', [PembayaranTokenController::class, 'create'])->name('pembayaran.token.create');
        Route::post('pembayaran-token/store', [PembayaranTokenController::class, 'store'])->name('pembayaran.token.store');
        Route::get('pembayaran-token', [PembayaranTokenController::class, 'index'])->name('pembayaran.token.index');
        Route::get('pembayaran-token/{id}/cetak', [PembayaranTokenController::class, 'cetak'])->name('pembayaran.token.cetak');
        Route::delete('pembayaran-token/{id}', [PembayaranTokenController::class, 'destroy'])->name('pembayaran.token.destroy');
        Route::get('pembayaran/token/pelanggan/{id_pelanggan}', [PembayaranTokenController::class, 'getPelanggan']);
    });

    Route::middleware('role:admin,pemilik')->group(function () {
        Route::get('laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
        Route::get('laporan/keuntungan', [LaporanController::class, 'keuntungan'])->name('laporan.keuntungan');
    });
});


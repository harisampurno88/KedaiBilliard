<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

// Rute Pelanggan
Route::get('/', [BookingController::class, 'beranda'])->name('beranda');
Route::get('/pesan-meja', [BookingController::class, 'index'])->name('pesan.index');
Route::post('/pesan-meja', [BookingController::class, 'store'])->name('pesan.store');
Route::get('/pembayaran/{id_pesanan}', [BookingController::class, 'pembayaran'])->name('pembayaran.show');
Route::post('/pembayaran/{id_pesanan}', [BookingController::class, 'uploadBukti'])->name('pembayaran.upload');

// Rute Admin
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/pesanan/{id_pesanan}/validasi', [AdminController::class, 'validasiPesanan'])->name('admin.pesanan.validasi');
Route::post('/admin/meja/{id_meja}/status', [AdminController::class, 'updateStatusMeja'])->name('admin.meja.status');
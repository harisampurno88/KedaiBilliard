<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', [BookingController::class, 'beranda'])->name('beranda');
Route::get('/pesan-meja', [BookingController::class, 'index'])->name('pesan.index');
Route::post('/pesan-meja', [BookingController::class, 'store'])->name('pesan.store');
Route::get('/pembayaran/{id_pesanan}', [BookingController::class, 'pembayaran'])->name('pembayaran.show');
Route::post('/pembayaran/{id_pesanan}', [BookingController::class, 'uploadBukti'])->name('pembayaran.upload');
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KeranjangController;

Route::get('/', [PelangganController::class, 'form'])->name('masuk');
Route::post('/masuk', [PelangganController::class, 'simpan'])->name('masuk.simpan');
Route::get('/keluar', [PelangganController::class, 'keluar'])->name('keluar');

Route::middleware('pelanggan')->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');

    Route::get('/keranjang', [KeranjangController::class, 'index']);
    Route::post('/keranjang/tambah/{menu}', [KeranjangController::class, 'tambah']);
    Route::post('/keranjang/kurang/{id}', [KeranjangController::class, 'kurang']);
    Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus']);
    Route::post('/keranjang/kosongkan', [KeranjangController::class, 'kosongkan']);

    Route::post('/pesan', [KeranjangController::class, 'pesan']);
    Route::get('/bayar/{id}', [KeranjangController::class, 'bayar']);
    Route::post('/bayar/{id}', [KeranjangController::class, 'prosesBayar']);
    Route::get('/sukses/{id}', [KeranjangController::class, 'sukses']);
});
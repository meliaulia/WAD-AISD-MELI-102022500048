<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

Route::get('/', [KategoriController::class, 'index'])->name('kategori.index');
Route::post('/simpan', [KategoriController::class, 'store'])->name('kategori.store');
Route::post('/hapus/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
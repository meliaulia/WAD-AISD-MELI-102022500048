<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanMasalahController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan Register
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ROUTE ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Menampilkan kategori
        Route::get('/kategori', [KategoriController::class, 'index'])
            ->name('kategori.index');

        // Menyimpan kategori
        Route::post('/kategori/simpan', [KategoriController::class, 'store'])
            ->name('kategori.store');

        // Menghapus kategori
        Route::post('/kategori/hapus/{id}', [KategoriController::class, 'destroy'])
            ->name('kategori.destroy');

        // Menampilkan daftar laporan
        Route::get('/laporan', [LaporanMasalahController::class, 'index'])
            ->name('laporan.index');

        // Menampilkan halaman edit laporan
        Route::get('/laporan/{id}/edit', [LaporanMasalahController::class, 'edit'])
            ->name('laporan.edit');

        // Menyimpan perubahan laporan
        Route::put('/laporan/{id}', [LaporanMasalahController::class, 'update'])
            ->name('laporan.update');

        // Menghapus laporan
        Route::delete('/laporan/{id}', [LaporanMasalahController::class, 'destroy'])
            ->name('laporan.destroy');

        // Mengubah status laporan
        Route::put('/laporan/{id}/status', [LaporanMasalahController::class, 'updateStatus'])
            ->name('laporan.updateStatus');
    });

// ROUTE USER
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Menampilkan formulir pelaporan
        Route::get('/laporan/tambah', [LaporanMasalahController::class, 'create'])
            ->name('laporan.create');

        // Menyimpan laporan
        Route::post('/laporan/simpan', [LaporanMasalahController::class, 'store'])
            ->name('laporan.store');
    });

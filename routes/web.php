<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PeminjamanController;

// =====================================================================
// REDIRECT ROOT KE LOGIN
// =====================================================================
Route::redirect('/', '/login');

// =====================================================================
// AUTH (Guest Only)
// =====================================================================
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Register
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (Auth Only)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =====================================================================
// FITUR (HARUS LOGIN)
// =====================================================================
Route::middleware('auth')->group(function () {

    // ------------------- DASHBOARD -------------------
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ------------------- RUANGAN -------------------
    Route::prefix('ruangan')->name('ruangan.')->group(function () {

        Route::get('/', [RuanganController::class, 'index'])->name('index'); // list ruangan
        Route::get('/create', [RuanganController::class, 'create'])->name('create'); // form tambah ruangan
        Route::post('/', [RuanganController::class, 'store'])->name('store'); // simpan ruangan baru
        Route::get('/{id}/edit', [RuanganController::class, 'edit'])->name('edit'); // form edit ruangan
        Route::put('/{id}', [RuanganController::class, 'update'])->name('update'); // update ruangan
        Route::delete('/{id}', [RuanganController::class, 'destroy'])->name('destroy'); // hapus ruangan
        Route::get('/{id}', [RuanganController::class, 'show'])->name('show'); // detail ruangan
    });

    // ------------------- PEMINJAMAN RUANG -------------------
    Route::prefix('peminjaman')->name('peminjaman.')->group(function () {

        Route::get('/', [PeminjamanController::class, 'index'])->name('index'); // daftar peminjaman
        Route::get('/create', [PeminjamanController::class, 'create'])->name('create'); // form peminjaman
        Route::get('/create/{ruangan}', [PeminjamanController::class, 'createWithRuangan'])->name('create.with-ruangan'); // form peminjaman dengan ruangan spesifik
        Route::post('/', [PeminjamanController::class, 'store'])->name('store'); // simpan peminjaman
        Route::get('/{id}', [PeminjamanController::class, 'show'])->name('show'); // detail peminjaman
        Route::get('/{id}/edit', [PeminjamanController::class, 'edit'])->name('edit'); // form edit peminjaman
        Route::put('/{id}', [PeminjamanController::class, 'update'])->name('update'); // update peminjaman
        Route::delete('/{id}', [PeminjamanController::class, 'destroy'])->name('destroy'); // hapus peminjaman

        // 👉 route yang hilang
        Route::put('/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
            ->name('kembalikan');
    });
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Middleware\AdminOnly;   // ← tambahkan baris ini

/*
|--------------------------------------------------------------------------
| WEB ROUTES APLIKASI KOPERASI
|--------------------------------------------------------------------------
*/

// kalau buka http://127.0.0.1:8000 langsung diarahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// ========== ROUTE LOGIN & LOGOUT ==========
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== ROUTE YANG HANYA UNTUK ADMIN ==========
// DI SINI kita pakai class AdminOnly::class langsung
Route::middleware([AdminOnly::class])->group(function () {

    // beranda / dashboard admin
    Route::get('/beranda', [AdminController::class, 'index'])->name('beranda');

    // ====== CRUD ANGGOTA ======
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/create', [AnggotaController::class, 'create'])->name('anggota.create');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::get('/anggota/{id}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
    Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

    // ====== CRUD TRANSAKSI ======
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
});

// ========== ROUTE CEK DATA ANGGOTA (UNTUK UMUM) ==========
Route::get('/cek-anggota', [AnggotaController::class, 'cekAnggota'])->name('cek-anggota');

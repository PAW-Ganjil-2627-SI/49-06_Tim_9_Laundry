<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanPembersihController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

// Halaman utama (sesuaikan ke dashboard/portal bersama jika sudah ada)
Route::redirect('/', '/login');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Aktifkan hanya jika method-nya memang tersedia di AuthController
Route::post('/login-proses', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register-proses', [AuthController::class, 'register'])->name('register.proses');

// Modul Mesin
Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/mesin/create', [MesinController::class, 'create'])->name('mesin.create');
    Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
    Route::get('/mesin/{mesin}/edit', [MesinController::class, 'edit'])->name('mesin.edit');
    Route::put('/mesin/{mesin}', [MesinController::class, 'update'])->name('mesin.update');
});

Route::delete('/mesin/{mesin}', [MesinController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('mesin.destroy');

// Modul Bahan Pembersih
Route::prefix('bahan')->middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/', [BahanPembersihController::class, 'index'])->name('bahan.index');
    Route::post('/simpan', [BahanPembersihController::class, 'store'])->name('bahan.store');
    Route::get('/edit/{id}', [BahanPembersihController::class, 'edit'])->name('bahan.edit');
    Route::put('/{id}', [BahanPembersihController::class, 'update'])->name('bahan.update');
    Route::delete('/{id}', [BahanPembersihController::class, 'destroy'])->name('bahan.destroy');
    Route::get('/hapus/{id}', [BahanPembersihController::class, 'destroy'])->name('bahan.hapus');
});

// Modul Pelanggan
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');

    Route::middleware(['role:admin'])->group(function () {
        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
        Route::delete('/pelanggan-delete-all', [PelangganController::class, 'deleteAll'])->name('pelanggan.deleteAll');
    });
});
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/create', [LayananController::class, 'create'])->name('layanan.create');
    Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::get('/layanan/{layanan}/edit', [LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{layanan}', [LayananController::class, 'update'])->name('layanan.update');
});

// Route khusus Admin untuk menghapus layanan
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])->name('layanan.destroy');
});

Route::get('/api/pelanggan-publik', function () {
    return response()->json(\App\Models\Pelanggan::all());
});
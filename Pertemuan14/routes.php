<?php

use Illuminate\Support\Facades\Route;
use Pertemuan14\Latihan\AuthController;
use Pertemuan14\Tugas\PerpusAuthController;

// Menu Pertemuan 14
Route::get('/pertemuan-14', function () {
    return view('Pertemuan14.index');
});

// Latihan 14: Portal Akademik Multi-Role
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// Tugas 14: Portal E-Perpustakaan Kampus Multi-Role
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])->middleware('auth');
    Route::post('/logout', [PerpusAuthController::class, 'logout'])->middleware('auth');

    Route::get('/kelola-buku', function () {
        return "<h1>Panel Kelola Buku Perpustakaan</h1><p>Halo Pustakawan! Kamu memiliki hak akses penuh untuk mengelola koleksi buku.</p><a href='/perpus/dashboard'>Kembali ke Dashboard E-Perpustakaan</a>";
    })->middleware(['auth', 'role:pustakawan']);

    Route::get('/pinjam-buku', function () {
        return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota! Silakan pilih buku yang ingin kamu pinjam.</p><a href='/perpus/dashboard'>Kembali ke Dashboard E-Perpustakaan</a>";
    })->middleware(['auth', 'role:anggota']);
});
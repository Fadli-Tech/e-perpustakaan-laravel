<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\PerpusQaController;
use App\Http\Controllers\PerpusLaporanController;

// Halaman Utama langsung membuka Portal (Semua Pertemuan & Modul E-Perpustakaan)
Route::get('/', function () {
    return view('portal');
});

// Rute Pertemuan (hanya di-load jika filenya sudah ada)
foreach (['Pertemuan13', 'Pertemuan14', 'Pertemuan15', 'Pertemuan16', 'Pertemuan17', 'Pertemuan18', 'Pertemuan19'] as $pertemuan) {
    $routeFile = base_path("{$pertemuan}/routes.php");
    if (file_exists($routeFile)) {
        require $routeFile;
    }
}

// Modul 1: Autentikasi & Multi-Role E-Perpustakaan
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])->middleware('auth');
    Route::post('/logout', [PerpusAuthController::class, 'logout'])->middleware('auth');

    Route::get('/kelola-buku', function () {
        return "<h1>Panel Kelola Buku Perpustakaan</h1><p>Halo Pustakawan! Kamu memiliki hak akses penuh.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware(['auth', 'role:pustakawan']);

    Route::get('/pinjam-buku', function () {
        return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota! Silakan pilih buku yang ingin dipinjam.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware(['auth', 'role:anggota']);

    // Modul 2: Web Client RESTful API Katalog Buku
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });

    // Modul 4: Laporan PDF, Excel/CSV, & Cetak Langsung
    Route::prefix('laporan')->group(function () {
        Route::get('/', [PerpusLaporanController::class, 'index']);
        Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
        Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
    });
});

// Modul 3: Quality Assurance & Error Handling
Route::prefix('uji-proyek')->group(function () {
    Route::get('/', [PerpusQaController::class, 'index']);
    Route::get('/pinjam/{kode}', [PerpusQaController::class, 'prosesPinjam']);
});
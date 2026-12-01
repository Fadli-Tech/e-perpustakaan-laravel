<?php

use Illuminate\Support\Facades\Route;
use Pertemuan16\Latihan\NilaiAkademikController;
use Pertemuan16\Tugas\PerpusQaController;

// Menu Pertemuan 16
Route::get('/pertemuan-16', function () {
    return view('Pertemuan16.index');
});

// Latihan 16.4: Kalkulator IP Mahasiswa
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// Tugas 16: QA & Error Handling Proyek Mandiri (E-Perpustakaan)
Route::prefix('uji-proyek')->group(function () {
    Route::get('/', [PerpusQaController::class, 'index']);
    Route::get('/pinjam/{kode}', [PerpusQaController::class, 'prosesPinjam']);
});
<?php

use Illuminate\Support\Facades\Route;
use Pertemuan19\Latihan\KeamananController;
use Pertemuan19\Tugas\AuditKeamananController;

// Menu Pertemuan 19
Route::get('/pertemuan-19', function () {
    return view('Pertemuan19.index');
});

// Latihan 19.4: Laboratorium Pengujian Keamanan Web (XSS & SQLi)
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});

// Tugas 19.5: Audit Keamanan Proyek Web Mandiri (E-Perpustakaan)
Route::get('/audit-keamanan', [AuditKeamananController::class, 'index']);
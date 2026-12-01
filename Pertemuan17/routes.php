<?php

use Illuminate\Support\Facades\Route;
use Pertemuan17\Latihan\LaporanController;
use Pertemuan17\Tugas\PerpusLaporanController;

// Menu Pertemuan 17
Route::get('/pertemuan-17', function () {
    return view('Pertemuan17.index');
});

// Latihan 17: Laporan Kas & Transaksi Himpunan Mahasiswa
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// Tugas 17: Laporan Inventaris & Katalog E-Perpustakaan
Route::prefix('perpus/laporan')->group(function () {
    Route::get('/', [PerpusLaporanController::class, 'index']);
    Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
});
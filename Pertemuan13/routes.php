<?php

use Illuminate\Support\Facades\Route;
use Pertemuan13\Latihan\MataKuliahController;
use Pertemuan13\Tugas\LaboratoriumController;

// Portal Utama Praktikum
Route::get('/portal', function () {
    return view('portal');
});

// Menu Pertemuan 13
Route::get('/pertemuan-13', function () {
    return view('Pertemuan13.index');
});

// Latihan 13.5: Katalog Mata Kuliah
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// Tugas 13.6: Direktori Laboratorium
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});
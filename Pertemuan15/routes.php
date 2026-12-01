<?php

use Illuminate\Support\Facades\Route;

// Menu Pertemuan 15
Route::get('/pertemuan-15', function () {
    return view('Pertemuan15.index');
});

// Latihan 15: Halaman Web Konsumen API Mahasiswa
Route::get('/client-mahasiswa', function () {
    return view('Pertemuan15.Latihan.client_mahasiswa');
});

// Tugas 15: Halaman Web Konsumen API Katalog Buku
Route::get('/perpus/katalog-api', function () {
    return view('Pertemuan15.Tugas.perpus_katalog_api');
});
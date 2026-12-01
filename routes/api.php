<?php

use Illuminate\Support\Facades\Route;
use Pertemuan15\Latihan\MahasiswaApiController;
use Pertemuan15\Tugas\BukuApiController;

// Latihan 15: Endpoint CRUD RESTful API (/api/mahasiswa)
Route::apiResource('mahasiswa', MahasiswaApiController::class);

// Tugas 15: Endpoint CRUD RESTful API (/api/buku)
Route::apiResource('buku', BukuApiController::class);
<?php

use Illuminate\Support\Facades\Route;

// Halaman Portal Utama
Route::get('/', function () {
    return view('portal');
});

// Rute Pertemuan
require base_path('Pertemuan13/routes.php');
require base_path('Pertemuan14/routes.php');
require base_path('Pertemuan15/routes.php');
require base_path('Pertemuan16/routes.php');
require base_path('Pertemuan17/routes.php');
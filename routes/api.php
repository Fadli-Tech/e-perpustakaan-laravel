<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuApiController;

Route::apiResource('buku', BukuApiController::class);
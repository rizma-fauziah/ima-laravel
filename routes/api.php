<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;
use App\Http\Controllers\Api\BukuApiController;

// Route bawaan Laravel
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route API Mahasiswa
Route::apiResource('mahasiswa', MahasiswaApiController::class);

// route buku
Route::apiResource('buku', BukuApiController::class);

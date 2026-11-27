<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\KpopStoreController;
use App\Http\Controllers\LaporanController;


Route::get('/', function () {
    return view('welcome');
});


Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});


Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});


Route::prefix('perpus')->group(function () {

    
    Route::get('/register', [AuthController::class, 'register']);
    Route::post('/register', [AuthController::class, 'storeRegister']);


    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'storeLogin']);

    
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->middleware('auth');

   
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth');

 
    Route::get('/kelola-buku', function () {
        return view('perpus.katalog');
    })->middleware(['auth', 'role:pustakawan']);

   
    Route::get('/pinjam-buku', function () {
        return view('perpus.katalog');
    })->middleware(['auth', 'role:anggota']);

});


Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});


Route::prefix('kpop-store')->group(function () {

    Route::get('/', [KpopStoreController::class, 'index'])
        ->name('kpop.index');


    Route::get('/transaksi/{kode}', [KpopStoreController::class, 'transaksi'])
        ->name('kpop.transaksi');

  
    Route::get('/debug/{kode}', [KpopStoreController::class, 'debug'])
        ->name('kpop.debug');


    Route::get('/uji-error-404/{kode}', [KpopStoreController::class, 'ujiError404'])
        ->name('kpop.error404');
});
Route::view('/client-mahasiswa', 'client_mahasiswa');

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::get('/laporan', [LaporanController::class, 'index']);
Route::get('/laporan/pdf', [LaporanController::class, 'pdf']);
Route::get('/laporan/excel', [LaporanController::class, 'excel']);
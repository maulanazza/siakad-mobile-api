<?php

use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DosenController;
use App\Http\Controllers\Api\FuzzyController;
use App\Http\Controllers\Api\HakAksesController;
use App\Http\Controllers\Api\JadwalKuliahController;
use App\Http\Controllers\Api\KrsController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MataKuliahController;
use App\Http\Controllers\Api\NilaiController;
use App\Http\Controllers\Api\RuanganController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public routes (no auth)
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::apiResource('users', UserController::class);
    Route::apiResource('mahasiswa', MahasiswaController::class);
    Route::apiResource('dosens', DosenController::class);
    Route::apiResource('mata-kuliahs', MataKuliahController::class);
    Route::apiResource('ruangans', RuanganController::class);
    Route::apiResource('jadwal-kuliahs', JadwalKuliahController::class);
    Route::apiResource('krs', KrsController::class)->parameters(['krs' => 'krs']);
    Route::apiResource('absensis', AbsensiController::class);
    Route::apiResource('nilais', NilaiController::class);
    Route::apiResource('hak-akses', HakAksesController::class)->parameters(['hak-akses' => 'hak_akses']);

    // Fuzzy
    Route::get('/fuzzy', [FuzzyController::class, 'index']);
    Route::get('/fuzzy/info', [FuzzyController::class, 'info']);
    Route::post('/fuzzy', [FuzzyController::class, 'store']);
    Route::get('/fuzzy/{id}', [FuzzyController::class, 'show']);
    Route::delete('/fuzzy/{id}', [FuzzyController::class, 'destroy']);
});

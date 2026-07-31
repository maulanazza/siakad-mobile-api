<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\FuzzyController;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', fn() => view('landing'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

// Semua resource
Route::middleware('auth')->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('matkul', MataKuliahController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('ruangan', RuanganController::class);
    Route::resource('krs', KrsController::class);
    Route::resource('absensi', AbsensiController::class);
    Route::resource('nilai', NilaiController::class);

    // Modul Fuzzy
    Route::get('fuzzy', [FuzzyController::class, 'index'])->name('fuzzy.index');
    Route::get('fuzzy/info', [FuzzyController::class, 'info'])->name('fuzzy.info');
    Route::get('fuzzy/create', [FuzzyController::class, 'create'])->name('fuzzy.create');
    Route::post('fuzzy', [FuzzyController::class, 'store'])->name('fuzzy.store');
    Route::get('fuzzy/{id}', [FuzzyController::class, 'showDetail'])->name('fuzzy.show-detail');
    Route::delete('fuzzy/{id}', [FuzzyController::class, 'destroy'])->name('fuzzy.destroy');
}
);
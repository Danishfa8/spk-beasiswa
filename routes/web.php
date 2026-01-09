<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Kriteria CRUD
Route::get('kriteria/total-bobot', [KriteriaController::class, 'getTotalBobot'])->name('kriteria.totalBobot');
Route::resource('kriteria', KriteriaController::class);

// Siswa CRUD
Route::resource('siswa', SiswaController::class);

// Penilaian
Route::get('penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::post('penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');

// Perhitungan SAW
Route::get('perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');

// Hasil & Laporan
Route::get('hasil', [PerhitunganController::class, 'hasil'])->name('hasil.index');
Route::get('hasil/cetak', [PerhitunganController::class, 'cetak'])->name('hasil.cetak');

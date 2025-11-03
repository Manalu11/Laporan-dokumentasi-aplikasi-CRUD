<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Resource route untuk CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);

// Route tambahan untuk Export PDF dan Excel
Route::get('/mahasiswa/export/pdf', [MahasiswaController::class, 'cetakPDF'])->name('mahasiswa.cetakPDF');
Route::get('/mahasiswa/export/excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.exportExcel');
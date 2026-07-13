<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\DokumentasiController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('perusahaan', PerusahaanController::class);
Route::resource('dosen', DosenController::class);
Route::resource('kegiatan', KegiatanController::class);
Route::resource('dokumentasi', DokumentasiController::class);

Route::prefix('logbook')->name('logbook.')->group(function () {

    Route::get('/', [LogbookController::class, 'index'])
        ->name('index');

    Route::get('/preview', [LogbookController::class, 'preview'])
        ->name('preview');

    Route::get('/pdf', [LogbookController::class, 'pdf'])
        ->name('pdf');
});

/*Route::get('/logbook', [LogbookController::class, 'index'])
    ->name('logbook.index');

Route::get('/logbook/pdf', [LogbookController::class, 'pdf'])
    ->name('logbook.pdf');*/
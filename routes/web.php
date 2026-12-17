<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/kartu/{aset}', [AsetController::class, 'kartu'])->name('aset.kartu'); // publik

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('aset', AsetController::class)->only(['index']);
    Route::resource('lokasi', LokasiController::class)->only(['index']);
    Route::resource('laporan', LaporanController::class)->except(['show']);
    
    Route::middleware('role:admin')->group(function () {
        Route::resource('aset', AsetController::class)->except(['index', 'show']);
        Route::resource('lokasi', LokasiController::class)->except(['index', 'show']);
        Route::patch('/laporan/{laporan}/tinjau', [LaporanController::class, 'tinjau'])->name('laporan.tinjau');
    });
});
require __DIR__.'/auth.php';
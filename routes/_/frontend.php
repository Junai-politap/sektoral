<?php

use App\Http\Controllers\Frontend\AnalysisController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\DatasetController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

Route::name('frontend.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/data-sektoral', [DatasetController::class, 'index'])->name('datasets.index');
    Route::get('/data-sektoral/{dataset}', [DatasetController::class, 'show'])->name('datasets.show');
    Route::get('/data-sektoral/{dataset}/export-csv', [DatasetController::class, 'exportCsv'])->name('datasets.export-csv');
    Route::get('/data-sektoral/{dataset}/cetak', [DatasetController::class, 'printReport'])->name('datasets.print');

    Route::get('/analisis-statistik', [AnalysisController::class, 'statistics'])->name('statistics');
    Route::get('/analisis-tren', [AnalysisController::class, 'trends'])->name('trends');

    Route::get('/berita', [PageController::class, 'berita'])->name('berita');
    Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
    Route::get('/notifikasi', [PageController::class, 'notifikasi'])->name('notifikasi');
});

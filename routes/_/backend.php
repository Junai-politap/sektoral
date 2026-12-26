<?php

use App\Http\Controllers\Backend\ActivityLogController;
use App\Http\Controllers\Backend\AnalysisController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\DatasetController;
use App\Http\Controllers\Backend\ImportController;
use App\Http\Controllers\Backend\OpdController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\RegionController;
use App\Http\Controllers\Backend\SectorController;
use App\Http\Controllers\Backend\SyncController;
use App\Http\Controllers\Backend\UserController;
use Illuminate\Support\Facades\Route;

Route::name('backend.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Profil Akun
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Manajemen Akun (khusus Super Admin)
        Route::middleware('super_admin')->group(function () {
            Route::resource('users', UserController::class);
        });

        // Log Aktivitas
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Master Data
        Route::resource('opds', OpdController::class);
        Route::resource('sectors', SectorController::class);
        Route::resource('regions', RegionController::class);

        // Dataset & Series + Publikasi + Ekspor CSV
        Route::resource('datasets', DatasetController::class);
        Route::patch('/datasets/{dataset}/toggle-publish', [DatasetController::class, 'togglePublish'])
            ->name('datasets.toggle-publish');
        Route::post('/datasets/{dataset}/series', [DatasetController::class, 'storeSeries'])
            ->name('datasets.series.store');
        Route::delete('/datasets/{dataset}/series/{series}', [DatasetController::class, 'destroySeries'])
            ->name('datasets.series.destroy');
        Route::get('/datasets/{dataset}/export-csv', [DatasetController::class, 'exportCsv'])
            ->name('datasets.export-csv');

        // Sinkronisasi API Satu Data (ETL) & Upload JSON Offline
        Route::get('/sync', [SyncController::class, 'index'])->name('sync.index');
        Route::post('/sync/run', [SyncController::class, 'run'])->name('sync.run');
        Route::post('/sync/upload-json', [SyncController::class, 'uploadJson'])->name('sync.upload-json');

        // Import File CSV / Excel
        Route::get('/import', [ImportController::class, 'index'])->name('import.index');
        Route::get('/import/template', [ImportController::class, 'downloadTemplate'])->name('import.template');
        Route::post('/import', [ImportController::class, 'store'])->name('import.store');

        // Mesin Analisis Statistik & Tren
        Route::get('/analysis', [AnalysisController::class, 'index'])->name('analysis.index');
        Route::post('/analysis/{dataset}/calculate', [AnalysisController::class, 'calculate'])->name('analysis.calculate');
        Route::get('/analysis/{dataset}', [AnalysisController::class, 'show'])->name('analysis.show');
        Route::patch('/analysis/trends/{trend}/narrative', [AnalysisController::class, 'updateNarrative'])
            ->name('analysis.narrative.update');
    });
});

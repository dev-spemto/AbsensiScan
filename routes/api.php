<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\MobileSyncController;

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // =========================
    // API Presensi Siswa
    // =========================
    Route::get('/siswa/{barcode}', [SiswaController::class, 'cariBarcode']);
    Route::post('/import/siswa', [ImportController::class, 'siswa']);

    // =========================
    // API Mobile Offline-First
    // =========================
    Route::get('/mobile/master-data', [MobileSyncController::class, 'getMasterData']);
    Route::post('/mobile/sync-presensi', [MobileSyncController::class, 'syncPresensi'])
        ->middleware('throttle:30,1');
});
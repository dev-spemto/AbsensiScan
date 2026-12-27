<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengurusKelasController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\Admin\MaintenanceController;

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'index'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Semua halaman harus login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profil', [AuthController::class, 'profil'])
        ->name('profil');

    Route::middleware('role:admin')->group(function () {

        Route::get('/password', [AuthController::class, 'editPassword'])
            ->name('password.edit');

        Route::put('/password', [AuthController::class, 'updatePassword'])
            ->name('password.update');

    });

    /*
    |--------------------------------------------------------------------------
    | Menu Administrator
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/siswa/import', [ImportController::class, 'index'])
            ->name('siswa.import');

        Route::post('/siswa/import', [ImportController::class, 'store'])
            ->name('siswa.import.store');

        Route::get('/siswa/import/template', [ImportController::class, 'downloadTemplate'])
            ->name('siswa.import.template');

        Route::post(
            '/siswa/generate-barcode',
            [SiswaController::class, 'generateBarcode']
        )->name('siswa.generate-barcode');

        Route::get(
            '/siswa/{siswa}/qr',
            [SiswaController::class, 'qr']
        )->name('siswa.qr');

        Route::get('/siswa/barcode/cetak', [SiswaController::class, 'barcodeMassal'])
            ->name('siswa.barcode.massal');

        Route::get('/siswa/kartu/cetak', [SiswaController::class, 'kartuMassal'])
            ->name('siswa.kartu.massal');

        Route::post('/siswa/reset-tes', [SiswaController::class, 'resetTes'])
            ->name('siswa.reset-tes');

        Route::resource('siswa', SiswaController::class);

        Route::post('/guru/reset-tes', [GuruController::class, 'resetTes'])
            ->name('guru.reset-tes');

        Route::resource('guru', GuruController::class);

        Route::post('/pengurus-kelas/reset-tes', [PengurusKelasController::class, 'resetTes'])
            ->name('pengurus-kelas.reset-tes');

        Route::resource('pengurus-kelas', PengurusKelasController::class);

        Route::get(
            '/pengurus-kelas/{pengurus_kela}/password',
            [PengurusKelasController::class, 'editPassword']
        )->name('pengurus-kelas.password');

        Route::put(
            '/pengurus-kelas/{pengurus_kela}/password',
            [PengurusKelasController::class, 'updatePassword']
        )->name('pengurus-kelas.password.update');

        Route::post(
            '/pengurus-kelas/{pengurus_kela}/reset-password',
            [PengurusKelasController::class, 'resetPassword']
        )->name('pengurus-kelas.reset-password');

        Route::get(
            '/login-log',
            [LoginLogController::class, 'index']
        )->name('login-log.index');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan.index');

        Route::put('/pengaturan', [PengaturanController::class, 'update'])
            ->name('pengaturan.update');

        Route::post('/admin/bersihkan-file-tes', [MaintenanceController::class, 'bersihkanFileTes'])
            ->name('admin.bersihkan-file-tes');

        Route::post('/presensi/reset-tes', [PresensiController::class, 'resetTes'])
            ->name('presensi.reset-tes');

        Route::post('/izin/reset-tes', [IzinController::class, 'resetTes'])
            ->name('izin.reset-tes');
    });

    /*
    |--------------------------------------------------------------------------
    | Presensi
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,guru,ketua_kelas,wakil_kelas,sekretaris')->group(function () {

        Route::post('/presensi/scan', [PresensiController::class, 'scan'])
            ->name('presensi.scan');

        Route::resource('presensi', PresensiController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | Rekap Presensi & Izin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,guru')->group(function () {

        Route::resource('izin', IzinController::class);

        Route::get('/rekap', [RekapController::class, 'index'])
            ->name('rekap.index');

        Route::get('/rekap/export/excel', [ExportController::class, 'excel'])
            ->name('rekap.export.excel');

        Route::get('/rekap/export/pdf', [ExportController::class, 'pdf'])
            ->name('rekap.export.pdf');

        Route::get('/rekap/print', [ExportController::class, 'print'])
            ->name('rekap.print');

    });

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/activity-log',
        [ActivityLogController::class, 'index']
    )->name('activity-log.index');

});
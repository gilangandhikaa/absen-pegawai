<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Pegawai\AbsensiController as PegawaiAbsensiController;
use App\Http\Controllers\Pegawai\LaporanController as PegawaiLaporanController;
use App\Http\Controllers\Pegawai\ProfilController;
use App\Http\Controllers\AttendanceController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome')->name('welcome');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| AUTHENTICATED AREA
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE (BREEZE + CUSTOM)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Custom profile routes
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
    Route::put('/profile/settings', [ProfileController::class, 'updateSettings'])
        ->name('profile.settings.update');
    Route::delete('/profile/picture', [ProfileController::class, 'deleteProfilePicture'])
        ->name('profile.picture.delete');
    Route::get('/profile/deactivate', [ProfileController::class, 'deactivateForm'])
        ->name('profile.deactivate.form');
    Route::post('/profile/deactivate', [ProfileController::class, 'deactivate'])
        ->name('profile.deactivate');
    Route::get('/profile/export-data', [ProfileController::class, 'exportData'])
        ->name('profile.export-data');
    Route::get('/profile/activity-log', [ProfileController::class, 'activityLog'])
        ->name('profile.activity-log');
    Route::put('/profile/notifications', [ProfileController::class, 'updateNotifications'])
        ->name('profile.notifications.update');

    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE ROUTES (SHARED - Role Based)
    |--------------------------------------------------------------------------
    */
    Route::post('/absen/masuk', [AttendanceController::class, 'masuk'])
        ->name('absen.masuk');
    Route::post('/absen/keluar', [AttendanceController::class, 'keluar'])
        ->name('absen.keluar');

    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        
        // ========================
        // DATA PEGAWAI
        // ========================
        Route::resource('pegawai', PegawaiController::class)
            ->except(['destroy']); // Handle delete separately
        
        Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy'])
            ->name('pegawai.destroy');
        Route::delete('/pegawai/{pegawai}/force-delete', [PegawaiController::class, 'forceDelete'])
            ->name('pegawai.force-delete');
        Route::post('/pegawai/{pegawai}/reset-password', [PegawaiController::class, 'resetPassword'])
            ->name('pegawai.reset-password');
        Route::post('/pegawai/{pegawai}/toggle-active', [PegawaiController::class, 'toggleActive'])
            ->name('pegawai.toggle-active');
        Route::post('/pegawai/bulk-delete', [PegawaiController::class, 'bulkDelete'])
            ->name('pegawai.bulk-delete');
        Route::get('/pegawai/export/excel', [PegawaiController::class, 'exportExcel'])
            ->name('pegawai.export.excel');
        Route::get('/pegawai/export/pdf', [PegawaiController::class, 'exportPdf'])
            ->name('pegawai.export.pdf');

        // ========================
        // DATA ABSENSI
        // ========================
        Route::get('/absensi', [AdminAbsensiController::class, 'index'])
            ->name('absensi.index');
        Route::get('/absensi/{attendance}', [AdminAbsensiController::class, 'show'])
            ->name('absensi.show');
        Route::get('/absensi/{attendance}/edit', [AdminAbsensiController::class, 'edit'])
            ->name('absensi.edit');
        Route::put('/absensi/{attendance}', [AdminAbsensiController::class, 'update'])
            ->name('absensi.update');
        Route::delete('/absensi/{attendance}', [AdminAbsensiController::class, 'destroy'])
            ->name('absensi.destroy');
        Route::get('/absensi/export/excel', [AdminAbsensiController::class, 'exportExcel'])
            ->name('absensi.export.excel');
        Route::get('/absensi/export/pdf', [AdminAbsensiController::class, 'exportPdf'])
            ->name('absensi.export.pdf');
        Route::get('/absensi/rekap-pegawai', [AdminAbsensiController::class, 'rekapPegawai'])
            ->name('absensi.rekap-pegawai');
        Route::get('/absensi/rekap-pegawai/export', [AdminAbsensiController::class, 'exportRekapPegawai'])
            ->name('absensi.rekap-pegawai.export');

        // ========================
        // LAPORAN
        // ========================
        Route::get('/laporan', [AdminLaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('/laporan/filter', [AdminLaporanController::class, 'filter'])
            ->name('laporan.filter');
        Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])
            ->name('laporan.cetak');
        Route::get('/laporan/export/excel', [AdminLaporanController::class, 'exportExcel'])
            ->name('laporan.export.excel');
        Route::get('/laporan/export/pdf', [AdminLaporanController::class, 'exportPdf'])
            ->name('laporan.export.pdf');
        Route::get('/laporan/rekap-pegawai', [AdminLaporanController::class, 'rekapPegawai'])
            ->name('laporan.rekap-pegawai');
        Route::get('/laporan/rekap-pegawai/export', [AdminLaporanController::class, 'exportRekapPegawai'])
            ->name('laporan.rekap-pegawai.export');
    });

    /*
    |--------------------------------------------------------------------------
    | PEGAWAI AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:pegawai')->prefix('pegawai')->name('pegawai.')->group(function () {
        
        // ========================
        // ABSENSI
        // ========================
        Route::get('/absensi', [PegawaiAbsensiController::class, 'index'])
            ->name('absensi.index');
        Route::get('/absensi/riwayat', [PegawaiAbsensiController::class, 'riwayat'])
            ->name('absensi.riwayat');
        Route::get('/absensi/{attendance}', [PegawaiAbsensiController::class, 'show'])
            ->name('absensi.show');
        Route::get('/absensi/{attendance}/edit', [PegawaiAbsensiController::class, 'edit'])
            ->name('absensi.edit');
        Route::put('/absensi/{attendance}', [PegawaiAbsensiController::class, 'update'])
            ->name('absensi.update');
        Route::post('/absensi/request-leave', [PegawaiAbsensiController::class, 'requestLeave'])
            ->name('absensi.request-leave');
        Route::get('/absensi/export/excel', [PegawaiAbsensiController::class, 'exportExcel'])
            ->name('absensi.export.excel');
        Route::get('/absensi/export/pdf', [PegawaiAbsensiController::class, 'exportPdf'])
            ->name('absensi.export.pdf');
        Route::get('/absensi/rekap-bulanan', [PegawaiAbsensiController::class, 'rekapBulanan'])
            ->name('absensi.rekap-bulanan');

        // ========================
        // LAPORAN
        // ========================
        Route::get('/laporan', [PegawaiLaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('/laporan/{attendance}', [PegawaiLaporanController::class, 'show'])
            ->name('laporan.show');
        Route::get('/laporan/cetak', [PegawaiLaporanController::class, 'cetak'])
            ->name('laporan.cetak');
        Route::get('/laporan/export/excel', [PegawaiLaporanController::class, 'exportExcel'])
            ->name('laporan.export.excel');
        Route::get('/laporan/export/pdf', [PegawaiLaporanController::class, 'exportPdf'])
            ->name('laporan.export.pdf');
        Route::get('/laporan/rekap-bulanan', [PegawaiLaporanController::class, 'rekapBulanan'])
            ->name('laporan.rekap-bulanan');

        // ========================
        // PROFIL
        // ========================
        Route::get('/profil', [ProfilController::class, 'index'])
            ->name('profil.index');
        Route::get('/profil/edit', [ProfilController::class, 'edit'])
            ->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');
        Route::get('/profil/password/edit', [ProfilController::class, 'editPassword'])
            ->name('profil.password.edit');
        Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
            ->name('profil.password.update');
        Route::get('/profil/settings', [ProfilController::class, 'settings'])
            ->name('profil.settings');
        Route::put('/profil/settings', [ProfilController::class, 'updateSettings'])
            ->name('profil.settings.update');
        Route::get('/profil/activity-log', [ProfilController::class, 'activityLog'])
            ->name('profil.activity-log');
        Route::get('/profil/deactivate', [ProfilController::class, 'deactivateAccountForm'])
            ->name('profil.deactivate.form');
        Route::post('/profil/deactivate', [ProfilController::class, 'deactivateAccount'])
            ->name('profil.deactivate');
        Route::get('/profil/export-data', [ProfilController::class, 'exportData'])
            ->name('profil.export-data');
    });
});
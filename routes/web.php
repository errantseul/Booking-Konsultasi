<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswaController;
use App\Http\Controllers\Admin\DosenController as AdminDosenController;
use App\Http\Controllers\Admin\AktivitasController as AdminAktivitasController;

use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\JadwalController;

use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\BookingController;

use App\Http\Controllers\LogbookController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Jurusan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/mahasiswa', AdminMahasiswaController::class)
            ->except(['show']);

        Route::resource('/dosen', AdminDosenController::class)
            ->except(['show']);

        Route::get('/aktivitas', [AdminAktivitasController::class, 'index'])
            ->name('aktivitas.index');
    });

/*
|--------------------------------------------------------------------------
| Dosen
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/jadwal', [JadwalController::class, 'index'])
            ->name('jadwal.index');

        Route::post('/jadwal', [JadwalController::class, 'store'])
            ->name('jadwal.store');

        Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])
            ->name('jadwal.update');

        Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])
            ->name('jadwal.destroy');

        Route::post('/booking/{booking}/setujui', [DosenDashboardController::class, 'setujuiBooking'])
            ->name('booking.setujui');

        Route::post('/booking/{booking}/tolak', [DosenDashboardController::class, 'tolakBooking'])
            ->name('booking.tolak');

        Route::post('/booking/{booking}/selesai', [DosenDashboardController::class, 'selesaiBooking'])
            ->name('booking.selesai');

        Route::get('/logbook', [LogbookController::class, 'indexDosen'])
            ->name('logbook.index');

        Route::post('/logbook/{logbook}/validasi', [LogbookController::class, 'validasi'])
            ->name('logbook.validasi');
    });

/*
|--------------------------------------------------------------------------
| Mahasiswa
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/jadwal/tugas-akhir', [MahasiswaDashboardController::class, 'jadwalTugasAkhir'])
            ->name('jadwal.ta');

        Route::get('/jadwal/magang', [MahasiswaDashboardController::class, 'jadwalMagang'])
            ->name('jadwal.magang');

        Route::get('/jadwal/pa', [MahasiswaDashboardController::class, 'jadwalPa'])
            ->name('jadwal.pa');

        Route::post('/booking/{jadwal}', [BookingController::class, 'store'])
            ->name('booking.store');

        Route::post('/booking/{booking}/batal', [BookingController::class, 'batal'])
            ->name('booking.batal');

        Route::post('/logbook', [LogbookController::class, 'store'])
            ->name('logbook.store');

        Route::get('/history/print/{jenis}/{nip?}', [LogbookController::class, 'printMahasiswa'])
            ->name('history.print');
    });
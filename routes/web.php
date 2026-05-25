<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BalitaController;
use App\Http\Controllers\Admin\PengukuranController;
use App\Http\Controllers\Admin\PosyanduController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// ── Auth ─────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Admin & Kader Panel ───────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin|kader'])->group(function () {

    Route::get('/profile', function () {
    return view('admin.profile');
    })->name('profile');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Balita
    Route::resource('balita', BalitaController::class);

    // Pengukuran
    Route::resource('pengukuran', PengukuranController::class);

    // Jadwal Posyandu
    Route::resource('jadwal', \App\Http\Controllers\Admin\JadwalController::class);

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/export-pdf', [LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('export-excel');
    });

    // Khusus Admin: Posyandu & User Management
    Route::middleware('role:admin')->group(function () {
        Route::resource('posyandu', PosyanduController::class);
        Route::resource('users', UserController::class);
    });

});

// ── User / Orang Tua ─────────────────────────────────────────
Route::prefix('user')->name('user.')->middleware(['auth', 'role:ortu'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/balita/{balita}', [UserDashboardController::class, 'showBalita'])->name('balita.show');
});
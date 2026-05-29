<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BalitaController;
use App\Http\Controllers\Admin\PengukuranController;
use App\Http\Controllers\Admin\PosyanduController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Ortu\OrtuController;

// ── Auth ─────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Register (tamu saja) ──────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register',        [RegisterController::class, 'showStep1'])->name('register');
    Route::post('/register/step2', [RegisterController::class, 'showStep2'])->name('register.step2');
    Route::post('/register/store', [RegisterController::class, 'store'])->name('register.store');
});

// ── Admin & Kader Panel ───────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin|kader'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('balita', BalitaController::class)->parameters(['balita' => 'balita']);
    Route::resource('pengukuran',  PengukuranController::class);
    Route::resource('jadwal',      JadwalController::class);

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/',             [LaporanController::class, 'index'])->name('index');
        Route::get('/export-pdf',   [LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('export-excel');
    });

    // Profil admin & kader
    Route::get('/profile',          [App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',          [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar',  [App\Http\Controllers\Admin\ProfileController::class, 'uploadAvatar'])->name('profile.avatar');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('posyandu', PosyanduController::class);
        Route::resource('users',    UserController::class);
    });
});

// ── Panel Orang Tua ───────────────────────────────────────────
Route::prefix('user')->name('user.')->middleware(['auth', 'role:ortu'])->group(function () {

    Route::get('/dashboard',       [OrtuController::class, 'dashboard'])->name('dashboard');
    Route::get('/balita/{balita}', [OrtuController::class, 'showBalita'])->name('balita.show');
    Route::get('/jadwal',          [OrtuController::class, 'jadwal'])->name('jadwal');

    // Profil ortu
    Route::get('/profile',           [OrtuController::class, 'profile'])->name('profile');
    Route::put('/profile',           [OrtuController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password',  [OrtuController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar',   [OrtuController::class, 'uploadAvatar'])->name('profile.avatar');
});
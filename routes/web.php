<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GejalaController;
use App\Http\Controllers\AturanCfController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\PenyakitHamaController;
use App\Http\Controllers\PerbandinganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

/* ===================== AUTENTIKASI & AKSES TAMU ===================== */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/guest-access', [AuthController::class, 'guestAccess'])->name('guest.access');
Route::get('/guest-logout', [AuthController::class, 'guestLogout'])->name('guest.logout');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    if (session('is_guest')) {
        return redirect()->route('diagnosa.form');
    }
    return redirect()->route('login');
});

/* ===================== DIAGNOSA (AUTH ATAU GUEST MODE) ===================== */
Route::group(['middleware' => function ($request, $next) {
    if (auth()->check() || session('is_guest')) {
        return $next($request);
    }
    return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu atau gunakan Akses Tamu.');
}], function () {
    /* DIAGNOSA GABUNGAN (CBR + CF) */
    Route::get('/diagnosa', [\App\Http\Controllers\DiagnosaController::class, 'form'])->name('diagnosa.form');
    Route::post('/diagnosa/proses', [\App\Http\Controllers\DiagnosaController::class, 'proses'])->name('diagnosa.proses');
    Route::post('/diagnosa/clear-session', [\App\Http\Controllers\DiagnosaController::class, 'clearSession'])->name('diagnosa.clear-session');
});

/* ===================== AREA ADMIN (KHUSUS AUTH / USER TERDAFTAR) ===================== */
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* MASTER DATA GEJALA */
    Route::get('/gejala', [GejalaController::class, 'index'])->name('gejala.index');
    Route::post('/gejala', [GejalaController::class, 'store'])->name('gejala.store');
    Route::put('/gejala/{gejala}', [GejalaController::class, 'update'])->name('gejala.update');
    Route::delete('/gejala/{gejala}', [GejalaController::class, 'destroy'])->name('gejala.destroy');

    /* MASTER DATA PENYAKIT & HAMA */
    Route::get('/penyakit', [PenyakitHamaController::class, 'index'])->name('penyakit.index');
    Route::post('/penyakit', [PenyakitHamaController::class, 'store'])->name('penyakit.store');
    Route::put('/penyakit/{penyakit}', [PenyakitHamaController::class, 'update'])->name('penyakit.update');
    Route::delete('/penyakit/{penyakit}', [PenyakitHamaController::class, 'destroy'])->name('penyakit.destroy');

    /* MASTER DATA ATURAN CERTAINTY FACTOR */
    Route::get('/aturan-cf', [AturanCfController::class, 'index'])->name('aturan-cf.index');
    Route::post('/aturan-cf', [AturanCfController::class, 'store'])->name('aturan-cf.store');
    Route::put('/aturan-cf/{id}', [AturanCfController::class, 'update'])->name('aturan-cf.update');
    Route::delete('/aturan-cf/{aturanCf}', [AturanCfController::class, 'destroy'])->name('aturan-cf.destroy');

    /* RIWAYAT GABUNGAN: BASIS KASUS CBR + HASIL DIAGNOSA CF */
    Route::get('/riwayat-diagnosa', [DiagnosaController::class, 'riwayat'])->name('riwayat.diagnosa');

    Route::get('/perbandingan-akurasi', [PerbandinganController::class, 'index'])->name('perbandingan.akurasi');

    /* PROFIL PENGGUNA */
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    /* MANAJEMEN USER */
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::post('/users', [UserController::class, 'store'])->name('user.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.destroy');
});

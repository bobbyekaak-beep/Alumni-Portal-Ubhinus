<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ---------- halaman publik ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', fn () => redirect(route('home') . '#tentang'))->name('tentang');
Route::get('/informasi', fn () => redirect(route('home') . '#informasi'))->name('informasi');
Route::get('/kontak', fn () => redirect(route('home') . '#kontak'))->name('kontak');

Route::get('/direktori-alumni', [AlumniController::class, 'index'])->name('alumni.index');
Route::get('/direktori-alumni/{alumni}', [AlumniController::class, 'show'])->name('alumni.show');

// ---------- autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- admin dan petugas ----------
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kelola/alumni', [AlumniController::class, 'kelola'])->name('alumni.kelola');
    Route::get('/kelola/alumni/tambah', [AlumniController::class, 'create'])->name('alumni.create');
    Route::post('/kelola/alumni', [AlumniController::class, 'store'])->name('alumni.store');
    Route::get('/kelola/alumni/{alumni}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('/kelola/alumni/{alumni}', [AlumniController::class, 'update'])->name('alumni.update');
    Route::patch('/kelola/alumni/{alumni}/verifikasi', [AlumniController::class, 'verifikasi'])->name('alumni.verifikasi');
});

// ---------- khusus admin ----------
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/kelola/alumni/{alumni}', [AlumniController::class, 'destroy'])->name('alumni.destroy');

    Route::get('/kelola/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    Route::patch('/kelola/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
});

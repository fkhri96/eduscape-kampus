<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\StudyProgramController;

// ========================================
// HALAMAN UTAMA
// ========================================
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// ========================================
// LOGIN
// ========================================
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// ========================================
// DASHBOARD DAN LOGOUT
// ========================================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// ========================================
// MENU ADMIN (Grup Terpusat)
// ========================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ---------------------------------
        // Manajemen Pengguna (Users)
        // ---------------------------------
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // ---------------------------------
        // Manajemen Fakultas (Faculties)
        // ---------------------------------
        Route::resource('faculties', FacultyController::class);

        // ---------------------------------
        // Manajemen Program Studi (Study Programs)
        // ---------------------------------
        // Daftar prodi tampil di halaman detail fakultas, jadi index dan show tidak dipakai.
        Route::resource('study-programs', StudyProgramController::class)
            ->except(['index', 'show']);

    });

// ========================================
// MENU DOSEN
// ========================================
Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        // Route dosen ditambahkan nanti.
    });

// ========================================
// MENU MAHASISWA
// ========================================
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        // Route mahasiswa ditambahkan nanti.
    });
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\ReportController;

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

    // Dosen pengampu dan mahasiswa peserta memakai alamat file yang sama. Aksesnya diperiksa di controller.
    Route::get('/materi/{material}/file', [MaterialController::class, 'file'])
        ->name('materials.file');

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

        // ---------------------------------
        // Manajemen Mata Kuliah (Courses)
        // ---------------------------------
        Route::resource('courses', AdminCourseController::class);

        Route::post('/courses/{course}/students', [AdminCourseController::class, 'addStudents'])
            ->name('courses.students.store');

        Route::delete('/courses/{course}/students/{student}', [AdminCourseController::class, 'removeStudent'])
            ->name('courses.students.destroy');

        // ---------------------------------
        // Laporan Akademik
        // ---------------------------------
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');

    });

// ========================================
// MENU DOSEN
// ========================================
Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {

        Route::get('/mata-kuliah', [CourseController::class, 'taught'])
            ->name('courses.index');

        Route::get('/mata-kuliah/{course}', [CourseController::class, 'participants'])
            ->middleware('can:teach,course')
            ->name('courses.show');

        Route::get('/materi', [MaterialController::class, 'courses'])
            ->name('materials.index');

        Route::get('/penilaian', [GradeController::class, 'courses'])
            ->name('grades.index');

        Route::prefix('/mata-kuliah/{course}/penilaian')
            ->name('courses.grades.')
            ->middleware('can:teach,course')
            ->group(function () {
                Route::get('/', [GradeController::class, 'edit'])->name('edit');
                Route::put('/', [GradeController::class, 'update'])->name('update');
            });

        // Materi per mata kuliah, hanya untuk pengampunya
        Route::prefix('/mata-kuliah/{course}/materi')
            ->name('courses.materials.')
            ->middleware('can:teach,course')
            ->scopeBindings()
            ->group(function () {
                Route::get('/', [MaterialController::class, 'index'])->name('index');
                Route::get('/create', [MaterialController::class, 'create'])->name('create');
                Route::post('/', [MaterialController::class, 'store'])->name('store');
                Route::get('/{material}/edit', [MaterialController::class, 'edit'])->name('edit');
                Route::put('/{material}', [MaterialController::class, 'update'])->name('update');
                Route::delete('/{material}', [MaterialController::class, 'destroy'])->name('destroy');
            });

    });

// ========================================
// MENU MAHASISWA
// ========================================
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        Route::get('/mata-kuliah', [CourseController::class, 'enrolled'])
            ->name('courses.index');

        Route::get('/mata-kuliah/{course}', [MaterialController::class, 'forStudent'])
            ->middleware('can:attend,course')
            ->name('courses.show');

        Route::get('/materi', [MaterialController::class, 'latest'])
            ->name('materials.index');

        Route::get('/nilai', [GradeController::class, 'mine'])
            ->name('grades.index');

    });
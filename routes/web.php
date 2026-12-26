<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;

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

    // Jadwal mingguan, isinya mengikuti peran
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');

    // Pengaturan akun sendiri, untuk semua peran
    Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::put('/akun/foto', [AccountController::class, 'updatePhoto'])->name('account.photo.update');
    Route::delete('/akun/foto', [AccountController::class, 'destroyPhoto'])->name('account.photo.destroy');
    Route::get('/foto/{user}', [AccountController::class, 'photo'])->name('account.photo');

    // Dosen pengampu dan mahasiswa peserta memakai alamat file yang sama. Aksesnya diperiksa di controller.
    Route::get('/materi/{material}/file', [MaterialController::class, 'file'])
        ->name('materials.file');

    Route::get('/tugas/{assignment}/file', [AssignmentController::class, 'file'])
        ->name('assignments.file');

    Route::get('/pengumpulan/{submission}/file', [AssignmentController::class, 'submissionFile'])
        ->name('submissions.file');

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

        Route::post('/courses/{course}/schedules', [AdminScheduleController::class, 'store'])
            ->name('courses.schedules.store');

        Route::delete('/courses/{course}/schedules/{schedule}', [AdminScheduleController::class, 'destroy'])
            ->scopeBindings()
            ->name('courses.schedules.destroy');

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

        Route::get('/tugas', [WorkController::class, 'courses'])
            ->name('work.index');

        // Tugas dan kuis per mata kuliah, hanya untuk pengampunya
        Route::prefix('/mata-kuliah/{course}')
            ->name('courses.')
            ->middleware('can:teach,course')
            ->scopeBindings()
            ->group(function () {
                Route::get('/tugas', [WorkController::class, 'index'])->name('work.index');

                Route::resource('tugas', AssignmentController::class)->except('index')
                    ->names('assignments')->parameters(['tugas' => 'assignment']);
                Route::put('/tugas/{assignment}/nilai', [AssignmentController::class, 'grade'])->name('assignments.grade');

                Route::resource('kuis', QuizController::class)->except('index')
                    ->names('quizzes')->parameters(['kuis' => 'quiz']);
                Route::put('/kuis/{quiz}/terbit', [QuizController::class, 'publish'])->name('quizzes.publish');
                Route::post('/kuis/{quiz}/soal', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
                Route::get('/kuis/{quiz}/soal/{question}/edit', [QuizController::class, 'editQuestion'])->name('quizzes.questions.edit');
                Route::put('/kuis/{quiz}/soal/{question}', [QuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
                Route::delete('/kuis/{quiz}/soal/{question}', [QuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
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

        Route::get('/tugas', [WorkController::class, 'mine'])
            ->name('work.index');

        // Mengerjakan tugas dan kuis, hanya untuk pesertanya
        Route::prefix('/mata-kuliah/{course}')
            ->middleware('can:attend,course')
            ->scopeBindings()
            ->group(function () {
                Route::get('/tugas/{assignment}', [AssignmentController::class, 'open'])->name('assignments.show');
                Route::put('/tugas/{assignment}', [AssignmentController::class, 'submit'])->name('assignments.submit');
                Route::get('/kuis/{quiz}', [QuizAttemptController::class, 'show'])->name('quizzes.show');
                Route::post('/kuis/{quiz}/mulai', [QuizAttemptController::class, 'start'])->name('quizzes.start');
                Route::put('/kuis/{quiz}/jawaban', [QuizAttemptController::class, 'save'])->name('quizzes.save');
                Route::post('/kuis/{quiz}/kumpulkan', [QuizAttemptController::class, 'finish'])->name('quizzes.finish');
            });

        Route::get('/nilai', [GradeController::class, 'mine'])
            ->name('grades.index');

    });
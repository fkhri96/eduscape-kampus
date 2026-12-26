<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\AcademicFollowUps;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => $this->admin($user),
            'dosen' => view('dashboard.index', [
                'user' => $user,
                'title' => 'Dashboard Dosen',
                'features' => [
                    ['Mata kuliah yang diampu', 'bi-journal-text', 'dosen.courses.index', 'Lihat daftar dan pesertanya'],
                    ['Materi pembelajaran'],
                    ['Tugas dan kuis'],
                    ['Penilaian mahasiswa'],
                ],
            ]),
            'mahasiswa' => view('dashboard.index', [
                'user' => $user,
                'title' => 'Dashboard Mahasiswa',
                'features' => [
                    ['Mata kuliah saya', 'bi-journal-text', 'mahasiswa.courses.index', 'Lihat daftar dan dosennya'],
                    ['Materi belajar'],
                    ['Tugas dan kuis'],
                    ['Nilai dan progres belajar'],
                ],
            ]),
            default => abort(403, 'Role tidak dikenali.'),
        };
    }

    // Dashboard admin: ringkasan data dan apa saja yang masih perlu dibereskan
    private function admin(User $user)
    {
        $roles = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('dashboard.admin', [
            'user' => $user,
            'summary' => [
                ['Pengguna', $roles->sum(), $roles->get('dosen', 0) . ' dosen, ' . $roles->get('mahasiswa', 0) . ' mahasiswa', 'admin.users.index'],
                ['Fakultas', Faculty::count(), StudyProgram::count() . ' program studi', 'admin.faculties.index'],
                ['Mata kuliah', Course::count(), Course::sum('credits') . ' SKS', 'admin.courses.index'],
            ],
            'followUps' => AcademicFollowUps::all(),
            'latestCourses' => Course::with(['studyProgram', 'lecturer'])->latest()->latest('id')->take(5)->get(),
        ]);
    }
}

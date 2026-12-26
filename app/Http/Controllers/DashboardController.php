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
                    ['Jadwal mengajar', 'bi-calendar-week', 'schedules.index', 'Lihat jam dan ruang kuliah'],
                    ['Materi pembelajaran', 'bi-folder2-open', 'dosen.materials.index', 'Unggah dan atur per pertemuan'],
                    ['Tugas dan kuis', 'bi-pencil-square', 'dosen.work.index', 'Buat, terbitkan, lalu periksa'],
                    ['Penilaian mahasiswa', 'bi-clipboard-check', 'dosen.grades.index', 'Isi nilai tugas, UTS, dan UAS'],
                ],
            ]),
            'mahasiswa' => view('dashboard.index', [
                'user' => $user,
                'title' => 'Dashboard Mahasiswa',
                'features' => [
                    ['Mata kuliah saya', 'bi-journal-text', 'mahasiswa.courses.index', 'Lihat daftar dan dosennya'],
                    ['Jadwal kuliah', 'bi-calendar-week', 'schedules.index', 'Lihat jam, ruang, dan dosennya'],
                    ['Materi belajar', 'bi-folder2-open', 'mahasiswa.materials.index', 'Buka materi dari dosenmu'],
                    ['Tugas dan kuis', 'bi-pencil-square', 'mahasiswa.work.index', 'Kerjakan sebelum batas waktunya'],
                    ['Nilai', 'bi-clipboard-check', 'mahasiswa.grades.index', 'Lihat nilai tiap mata kuliah'],
                ],
            ]),
            default => abort(403, 'Role tidak dikenali.'),
        };
    }

    // Dashboard admin: ringkasan data dan apa saja yang masih perlu dibereskan
    private function admin(User $user)
    {
        $roles = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
        $courses = Course::count();
        $complete = Course::whereNotNull('lecturer_id')->has('students')->count();
        $empty = Course::whereNull('lecturer_id')->doesntHave('students')->count();

        return view('dashboard.admin', [
            'user' => $user,
            'summary' => [
                ['Pengguna', $roles->sum(), $roles->get('dosen', 0) . ' dosen, ' . $roles->get('mahasiswa', 0) . ' mahasiswa', 'admin.users.index', 'bi-people'],
                ['Fakultas', Faculty::count(), 'di kampus ini', 'admin.faculties.index', 'bi-building'],
                ['Program studi', StudyProgram::count(), 'di semua fakultas', 'admin.faculties.index', 'bi-mortarboard'],
                ['Mata kuliah', $courses, 'total ' . Course::sum('credits') . ' SKS', 'admin.courses.index', 'bi-journal-text'],
            ],
            'followUps' => AcademicFollowUps::all(),
            'courses' => $courses,
            // Mata kuliah siap berjalan kalau sudah punya dosen dan peserta
            'readiness' => [
                ['Sudah ada dosen dan peserta', $complete, 'var(--grafik-hijau)'],
                ['Baru ada salah satunya', $courses - $complete - $empty, 'var(--grafik-emas)'],
                ['Belum ada keduanya', $empty, 'var(--grafik-kosong)'],
            ],
            'faculties' => Faculty::withCount('courses')->orderByDesc('courses_count')->orderBy('name')->take(5)->get(),
            'latestCourses' => Course::with(['studyProgram', 'lecturer'])->latest()->latest('id')->take(4)->get(),
        ]);
    }
}

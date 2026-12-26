<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    // Jenis laporan => judulnya di layar, di kertas cetak, dan di nama file unduhan
    private const TYPES = [
        'prodi' => 'Rekap Program Studi',
        'dosen' => 'Beban Mengajar Dosen',
        'mahasiswa' => 'SKS Mahasiswa',
    ];

    // Menampilkan laporan. Laporan yang sama bisa dicetak dari browser.
    public function index(Request $request)
    {
        $filter = $this->filter($request);

        return view('admin.reports.index', [
            'types' => self::TYPES,
            'filter' => $filter,
            'faculties' => Faculty::orderBy('name')->get(),
            'report' => $this->report($filter),
            'followUps' => $this->followUps(),
            'hasCourses' => Course::exists(),
        ]);
    }

    // Mengunduh laporan yang sedang dibuka sebagai CSV
    public function export(Request $request)
    {
        $filter = $this->filter($request);
        $report = $this->report($filter);
        $filename = str(self::TYPES[$filter['jenis']])->slug() . '-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($report) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // Penanda UTF-8 supaya Excel membaca huruf dengan benar

            // Excel berbahasa Indonesia memisahkan kolom dengan titik koma
            $write = fn (array $cells) => fputcsv($file, array_map([$this, 'csvCell'], $cells), ';');

            $write([$report['name'], $report['note'], ...$report['columns']]);
            foreach ($report['rows'] as $row) {
                $write([$row['name'], $row['note'], ...$row['values']]);
            }
            if ($report['total']) {
                $write(['Total', '', ...$report['total']]);
            }

            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Membaca saringan dari alamat. Nilai yang tidak dikenal diabaikan.
    private function filter(Request $request): array
    {
        $type = (string) $request->string('jenis');
        $semester = $request->integer('semester');

        return [
            'jenis' => array_key_exists($type, self::TYPES) ? $type : 'prodi',
            'fakultas' => Faculty::find($request->integer('fakultas')),
            'semester' => $semester >= 1 && $semester <= Course::MAX_SEMESTER ? $semester : null,
        ];
    }

    // Isi laporan: dipakai tabel di layar dan file CSV, jadi angkanya selalu sama
    private function report(array $filter): array
    {
        $courses = Course::with('students:id')
            ->when($filter['fakultas'], fn ($query, $faculty) => $query->whereIn(
                'study_program_id',
                $faculty->studyPrograms()->select('id')
            ))
            ->when($filter['semester'], fn ($query, $semester) => $query->where('semester', $semester))
            ->get();

        // Tanpa saringan, akun aktif yang belum punya mata kuliah ikut ditampilkan
        $showAll = !$filter['fakultas'] && !$filter['semester'];

        return match ($filter['jenis']) {
            'prodi' => $this->studyProgramReport($courses, $filter['fakultas']),
            'dosen' => $this->lecturerReport($courses, $showAll),
            'mahasiswa' => $this->studentReport($courses, $showAll),
        };
    }

    private function studyProgramReport(Collection $courses, ?Faculty $faculty): array
    {
        $byProgram = $courses->groupBy('study_program_id');
        $summary = fn (Collection $courses) => [
            $courses->count(),
            $courses->sum('credits'),
            $courses->pluck('lecturer_id')->filter()->unique()->count(),
            $this->countStudents($courses),
        ];

        $rows = StudyProgram::with('faculty')
            ->when($faculty, fn ($query) => $query->where('faculty_id', $faculty->id))
            ->get()
            ->sortBy(fn ($program) => [$program->faculty->name, $program->degree, $program->name])
            ->map(fn ($program) => [
                'name' => "{$program->degree} {$program->name}",
                'note' => $program->faculty->name,
                'values' => $summary($byProgram->get($program->id, collect())),
            ]);

        return [
            'name' => 'Program studi',
            'note' => 'Fakultas',
            'columns' => ['Mata kuliah', 'SKS', 'Dosen', 'Mahasiswa'],
            'rows' => $rows->values(),
            'total' => $summary($courses),
        ];
    }

    private function lecturerReport(Collection $courses, bool $showAll): array
    {
        $byLecturer = $courses->whereNotNull('lecturer_id')->groupBy('lecturer_id');
        $summary = fn (Collection $courses) => [
            $courses->count(),
            $courses->sum('credits'),
            $this->countStudents($courses),
        ];

        return [
            'name' => 'Dosen',
            'note' => 'NIDN atau email',
            'columns' => ['Mata kuliah', 'SKS', 'Mahasiswa'],
            'rows' => $this->users('dosen', $byLecturer->keys(), $showAll)->map(fn ($user) => [
                'name' => $user->name,
                'note' => $user->nidn ?? $user->email,
                'values' => $summary($byLecturer->get($user->id, collect())),
            ]),
            'total' => $summary($courses->whereNotNull('lecturer_id')),
        ];
    }

    private function studentReport(Collection $courses, bool $showAll): array
    {
        // Mahasiswa => mata kuliah yang diikutinya
        $byStudent = $courses
            ->flatMap(fn ($course) => $course->students->map(fn ($student) => ['id' => $student->id, 'credits' => $course->credits]))
            ->groupBy('id');

        return [
            'name' => 'Mahasiswa',
            'note' => 'NIM atau email',
            'columns' => ['Mata kuliah', 'SKS'],
            'rows' => $this->users('mahasiswa', $byStudent->keys(), $showAll)->map(function ($user) use ($byStudent) {
                $taken = $byStudent->get($user->id, collect());

                return [
                    'name' => $user->name,
                    'note' => $user->nim ?? $user->email,
                    'values' => [$taken->count(), $taken->sum('credits')],
                ];
            }),
            'total' => null,
        ];
    }

    // Akun yang punya mata kuliah, ditambah semua akun aktif dengan peran itu kalau $showAll
    private function users(string $role, Collection $ids, bool $showAll): Collection
    {
        return User::whereIn('id', $ids)
            ->when($showAll, fn ($query) => $query->orWhere(
                fn ($q) => $q->where('role', $role)->where('is_active', true)
            ))
            ->orderBy('name')
            ->get();
    }

    // Mahasiswa yang ikut beberapa mata kuliah dihitung satu kali
    private function countStudents(Collection $courses): int
    {
        return $courses->flatMap->students->unique('id')->count();
    }

    // Data yang belum lengkap beserta halaman untuk membereskannya
    private function followUps(): Collection
    {
        $active = fn (string $role) => User::where('role', $role)->where('is_active', true);

        return collect([
            [Course::whereNull('lecturer_id')->count(), 'mata kuliah belum punya dosen', route('admin.courses.index', ['perlu' => 'dosen'])],
            [Course::doesntHave('students')->count(), 'mata kuliah belum punya peserta', route('admin.courses.index', ['perlu' => 'peserta'])],
            [$active('dosen')->doesntHave('taughtCourses')->count(), 'dosen belum mengampu mata kuliah', route('admin.reports.index', ['jenis' => 'dosen'])],
            [$active('mahasiswa')->doesntHave('enrolledCourses')->count(), 'mahasiswa belum terdaftar di mata kuliah', route('admin.reports.index', ['jenis' => 'mahasiswa'])],
        ])->filter(fn ($item) => $item[0] > 0);
    }

    private function csvCell(string|int $value): string
    {
        $value = (string) $value;

        // NIDN dan NIM bisa diawali nol. Tanpa ini Excel membuang nol di depannya.
        if (preg_match('/^0\d+$/', $value)) {
            return "=\"{$value}\"";
        }

        // Teks yang diawali tanda ini akan dijalankan Excel sebagai rumus
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'{$value}" : $value;
    }
}

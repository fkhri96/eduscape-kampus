<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Menampilkan daftar mata kuliah dengan pencarian, filter prodi, dan filter data yang belum lengkap
    public function index(Request $request)
    {
        $courses = Course::with(['studyProgram', 'lecturer'])
            ->withCount(['students', 'materials', 'assignments', 'quizzes'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                                           ->orWhere('code', 'like', "%{$search}%"));
            })
            ->when($request->filled('prodi'), fn ($query) => $query->where('study_program_id', $request->integer('prodi')))
            ->when($request->input('perlu') === 'dosen', fn ($query) => $query->whereNull('lecturer_id'))
            ->when($request->input('perlu') === 'peserta', fn ($query) => $query->doesntHave('students'))
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', [
            'courses' => $courses,
            'studyPrograms' => $this->studyPrograms(),
            'disaring' => $request->filled('search') || $request->filled('prodi') || $request->filled('perlu'),
        ]);
    }

    // Menampilkan form tambah mata kuliah
    public function create()
    {
        $studyPrograms = $this->studyPrograms();

        if ($studyPrograms->isEmpty()) {
            return redirect()->route('admin.faculties.index')
                             ->with('error', 'Tambahkan program studi dulu sebelum membuat mata kuliah.');
        }

        return view('admin.courses.create', [
            'course' => new Course(),
            'studyPrograms' => $studyPrograms,
            'lecturers' => $this->lecturers(),
        ]);
    }

    // Menyimpan mata kuliah baru
    public function store(Request $request)
    {
        $course = Course::create($this->validateCourse($request));

        // Langsung ke halaman detail supaya pesertanya bisa segera diisi
        return redirect()->route('admin.courses.show', $course)
                         ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    // Menampilkan detail mata kuliah dan pesertanya
    public function show(Course $course)
    {
        $course->load(['studyProgram.faculty', 'lecturer', 'schedules', 'students' => fn ($query) => $query->orderBy('name')]);

        // Mahasiswa dari prodi yang sama tampil lebih dulu
        $available = User::with('studyProgram')->where('role', 'mahasiswa')
            ->where('is_active', true)
            ->whereNotIn('id', $course->students->modelKeys())
            ->orderByRaw('case when study_program_id = ? then 0 when study_program_id is null then 2 else 1 end', [$course->study_program_id])
            ->orderBy('study_program_id')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (User $student) => $student->studyProgram ? $student->studyProgram->degree . ' ' . $student->studyProgram->name : 'Belum ada prodi');

        return view('admin.courses.show', compact('course', 'available'));
    }

    // Menampilkan form edit mata kuliah
    public function edit(Course $course)
    {
        return view('admin.courses.edit', [
            'course' => $course,
            'studyPrograms' => $this->studyPrograms(),
            'lecturers' => $this->lecturers($course),
        ]);
    }

    // Memperbarui data mata kuliah
    public function update(Request $request, Course $course)
    {
        $course->update($this->validateCourse($request, $course));

        return redirect()->route('admin.courses.show', $course)
                         ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    // Menghapus mata kuliah beserta daftar peserta dan materinya
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Mata kuliah berhasil dihapus.');
    }

    // Menambahkan mahasiswa yang dicentang sebagai peserta
    public function addStudents(Request $request, Course $course)
    {
        $data = $request->validate([
            'students' => ['required', 'array'],
            'students.*' => ['integer', Rule::exists('users', 'id')->where('role', 'mahasiswa')->where('is_active', true)],
        ], [
            'students.required' => 'Pilih minimal satu mahasiswa.',
            'students.*.exists' => 'Ada mahasiswa yang tidak ditemukan atau akunnya tidak aktif.',
        ]);

        $added = count($course->students()->syncWithoutDetaching($data['students'])['attached']);

        return redirect()->route('admin.courses.show', $course)
                         ->with('success', "{$added} mahasiswa ditambahkan sebagai peserta.");
    }

    // Mengeluarkan mahasiswa dari mata kuliah. Akunnya tidak dihapus.
    public function removeStudent(Course $course, User $student)
    {
        $course->students()->detach($student);

        return redirect()->route('admin.courses.show', $course)
                         ->with('success', "{$student->name} dikeluarkan dari mata kuliah ini.");
    }

    private function studyPrograms()
    {
        return StudyProgram::orderBy('name')->orderBy('degree')->get();
    }

    // Dosen aktif, ditambah pengampu saat ini kalau akunnya sudah dinonaktifkan
    private function lecturers(?Course $course = null)
    {
        return User::where('role', 'dosen')
            ->where(fn ($query) => $query->where('is_active', true)->orWhere('id', $course?->lecturer_id))
            ->orderBy('name')
            ->get();
    }

    private function validateCourse(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'study_program_id' => ['required', Rule::exists('study_programs', 'id')],
            'lecturer_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'dosen')],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('courses', 'code')->ignore($course)],
            'credits' => ['required', 'integer', 'between:1,' . Course::MAX_CREDITS],
            'semester' => ['required', 'integer', 'between:1,' . Course::MAX_SEMESTER],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka.',
            'between' => ':attribute harus antara :min dan :max.',
            'code.unique' => 'Kode ini sudah dipakai mata kuliah lain.',
            'study_program_id.exists' => 'Program studi yang dipilih tidak ditemukan.',
            'lecturer_id.exists' => 'Dosen yang dipilih tidak ditemukan.',
        ], [
            'study_program_id' => 'Program studi',
            'lecturer_id' => 'Dosen pengampu',
            'name' => 'Nama mata kuliah',
            'code' => 'Kode mata kuliah',
            'credits' => 'SKS',
            'semester' => 'Semester',
        ]);
    }
}

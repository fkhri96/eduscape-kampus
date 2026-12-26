<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

// Materi pembelajaran. Dosen mengelolanya, mahasiswa membukanya. Hak aksesnya diatur di CoursePolicy lewat rute.
class MaterialController extends Controller
{
    // Dosen memilih mata kuliah yang materinya mau diatur
    public function courses(Request $request)
    {
        $courses = $request->user()->taughtCourses()
            ->with('studyProgram')
            ->withCount('materials')
            ->withMax('materials', 'created_at')
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('materials.courses', compact('courses'));
    }

    // Materi satu mata kuliah, untuk dosen pengampunya
    public function index(Course $course)
    {
        $course->loadCount(['students', 'materials']);

        return view('materials.index', ['course' => $course, 'meetings' => $this->byMeeting($course)]);
    }

    public function create(Course $course)
    {
        return view('materials.create', ['course' => $course, 'material' => new Material()]);
    }

    public function store(Request $request, Course $course)
    {
        $data = $this->validateMaterial($request);

        $course->materials()->make()->saveWithFile($request, $data, 'materi');

        return redirect()->route('dosen.courses.materials.index', $course)
                         ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Course $course, Material $material)
    {
        return view('materials.edit', compact('course', 'material'));
    }

    public function update(Request $request, Course $course, Material $material)
    {
        $material->saveWithFile($request, $this->validateMaterial($request, $material), 'materi');

        return redirect()->route('dosen.courses.materials.index', $course)
                         ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Course $course, Material $material)
    {
        $material->delete();

        return redirect()->route('dosen.courses.materials.index', $course)
                         ->with('success', 'Materi berhasil dihapus.');
    }

    // Materi terbaru dari semua mata kuliah yang diikuti mahasiswa
    public function latest(Request $request)
    {
        $materials = Material::whereIn('course_id', $request->user()->enrolledCourses()->select('courses.id'))
            ->with('course')
            ->latest()->latest('id')
            ->paginate(15);

        return view('materials.latest', compact('materials'));
    }

    // Materi satu mata kuliah, untuk mahasiswa pesertanya
    public function forStudent(Request $request, Course $course)
    {
        $course->load(['studyProgram', 'lecturer'])->loadCount('students');

        return view('materials.student', [
            'course' => $course,
            'meetings' => $this->byMeeting($course),
            'work' => WorkController::forStudent($request->user(), collect([$course->id]))->sortBy('item.due_at'),
        ]);
    }

    // Membuka PDF dan gambar di browser, jenis lainnya diunduh
    public function file(Material $material)
    {
        $this->authorize('openMaterial', $material->course);

        return $material->fileResponse();
    }

    private function byMeeting(Course $course)
    {
        return $course->materials()->orderBy('meeting')->orderBy('id')->get()->groupBy('meeting');
    }

    private function validateMaterial(Request $request, ?Material $material = null): array
    {
        $rules = Material::attachmentRules();
        array_unshift($rules['file'], Rule::requiredIf(! $request->filled('link') && ! $material?->keepsFile($request)));

        $data = $request->validate([
            'meeting' => ['required', 'integer', 'between:1,' . Material::MAX_MEETING],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            ...$rules,
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'meeting.*' => 'Pilih pertemuan dari daftar.',
            'file.required' => 'Unggah file atau isi tautannya, minimal salah satu.',
            ...Material::attachmentMessages(),
        ], [
            'title' => 'Judul',
            'description' => 'Penjelasan',
            'link' => 'Tautan',
        ]);

        return Arr::only($data, ['meeting', 'title', 'description', 'link']);
    }
}

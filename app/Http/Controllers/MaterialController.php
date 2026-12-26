<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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

        $course->materials()->create($data + $this->storeFile($request));

        return redirect()->route('dosen.courses.materials.index', $course)
                         ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Course $course, Material $material)
    {
        return view('materials.edit', compact('course', 'material'));
    }

    public function update(Request $request, Course $course, Material $material)
    {
        $data = $this->validateMaterial($request, $material);
        $oldPath = $material->file_path;

        if ($request->hasFile('file')) {
            $data += $this->storeFile($request);
        } elseif ($request->boolean('remove_file')) {
            $data += ['file_path' => null, 'file_name' => null, 'file_size' => null];
        }

        $material->update($data);

        // File lama baru dihapus setelah penggantinya tersimpan
        if ($material->file_path !== $oldPath) {
            Material::deleteFile($oldPath);
        }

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
    public function forStudent(Course $course)
    {
        $course->load(['studyProgram', 'lecturer'])->loadCount('students');

        return view('materials.student', ['course' => $course, 'meetings' => $this->byMeeting($course)]);
    }

    // Membuka PDF dan gambar di browser, jenis lainnya diunduh
    public function file(Material $material)
    {
        $this->authorize('openMaterial', $material->course);

        abort_unless($material->file_path && Material::disk()->exists($material->file_path), 404, 'File materi ini tidak ditemukan.');

        return Material::disk()->response($material->file_path, $material->file_name, [
            'Content-Type' => $material->viewable_as ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ], $material->viewable_as ? 'inline' : 'attachment');
    }

    private function byMeeting(Course $course)
    {
        return $course->materials()->orderBy('meeting')->orderBy('id')->get()->groupBy('meeting');
    }

    private function storeFile(Request $request): array
    {
        if (! $file = $request->file('file')) {
            return [];
        }

        $path = $file->store('materi', 'local');

        if (! $path) {
            throw ValidationException::withMessages(['file' => 'File gagal disimpan di server. Coba unggah lagi.']);
        }

        $name = $file->getClientOriginalName();

        return [
            'file_path' => $path,
            'file_name' => Str::limit(pathinfo($name, PATHINFO_FILENAME), 200, '') . '.' . strtolower(pathinfo($name, PATHINFO_EXTENSION)),
            'file_size' => $file->getSize(),
        ];
    }

    private function validateMaterial(Request $request, ?Material $material = null): array
    {
        $keepsFile = $material?->file_path && ! $request->boolean('remove_file');

        $data = $request->validate([
            'meeting' => ['required', 'integer', 'between:1,' . Material::MAX_MEETING],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => [
                'bail',
                Rule::requiredIf(! $request->filled('link') && ! $keepsFile),
                'nullable',
                'file',
                'max:' . Material::MAX_MB * 1024,
                'extensions:' . implode(',', array_keys(Material::FILE_TYPES)),
            ],
            // Hanya http dan https, supaya tautan tidak bisa berisi skrip
            'link' => ['nullable', 'max:2048', 'url:http,https'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'meeting.*' => 'Pilih pertemuan dari daftar.',
            'file.required' => 'Unggah file atau isi tautannya, minimal salah satu.',
            'file.uploaded' => 'File gagal diunggah. Ukurannya mungkin melebihi batas server.',
            'file.max' => 'Ukuran file maksimal ' . Material::MAX_MB . ' MB.',
            'file.extensions' => 'Jenis file ini belum didukung. Pakai PDF, Word, PowerPoint, Excel, ZIP, JPG, atau PNG.',
            'link.url' => 'Tautan harus lengkap, diawali http:// atau https://.',
        ], [
            'title' => 'Judul',
            'description' => 'Penjelasan',
            'link' => 'Tautan',
        ]);

        return Arr::only($data, ['meeting', 'title', 'description', 'link']);
    }
}

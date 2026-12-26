<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacultyController extends Controller
{
    // Menampilkan daftar fakultas beserta jumlah prodinya
    public function index()
    {
        $faculties = Faculty::withCount(['studyPrograms', 'courses'])->latest()->paginate(10);

        return view('admin.faculties.index', compact('faculties'));
    }

    // Menampilkan form tambah fakultas
    public function create()
    {
        return view('admin.faculties.create', ['faculty' => new Faculty()]);
    }

    // Menyimpan fakultas baru
    public function store(Request $request)
    {
        $faculty = Faculty::create($this->validateFaculty($request));

        // Langsung ke halaman detail supaya prodinya bisa segera diisi
        return redirect()->route('admin.faculties.show', $faculty)
                         ->with('success', 'Fakultas berhasil ditambahkan.');
    }

    // Menampilkan detail fakultas dan daftar prodinya
    public function show(Faculty $faculty)
    {
        $faculty->load(['studyPrograms' => fn ($query) => $query->withCount('courses')->orderBy('degree')->orderBy('name')]);

        return view('admin.faculties.show', compact('faculty'));
    }

    // Menampilkan form edit fakultas
    public function edit(Faculty $faculty)
    {
        return view('admin.faculties.edit', compact('faculty'));
    }

    // Memperbarui data fakultas
    public function update(Request $request, Faculty $faculty)
    {
        $faculty->update($this->validateFaculty($request, $faculty));

        return redirect()->route('admin.faculties.show', $faculty)
                         ->with('success', 'Fakultas berhasil diperbarui.');
    }

    // Menghapus fakultas (prodi di dalamnya ikut terhapus oleh database)
    public function destroy(Faculty $faculty)
    {
        $faculty->delete();

        return redirect()->route('admin.faculties.index')
                         ->with('success', 'Fakultas berhasil dihapus.');
    }

    private function validateFaculty(Request $request, ?Faculty $faculty = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('faculties', 'code')->ignore($faculty)],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'code.unique' => 'Kode ini sudah dipakai fakultas lain.',
        ], [
            'name' => 'Nama fakultas',
            'code' => 'Kode fakultas',
            'description' => 'Deskripsi',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudyProgramController extends Controller
{
    // Menampilkan form tambah prodi. ?faculty=ID memilih fakultasnya otomatis.
    public function create(Request $request)
    {
        $faculties = Faculty::orderBy('name')->get();

        if ($faculties->isEmpty()) {
            return redirect()->route('admin.faculties.index')
                             ->with('error', 'Tambahkan fakultas dulu sebelum membuat program studi.');
        }

        $studyProgram = new StudyProgram([
            'faculty_id' => $faculties->find($request->integer('faculty'))?->id,
        ]);

        return view('admin.study-programs.create', compact('studyProgram', 'faculties'));
    }

    // Menyimpan prodi baru
    public function store(Request $request)
    {
        $studyProgram = StudyProgram::create($this->validateStudyProgram($request));

        return redirect()->route('admin.faculties.show', $studyProgram->faculty_id)
                         ->with('success', 'Program studi berhasil ditambahkan.');
    }

    // Menampilkan form edit prodi
    public function edit(StudyProgram $studyProgram)
    {
        $faculties = Faculty::orderBy('name')->get();

        return view('admin.study-programs.edit', compact('studyProgram', 'faculties'));
    }

    // Memperbarui data prodi
    public function update(Request $request, StudyProgram $studyProgram)
    {
        $studyProgram->update($this->validateStudyProgram($request, $studyProgram));

        return redirect()->route('admin.faculties.show', $studyProgram->faculty_id)
                         ->with('success', 'Program studi berhasil diperbarui.');
    }

    // Menghapus prodi
    public function destroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();

        return redirect()->route('admin.faculties.show', $studyProgram->faculty_id)
                         ->with('success', 'Program studi berhasil dihapus.');
    }

    private function validateStudyProgram(Request $request, ?StudyProgram $studyProgram = null): array
    {
        return $request->validate([
            'faculty_id' => ['required', Rule::exists('faculties', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('study_programs', 'code')->ignore($studyProgram)],
            'degree' => ['required', Rule::in(StudyProgram::DEGREES)],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'code.unique' => 'Kode ini sudah dipakai program studi lain.',
            'faculty_id.exists' => 'Fakultas yang dipilih tidak ditemukan.',
            'degree.in' => 'Pilih jenjang dari daftar.',
        ], [
            'faculty_id' => 'Fakultas',
            'name' => 'Nama program studi',
            'code' => 'Kode program studi',
            'degree' => 'Jenjang',
        ]);
    }
}

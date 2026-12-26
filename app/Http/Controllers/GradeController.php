<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Penilaian. Dosen mengisinya, mahasiswa melihat nilainya sendiri.
class GradeController extends Controller
{
    // Dosen memilih mata kuliah yang mau dinilai
    public function courses(Request $request)
    {
        $courses = $request->user()->taughtCourses()
            ->with(['studyProgram', 'students'])
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('grades.courses', compact('courses'));
    }

    // Tabel nilai satu mata kuliah, hanya untuk pengampunya (diperiksa di rute)
    public function edit(Course $course)
    {
        $course->load(['students' => fn ($query) => $query->orderByProgram()])->loadCount('materials');

        return view('grades.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $keys = array_keys(Enrollment::COMPONENTS);

        $data = $request->validate([
            'weights' => ['required', 'array:' . implode(',', $keys)],
            ...collect($keys)->mapWithKeys(fn ($key) => ["weights.{$key}" => ['required', 'integer', 'between:0,100']]),
            'scores' => ['nullable', 'array'],
            'scores.*' => ['array:' . implode(',', $keys)],
            'scores.*.*' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,100'],
        ], [
            'weights.*' => 'Bobot harus angka bulat 0 sampai 100.',
            'scores.*.*.*' => 'Isi 0 sampai 100, maksimal 2 angka desimal.',
        ]);

        if (array_sum($data['weights']) !== 100) {
            throw ValidationException::withMessages([
                'weights' => 'Jumlah bobot harus 100%, sekarang ' . array_sum($data['weights']) . '%.',
            ]);
        }

        DB::transaction(function () use ($course, $data, $keys) {
            $course->forceFill(collect($keys)->mapWithKeys(fn ($key) => ["{$key}_weight" => $data['weights'][$key]])->all())->save();

            // Hanya peserta mata kuliah ini yang disimpan, kiriman lain diabaikan
            foreach ($course->students as $student) {
                $scores = $data['scores'][$student->id] ?? null;

                if ($scores !== null) {
                    $course->students()->updateExistingPivot($student->id,
                        collect($scores)->mapWithKeys(fn ($score, $key) => ["{$key}_score" => $score])->all());
                }
            }
        });

        return redirect()->route('dosen.courses.grades.edit', $course)
                         ->with('success', 'Nilai berhasil disimpan.');
    }

    // Nilai mahasiswa yang sedang masuk
    public function mine(Request $request)
    {
        $courses = $request->user()->enrolledCourses()
            ->with('lecturer')
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('grades.mine', compact('courses'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

// Halaman mata kuliah untuk dosen dan mahasiswa. Pengaturannya ada di Admin\CourseController.
class CourseController extends Controller
{
    // Mata kuliah yang diampu dosen
    public function taught(Request $request)
    {
        $courses = $request->user()->taughtCourses()
            ->with('studyProgram')
            ->withCount('students')
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('courses.taught', compact('courses'));
    }

    // Daftar peserta, hanya untuk dosen pengampunya
    public function participants(Request $request, Course $course)
    {
        abort_unless($course->lecturer_id === $request->user()->id, 403, 'Kamu bukan pengampu mata kuliah ini.');

        $course->load(['studyProgram', 'students' => fn ($query) => $query->orderBy('name')]);

        return view('courses.participants', compact('course'));
    }

    // Mata kuliah yang diikuti mahasiswa
    public function enrolled(Request $request)
    {
        $courses = $request->user()->enrolledCourses()
            ->with(['studyProgram', 'lecturer'])
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('courses.enrolled', compact('courses'));
    }
}

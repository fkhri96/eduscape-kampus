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
            ->withCount(['students', 'materials'])
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('courses.taught', compact('courses'));
    }

    // Daftar peserta, hanya untuk dosen pengampunya (diperiksa di rute)
    public function participants(Course $course)
    {
        $course->load(['studyProgram', 'students' => fn ($query) => $query->orderByProgram()])->loadCount('materials');

        return view('courses.participants', compact('course'));
    }

    // Mata kuliah yang diikuti mahasiswa
    public function enrolled(Request $request)
    {
        $courses = $request->user()->enrolledCourses()
            ->with(['studyProgram', 'lecturer'])
            ->withCount('materials')
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('courses.enrolled', compact('courses'));
    }
}

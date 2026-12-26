<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSchedule;
use Illuminate\Http\Request;

// Jadwal mingguan: admin melihat semuanya, dosen yang diampunya, mahasiswa yang diikutinya
class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';
        $semesters = $isAdmin ? Course::has('schedules')->distinct()->orderBy('semester')->pluck('semester') : collect();
        $semester = $semesters->contains($request->integer('semester')) ? $request->integer('semester') : null;

        $schedules = CourseSchedule::with(['course.studyProgram', 'course.lecturer'])
            ->when($user->role === 'dosen', fn ($query) => $query->whereRelation('course', 'lecturer_id', $user->id))
            ->when($user->role === 'mahasiswa', fn ($query) => $query->whereIn('course_id', $user->enrolledCourses()->select('courses.id')))
            ->when($semester, fn ($query) => $query->whereRelation('course', 'semester', $semester))
            ->orderBy('day')->orderBy('starts_at')->orderBy('class_group')->orderBy('id')
            ->get();

        return view('schedules.index', [
            'days' => $schedules->groupBy('day'),
            'user' => $user,
            'semesters' => $semesters,
            'semester' => $semester,
            'today' => now('Asia/Jakarta')->dayOfWeekIso,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Jam kuliah satu mata kuliah, diatur dari halaman detailnya
class ScheduleController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $data = $request->validateWithBag('schedule', [
            'day' => ['required', Rule::in(array_keys(CourseSchedule::DAYS))],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'room' => ['nullable', 'string', 'max:50'],
            'class_group' => ['nullable', 'string', 'max:10'],
        ], [
            'day.*' => 'Pilih harinya.',
            'starts_at.*' => 'Isi jam mulai, misalnya 08:30.',
            'ends_at.after' => 'Jam selesai harus sesudah jam mulai.',
            'ends_at.*' => 'Isi jam selesai, misalnya 10:10.',
            'max' => 'Maksimal :max karakter.',
        ]);

        $course->schedules()->create($data);

        return redirect()->route('admin.courses.show', $course)->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function destroy(Course $course, CourseSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.courses.show', $course)->with('success', 'Jadwal berhasil dihapus.');
    }
}

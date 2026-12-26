<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

// Daftar gabungan tugas dan kuis
class WorkController extends Controller
{
    // Dosen memilih mata kuliah
    public function courses(Request $request)
    {
        $courses = $request->user()->taughtCourses()
            ->with('studyProgram')
            ->withCount(['assignments', 'quizzes'])
            ->orderBy('semester')->orderBy('name')
            ->get();

        return view('work.courses', compact('courses'));
    }

    // Tugas dan kuis satu mata kuliah, untuk dosen pengampunya
    public function index(Course $course)
    {
        QuizAttempt::finishExpired();

        // Hanya peserta yang masih terdaftar yang dihitung
        $enrolled = fn (Builder $query) => $query->whereIn('user_id', $course->students()->select('users.id'));

        return view('work.index', [
            'course' => $course->loadCount(['students', 'materials']),
            'assignments' => $course->assignments()->withCount([
                'submissions' => $enrolled,
                'submissions as ungraded_count' => fn (Builder $query) => $enrolled($query)->whereNull('score'),
            ])->orderByDesc('due_at')->get(),
            'quizzes' => $course->quizzes()->withCount(['questions', 'attempts' => $enrolled])->orderByDesc('due_at')->get(),
        ]);
    }

    // Semua tugas dan kuis mahasiswa yang sedang masuk
    public function mine(Request $request)
    {
        $items = self::forStudent($request->user(), $request->user()->enrolledCourses()->pluck('courses.id'));

        return view('work.mine', [
            'todo' => $items->where('todo', true)->sortBy('item.due_at'),
            'done' => $items->where('todo', false)->sortByDesc('item.due_at'),
        ]);
    }

    // Tugas dan kuis beserta keadaannya bagi satu mahasiswa: ['item', 'todo', 'status', 'warna', 'aksi']
    public static function forStudent(User $student, Collection $courseIds): Collection
    {
        QuizAttempt::finishExpired();

        $own = fn ($query) => $query->where('user_id', $student->id);

        $assignments = Assignment::whereIn('course_id', $courseIds)->with(['course', 'submissions' => $own])->get()
            ->map(function (Assignment $item) {
                $submission = $item->submissions->first();

                return ['item' => $item, 'todo' => ! $submission] + match (true) {
                    $submission?->score !== null => ['status' => 'Nilai ' . self::score($submission->score), 'warna' => 'hijau', 'aksi' => 'Lihat'],
                    (bool) $submission => ['status' => 'Sudah dikumpulkan', 'warna' => 'hijau', 'aksi' => 'Lihat'],
                    $item->isPastDue() => ['status' => 'Lewat batas waktu', 'warna' => 'emas', 'aksi' => 'Kerjakan'],
                    default => ['status' => 'Belum dikerjakan', 'warna' => '', 'aksi' => 'Kerjakan'],
                };
            });

        $quizzes = Quiz::whereIn('course_id', $courseIds)->where('is_published', true)->with(['course', 'attempts' => $own])->get()
            ->map(function (Quiz $item) {
                $attempt = $item->attempts->first();

                return ['item' => $item, 'todo' => $attempt ? ! $attempt->submitted_at : ! $item->isPastDue()] + match (true) {
                    (bool) $attempt?->submitted_at => ['status' => 'Nilai ' . self::score($attempt->score), 'warna' => 'hijau', 'aksi' => 'Lihat'],
                    (bool) $attempt => ['status' => 'Sedang dikerjakan', 'warna' => 'emas', 'aksi' => 'Lanjutkan'],
                    $item->isPastDue() => ['status' => 'Tidak dikerjakan', 'warna' => '', 'aksi' => 'Lihat'],
                    default => ['status' => 'Belum dikerjakan', 'warna' => '', 'aksi' => 'Kerjakan'],
                };
            });

        return $assignments->toBase()->concat($quizzes);
    }

    private static function score(float $score): string
    {
        return Enrollment::format($score);
    }
}

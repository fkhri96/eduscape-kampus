<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Pengerjaan kuis oleh mahasiswa. Waktunya dihitung di server, jam di layar hanya penunjuk.
class QuizAttemptController extends Controller
{
    public function show(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensurePublished($quiz);
        QuizAttempt::finishExpired();

        $attempt = $this->ownAttempt($request, $quiz);
        $quiz->load('questions');

        if ($attempt && ! $attempt->submitted_at) {
            // Halaman lama dari tombol Back tidak boleh menampilkan sisa waktu dan jawaban yang sudah usang
            return response()->view('quizzes.take', compact('course', 'quiz', 'attempt'))->header('Cache-Control', 'no-store');
        }

        return view('quizzes.open', compact('course', 'quiz', 'attempt'));
    }

    public function start(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensurePublished($quiz);

        $started = DB::transaction(function () use ($request, $quiz) {
            $quiz = Quiz::lockForUpdate()->findOrFail($quiz->id);

            if ($this->ownAttempt($request, $quiz)) {
                return true;
            }

            if (! $quiz->is_published || $quiz->isPastDue()) {
                return false;
            }

            return (bool) $quiz->attempts()->create([
                'user_id' => $request->user()->id,
                'ends_at' => now()->addMinutes($quiz->duration)->min($quiz->due_at),
            ]);
        });

        $back = $this->toQuiz($course, $quiz);

        return $started ? $back : $back->with('error', 'Kuis ini sudah ditutup.');
    }

    // Dipanggil otomatis setiap kali mahasiswa memilih jawaban
    public function save(Request $request, Course $course, Quiz $quiz)
    {
        $saved = $this->ownAttempt($request, $quiz)?->saveAnswers((array) $request->input('answers'));

        return response()->json(['saved' => (bool) $saved], $saved ? 200 : 409);
    }

    public function finish(Request $request, Course $course, Quiz $quiz)
    {
        $attempt = $this->ownAttempt($request, $quiz);

        abort_unless($attempt, 404, 'Kamu belum memulai kuis ini.');

        $onTime = $attempt->saveAnswers((array) $request->input('answers'));
        $attempt->finish();

        return $this->toQuiz($course, $quiz)->with('success', $onTime
            ? 'Jawabanmu sudah dikumpulkan.'
            : 'Kuis ini sudah selesai. Yang dinilai adalah jawaban terakhir yang tersimpan.');
    }

    private function ownAttempt(Request $request, Quiz $quiz): ?QuizAttempt
    {
        return $quiz->attempts()->where('user_id', $request->user()->id)->first();
    }

    private function toQuiz(Course $course, Quiz $quiz)
    {
        return redirect()->route('mahasiswa.quizzes.show', [$course, $quiz]);
    }

    private function ensurePublished(Quiz $quiz): void
    {
        abort_unless($quiz->is_published, 404);
    }
}

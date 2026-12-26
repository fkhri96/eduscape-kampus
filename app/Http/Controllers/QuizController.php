<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Kuis pilihan ganda untuk dosen. Pengerjaannya ada di QuizAttemptController.
class QuizController extends Controller
{
    public function create(Course $course)
    {
        return view('quizzes.create', ['course' => $course, 'quiz' => new Quiz()]);
    }

    public function store(Request $request, Course $course)
    {
        $quiz = $course->quizzes()->create($this->validateQuiz($request, new Quiz()));

        return $this->toQuiz($course, $quiz, 'Kuis dibuat sebagai draf. Tambahkan soalnya, lalu terbitkan.');
    }

    // Soal, dan hasil peserta kalau sudah terbit
    public function show(Course $course, Quiz $quiz)
    {
        QuizAttempt::finishExpired();

        return view('quizzes.show', [
            'course' => $course,
            'quiz' => $quiz->load('questions'),
            'students' => $course->students()->orderBy('name')->get(),
            'attempts' => $quiz->attempts->keyBy('user_id'),
        ]);
    }

    public function edit(Course $course, Quiz $quiz)
    {
        return view('quizzes.edit', compact('course', 'quiz'));
    }

    public function update(Request $request, Course $course, Quiz $quiz)
    {
        $quiz->update($this->validateQuiz($request, $quiz));

        return $this->toQuiz($course, $quiz, 'Kuis berhasil diperbarui.');
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('dosen.courses.work.index', $course)->with('success', 'Kuis berhasil dihapus.');
    }

    // Terbitkan, atau tarik lagi jadi draf selama belum ada yang mengerjakan
    public function publish(Request $request, Course $course, Quiz $quiz)
    {
        $publish = $request->boolean('publish');

        $error = DB::transaction(function () use ($quiz, $publish) {
            $quiz = Quiz::lockForUpdate()->findOrFail($quiz->id);

            $error = match (true) {
                $publish && ! $quiz->questions()->exists() => 'Tambahkan minimal satu soal sebelum menerbitkan kuis.',
                $publish && $quiz->isPastDue() => 'Batas waktunya sudah lewat. Ubah dulu sebelum menerbitkan kuis.',
                ! $publish && $quiz->attempts()->exists() => 'Kuis ini sudah dikerjakan mahasiswa, jadi tidak bisa ditarik lagi.',
                default => null,
            };

            if (! $error) {
                $quiz->update(['is_published' => $publish]);
            }

            return $error;
        });

        return $error
            ? back()->with('error', $error)
            : $this->toQuiz($course, $quiz, $publish ? 'Kuis sudah terbit dan bisa dikerjakan mahasiswa.' : 'Kuis kembali jadi draf.');
    }

    // ===== Soal =====

    public function storeQuestion(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensureDraft($quiz);
        $quiz->questions()->create($this->validateQuestion($request));

        return $this->toQuiz($course, $quiz, 'Soal berhasil ditambahkan.');
    }

    public function editQuestion(Course $course, Quiz $quiz, Question $question)
    {
        $this->ensureDraft($quiz);

        return view('quizzes.question', compact('course', 'quiz', 'question'));
    }

    public function updateQuestion(Request $request, Course $course, Quiz $quiz, Question $question)
    {
        $this->ensureDraft($quiz);
        $question->update($this->validateQuestion($request));

        return $this->toQuiz($course, $quiz, 'Soal berhasil diperbarui.');
    }

    public function destroyQuestion(Course $course, Quiz $quiz, Question $question)
    {
        $this->ensureDraft($quiz);
        $question->delete();

        return $this->toQuiz($course, $quiz, 'Soal berhasil dihapus.');
    }

    private function toQuiz(Course $course, Quiz $quiz, string $message)
    {
        return redirect()->route('dosen.courses.quizzes.show', [$course, $quiz])->with('success', $message);
    }

    // Soal yang sudah terbit tidak boleh berubah, supaya semua mahasiswa dinilai dari soal yang sama
    private function ensureDraft(Quiz $quiz): void
    {
        abort_if($quiz->is_published, 403, 'Kuis ini sudah terbit. Tarik jadi draf dulu untuk mengubah soalnya.');
    }

    private function validateQuiz(Request $request, Quiz $quiz): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'between:1,' . Quiz::MAX_DURATION],
            'due_at' => $quiz->dueRules(),
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'duration.*' => 'Isi lama pengerjaan 1 sampai ' . Quiz::MAX_DURATION . ' menit.',
            'due_at.date_format' => 'Isi tanggal dan jamnya.',
        ], ['title' => 'Judul', 'description' => 'Petunjuk', 'due_at' => 'Batas waktu']);

        return ['due_at' => Quiz::parseDue($data['due_at'])] + $data;
    }

    private function validateQuestion(Request $request): array
    {
        $options = array_filter((array) $request->input('options'), fn ($option) => is_string($option) && $option !== '');

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'options' => ['required', 'array', 'max:' . count(Question::LETTERS), function ($attribute, $value, $fail) use ($options) {
                if (count($options) < 2) {
                    $fail('Isi minimal dua pilihan jawaban.');
                } elseif (count(array_unique(array_map('mb_strtolower', $options))) < count($options)) {
                    $fail('Ada pilihan jawaban yang sama.');
                }
            }],
            'options.*' => ['nullable', 'string', 'max:500'],
            'correct' => ['bail', 'required', Rule::in(array_map('strval', array_keys($options)))],
        ], [
            'body.required' => 'Pertanyaan wajib diisi.',
            'body.max' => 'Pertanyaan maksimal 2000 karakter.',
            'options.max' => 'Pilihan jawaban maksimal ' . count(Question::LETTERS) . '.',
            'options.*.max' => 'Tiap pilihan maksimal 500 karakter.',
            'correct.required' => 'Tandai jawaban yang benar.',
            'correct.in' => 'Jawaban yang ditandai benar masih kosong.',
        ]);

        // Pilihan kosong di tengah dibuang, jadi urutan jawaban benarnya disesuaikan
        return [
            'body' => $data['body'],
            'options' => array_values($options),
            'correct' => array_search((int) $data['correct'], array_keys($options), true),
        ];
    }
}

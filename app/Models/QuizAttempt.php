<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

// Pengerjaan kuis oleh seorang mahasiswa
class QuizAttempt extends Model
{
    // Kelonggaran untuk jaringan lambat saat jawaban terkirim tepat di akhir waktu
    public const GRACE_SECONDS = 30;

    protected $fillable = ['user_id', 'answers', 'ends_at', 'submitted_at', 'score'];

    protected $casts = ['answers' => 'array', 'ends_at' => 'datetime', 'submitted_at' => 'datetime', 'score' => 'float'];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function isExpired(): bool
    {
        return $this->ends_at->copy()->addSeconds(self::GRACE_SECONDS)->isPast();
    }

    public function saveAnswers(array $input): bool
    {
        return DB::transaction(function () use ($input) {
            $attempt = self::lockForUpdate()->find($this->id);

            if (! $attempt || $attempt->submitted_at || $attempt->isExpired()) {
                return false;
            }

            return $attempt->update(['answers' => $attempt->cleanAnswers($input)]);
        });
    }

    // Nilai dihitung dari jawaban yang tersimpan. Aman dipanggil dua kali.
    public function finish(): void
    {
        DB::transaction(function () {
            $attempt = self::lockForUpdate()->find($this->id);

            if (! $attempt || $attempt->submitted_at) {
                return;
            }

            $questions = $attempt->quiz->questions;
            $right = $questions->filter(fn (Question $question) => ($attempt->answers[$question->id] ?? null) === $question->correct)->count();

            $attempt->update([
                'submitted_at' => now()->min($attempt->ends_at),
                'score' => $questions->isEmpty() ? 0 : round($right / $questions->count() * 100, 2),
            ]);
        });
    }

    // Kuis yang ditinggal sampai waktunya habis dikumpulkan otomatis saat ada yang membuka hasilnya
    public static function finishExpired(): void
    {
        self::whereNull('submitted_at')
            ->where('ends_at', '<', now()->subSeconds(self::GRACE_SECONDS))
            ->get()->each->finish();
    }

    // Hanya soal dan pilihan yang memang ada di kuis ini
    private function cleanAnswers(array $input): array
    {
        $answers = [];

        foreach ($this->quiz->questions as $question) {
            $choice = $input[$question->id] ?? null;

            if (is_string($choice) && ctype_digit($choice) && isset($question->options[(int) $choice])) {
                $answers[$question->id] = (int) $choice;
            }
        }

        return $answers;
    }
}

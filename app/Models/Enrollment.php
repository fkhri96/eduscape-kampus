<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

// Keikutsertaan mahasiswa di mata kuliah beserta nilainya
class Enrollment extends Pivot
{
    protected $table = 'course_user';

    public $incrementing = true;

    // Kolomnya {kunci}_score di sini dan {kunci}_weight di courses
    public const COMPONENTS = ['assignment' => 'Tugas', 'midterm' => 'UTS', 'final' => 'UAS'];
    public const SCORES = ['assignment_score', 'midterm_score', 'final_score'];

    // Batas bawah nilai huruf, dari yang tertinggi
    public const LETTERS = ['A' => 85, 'B' => 70, 'C' => 55, 'D' => 40, 'E' => 0];

    protected $casts = ['assignment_score' => 'float', 'midterm_score' => 'float', 'final_score' => 'float'];

    // Nilai akhir, null kalau masih ada komponen berbobot yang belum dinilai
    public function total(Course $course): ?float
    {
        $total = 0;

        foreach (array_keys(self::COMPONENTS) as $key) {
            $weight = $course->{"{$key}_weight"};

            if ($weight && $this->{"{$key}_score"} === null) {
                return null;
            }

            $total += $weight * $this->{"{$key}_score"};
        }

        return round($total / 100, 2);
    }

    public static function letter(float $total): string
    {
        foreach (self::LETTERS as $letter => $minimum) {
            if ($total >= $minimum) {
                return $letter;
            }
        }

        return 'E';
    }

    // Contoh: 85, 85,5, atau 85,25
    public static function format(float $score): string
    {
        return str_replace('.', ',', (string) round($score, 2));
    }
}

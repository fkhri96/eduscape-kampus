<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseSchedule extends Model
{
    public const DAYS = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    protected $fillable = ['course_id', 'day', 'starts_at', 'ends_at', 'room', 'class_group'];

    protected $casts = ['day' => 'integer'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    protected function dayName(): Attribute
    {
        return Attribute::get(fn () => self::DAYS[$this->day]);
    }

    // Contoh: 08.30 - 10.10
    protected function hours(): Attribute
    {
        return Attribute::get(fn () => str_replace(':', '.', substr($this->starts_at, 0, 5) . ' - ' . substr($this->ends_at, 0, 5)));
    }

    // Ruang dan kelas, yang kosong tidak ikut
    protected function place(): Attribute
    {
        return Attribute::get(fn () => implode(', ', array_filter([
            $this->class_group ? "Kelas {$this->class_group}" : null,
            $this->room ? "Ruang {$this->room}" : null,
        ])));
    }
}

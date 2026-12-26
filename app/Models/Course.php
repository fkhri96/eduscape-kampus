<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    // Batas pilihan di form dan validasi
    public const MAX_CREDITS = 6;
    public const MAX_SEMESTER = 8;

    protected $fillable = ['study_program_id', 'lecturer_id', 'code', 'name', 'credits', 'semester'];

    // Materi dihapus satu per satu supaya filenya ikut terhapus, tidak hanya barisnya di database
    protected static function booted(): void
    {
        static::deleting(fn (Course $course) => $course->materials->each->delete());
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    // Dosen pengampu, boleh kosong
    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    // Mahasiswa peserta
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->using(Enrollment::class)->withPivot(Enrollment::SCORES)->withTimestamps();
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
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

    // Awalan kode mata kuliah wajib, yang pesertanya dari semua prodi
    public const GENERAL_PREFIX = 'MWK';

    protected $fillable = ['study_program_id', 'lecturer_id', 'code', 'name', 'credits', 'semester'];

    // Materi dan tugas dihapus satu per satu supaya filenya ikut terhapus, tidak hanya barisnya di database
    protected static function booted(): void
    {
        static::deleting(function (Course $course) {
            $course->materials->each->delete();
            $course->assignments->each->delete();
        });
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    protected function isGeneral(): Attribute
    {
        return Attribute::get(fn () => str_starts_with($this->code, self::GENERAL_PREFIX));
    }

    // Dipakai di halaman dosen dan mahasiswa
    protected function programLabel(): Attribute
    {
        return Attribute::get(fn () => $this->is_general ? 'Wajib semua prodi' : "{$this->studyProgram->degree} {$this->studyProgram->name}");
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

    // Jam kuliah, urut dari awal pekan
    public function schedules(): HasMany
    {
        return $this->hasMany(CourseSchedule::class)->orderBy('day')->orderBy('starts_at');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}

<?php

namespace App\Models;

use App\Support\ProfilePhoto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Peran yang bisa dipilih di form dan validasi
    public const ROLES = ['admin' => 'Admin', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'];

    protected $fillable = [
        'name',
        'email',
        'role',
        'nim',
        'nidn',
        'study_program_id',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    // Foto profil dan file tugas yang dikumpulkan ikut terhapus bersama akunnya
    protected static function booted(): void
    {
        static::deleting(fn (User $user) => $user->submissions->each->delete());
        static::deleted(fn (User $user) => ProfilePhoto::delete($user->photo_path));
    }

    // Prodi tempat kuliah (mahasiswa)
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    protected function programLabel(): Attribute
    {
        return Attribute::get(fn () => $this->studyProgram ? "{$this->studyProgram->degree} {$this->studyProgram->name}" : 'Belum ada prodi');
    }

    // Mahasiswa satu prodi berurutan, yang belum punya prodi di akhir
    public function scopeOrderByProgram(Builder $query): void
    {
        $query->with('studyProgram')
            ->orderByRaw('users.study_program_id is null')
            ->orderBy(StudyProgram::select('name')->whereColumn('study_programs.id', 'users.study_program_id'))
            ->orderBy('users.study_program_id')
            ->orderBy('users.name');
    }

    // Mata kuliah yang diampu (dosen)
    public function taughtCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'lecturer_id');
    }

    // Mata kuliah yang diikuti (mahasiswa)
    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class)
            ->using(Enrollment::class)->withPivot(Enrollment::SCORES)->withTimestamps();
    }

    // Tugas yang dikumpulkan (mahasiswa)
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}

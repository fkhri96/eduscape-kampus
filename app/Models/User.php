<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    // File tugas yang dikumpulkan ikut terhapus bersama akunnya
    protected static function booted(): void
    {
        static::deleting(fn (User $user) => $user->submissions->each->delete());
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

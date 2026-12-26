<?php

namespace App\Models;

use App\Models\Concerns\HasDeadline;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Kuis pilihan ganda. Soalnya hanya bisa diubah selama masih draf.
class Quiz extends Model
{
    use HasDeadline;

    public const MAX_DURATION = 300;

    protected $fillable = ['title', 'description', 'duration', 'due_at', 'is_published'];

    protected $casts = ['due_at' => 'datetime', 'is_published' => 'boolean'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}

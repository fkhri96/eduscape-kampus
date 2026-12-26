<?php

namespace App\Models;

use App\Models\Concerns\HasDeadline;
use App\Models\Concerns\HasFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Tugas dari dosen. Mahasiswa mengumpulkannya lewat Submission.
class Assignment extends Model
{
    use HasDeadline, HasFile;

    protected $fillable = ['title', 'description', 'due_at', 'file_path', 'file_name', 'file_size', 'link'];

    protected $casts = ['due_at' => 'datetime'];

    // Pengumpulan dihapus satu per satu supaya filenya ikut terhapus
    protected static function booted(): void
    {
        static::deleting(fn (Assignment $assignment) => $assignment->submissions->each->delete());
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}

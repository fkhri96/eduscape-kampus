<?php

namespace App\Models;

use App\Models\Concerns\HasFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Tugas yang dikumpulkan seorang mahasiswa
class Submission extends Model
{
    use HasFile;

    protected $fillable = ['note', 'file_path', 'file_name', 'file_size', 'link', 'submitted_at', 'score', 'feedback'];

    protected $casts = ['submitted_at' => 'datetime', 'score' => 'float'];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function isLate(Assignment $assignment): bool
    {
        return $this->submitted_at->gt($assignment->due_at);
    }
}

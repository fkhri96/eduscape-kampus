<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasFactory;

    // Pilihan jenjang di form dan validasi
    public const DEGREES = ['D3', 'D4', 'S1', 'S2', 'S3', 'Profesi'];

    protected $fillable = ['faculty_id', 'name', 'code', 'degree'];

    // Lewat model, bukan langsung oleh database, supaya file materi di dalamnya ikut terhapus
    protected static function booted(): void
    {
        static::deleting(fn (StudyProgram $studyProgram) => $studyProgram->courses->each->delete());
    }

    // Relasi Inverse One-to-Many: Program Studi milik satu Fakultas
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description'];

    // Lewat model, bukan langsung oleh database, supaya file materi di dalamnya ikut terhapus
    protected static function booted(): void
    {
        static::deleting(fn (Faculty $faculty) => $faculty->studyPrograms->each->delete());
    }

    // Relasi One-to-Many: Satu Fakultas memiliki banyak Program Studi
    public function studyPrograms(): HasMany
    {
        return $this->hasMany(StudyProgram::class);
    }

    // Semua mata kuliah di prodi milik fakultas ini
    public function courses(): HasManyThrough
    {
        return $this->hasManyThrough(Course::class, StudyProgram::class);
    }
}
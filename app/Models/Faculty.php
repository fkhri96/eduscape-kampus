<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description'];

    // Relasi One-to-Many: Satu Fakultas memiliki banyak Program Studi
    public function studyPrograms(): HasMany
    {
        return $this->hasMany(StudyProgram::class);
    }
}
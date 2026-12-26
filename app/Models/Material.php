<?php

namespace App\Models;

use App\Models\Concerns\HasFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    use HasFile;

    // Batas pilihan di form dan validasi
    public const MAX_MEETING = 16;
    public const MAX_MB = 20;

    // Ekstensi yang boleh diunggah => [jenis, ikon, Content-Type kalau bisa dibuka langsung di browser]
    public const FILE_TYPES = [
        'pdf' => ['PDF', 'bi-file-earmark-pdf', 'application/pdf'],
        'doc' => ['Word', 'bi-file-earmark-word', null],
        'docx' => ['Word', 'bi-file-earmark-word', null],
        'ppt' => ['PowerPoint', 'bi-file-earmark-slides', null],
        'pptx' => ['PowerPoint', 'bi-file-earmark-slides', null],
        'xls' => ['Excel', 'bi-file-earmark-excel', null],
        'xlsx' => ['Excel', 'bi-file-earmark-excel', null],
        'zip' => ['ZIP', 'bi-file-earmark-zip', null],
        'jpg' => ['Gambar', 'bi-file-earmark-image', 'image/jpeg'],
        'jpeg' => ['Gambar', 'bi-file-earmark-image', 'image/jpeg'],
        'png' => ['Gambar', 'bi-file-earmark-image', 'image/png'],
    ];

    protected $fillable = ['meeting', 'title', 'description', 'file_path', 'file_name', 'file_size', 'link'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}

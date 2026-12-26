<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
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

    protected static function booted(): void
    {
        static::deleted(fn (Material $material) => self::deleteFile($material->file_path));
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // File disimpan di storage/app/materi, di luar folder public, supaya hanya bisa dibuka lewat pemeriksaan akses
    public static function disk()
    {
        return Storage::disk('local');
    }

    public static function deleteFile(?string $path): void
    {
        if ($path) {
            self::disk()->delete($path);
        }
    }

    protected function icon(): Attribute
    {
        return Attribute::get(fn () => $this->fileType()[1] ?? 'bi-link-45deg');
    }

    // Content-Type untuk file yang dibuka di browser, null kalau filenya harus diunduh
    protected function viewableAs(): Attribute
    {
        return Attribute::get(fn () => $this->fileType()[2] ?? null);
    }

    // Contoh: "PDF, 2,4 MB" atau "Tautan ke youtube.com"
    protected function summary(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->file_path) {
                return 'Tautan ke ' . preg_replace('/^www\./', '', parse_url($this->link, PHP_URL_HOST) ?: 'situs lain');
            }

            $size = $this->file_size >= 1048576
                ? number_format($this->file_size / 1048576, 1, ',', '.') . ' MB'
                : max(1, round($this->file_size / 1024)) . ' KB';

            return ($this->fileType()[0] ?? 'File') . ', ' . $size;
        });
    }

    private function fileType(): ?array
    {
        return self::FILE_TYPES[strtolower(pathinfo((string) $this->file_name, PATHINFO_EXTENSION))] ?? null;
    }
}

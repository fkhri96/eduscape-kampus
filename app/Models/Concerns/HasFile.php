<?php

namespace App\Models\Concerns;

use App\Models\Material;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Lampiran di kolom file_path, file_name, file_size, dan link. Jenis dan ukuran yang boleh diatur di Material.
trait HasFile
{
    protected static function bootHasFile(): void
    {
        static::deleted(fn ($model) => self::deleteFile($model->file_path));
    }

    // Disimpan di storage/app, di luar folder public, supaya hanya bisa dibuka lewat pemeriksaan akses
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

    public static function attachmentRules(): array
    {
        return [
            'file' => ['bail', 'nullable', 'file', 'max:' . Material::MAX_MB * 1024, 'extensions:' . implode(',', array_keys(Material::FILE_TYPES))],
            // Hanya http dan https, supaya tautan tidak bisa berisi skrip
            'link' => ['nullable', 'max:2048', 'url:http,https'],
        ];
    }

    public static function attachmentMessages(): array
    {
        return [
            'file.uploaded' => 'File gagal diunggah. Ukurannya mungkin melebihi batas server.',
            'file.max' => 'Ukuran file maksimal ' . Material::MAX_MB . ' MB.',
            'file.extensions' => 'Jenis file ini belum didukung. Pakai PDF, Word, PowerPoint, Excel, ZIP, JPG, atau PNG.',
            'link.url' => 'Tautan harus lengkap, diawali http:// atau https://.',
        ];
    }

    // File lama masih dipakai kalau tidak diminta dihapus
    public function keepsFile(Request $request): bool
    {
        return $this->file_path && ! $request->boolean('remove_file');
    }

    // Simpan data sekaligus file dari form. File lama baru dihapus setelah penggantinya tersimpan.
    public function saveWithFile(Request $request, array $data, string $folder): void
    {
        $oldPath = $this->file_path;

        if ($request->hasFile('file')) {
            $data += $this->storeFile($request, $folder);
        } elseif ($request->boolean('remove_file')) {
            $data += ['file_path' => null, 'file_name' => null, 'file_size' => null];
        }

        $this->fill($data)->save();

        if ($this->file_path !== $oldPath) {
            self::deleteFile($oldPath);
        }
    }

    // Membuka PDF dan gambar di browser, jenis lainnya diunduh
    public function fileResponse()
    {
        abort_unless($this->file_path && self::disk()->exists($this->file_path), 404, 'File ini tidak ditemukan.');

        return self::disk()->response($this->file_path, $this->file_name, [
            'Content-Type' => $this->viewable_as ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ], $this->viewable_as ? 'inline' : 'attachment');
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
                return $this->link
                    ? 'Tautan ke ' . preg_replace('/^www\./', '', parse_url($this->link, PHP_URL_HOST) ?: 'situs lain')
                    : null;
            }

            $size = $this->file_size >= 1048576
                ? number_format($this->file_size / 1048576, 1, ',', '.') . ' MB'
                : max(1, round($this->file_size / 1024)) . ' KB';

            return ($this->fileType()[0] ?? 'File') . ', ' . $size;
        });
    }

    private function storeFile(Request $request, string $folder): array
    {
        $file = $request->file('file');
        $path = $file->store($folder, 'local');

        if (! $path) {
            throw ValidationException::withMessages(['file' => 'File gagal disimpan di server. Coba unggah lagi.']);
        }

        $name = $file->getClientOriginalName();

        return [
            'file_path' => $path,
            'file_name' => Str::limit(pathinfo($name, PATHINFO_FILENAME), 200, '') . '.' . strtolower(pathinfo($name, PATHINFO_EXTENSION)),
            'file_size' => $file->getSize(),
        ];
    }

    private function fileType(): ?array
    {
        return Material::FILE_TYPES[strtolower(pathinfo((string) $this->file_name, PATHINFO_EXTENSION))] ?? null;
    }
}

<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Foto profil disimpan di storage/app/foto, di luar folder public
class ProfilePhoto
{
    public const MAX_MB = 5;
    public const MAX_SIDE = 6000;
    private const SIZE = 400;

    // Dipotong persegi sesuai pilihan pengguna (bawaannya bagian tengah) lalu disimpan ulang sebagai JPEG, supaya kecil dan data lokasi dari kamera ikut hilang
    public static function store(UploadedFile $file, array $crop = []): string
    {
        $source = @imagecreatefromstring($file->get());

        if (! $source) {
            throw ValidationException::withMessages(['photo' => 'Foto ini tidak bisa dibaca. Coba foto lain.'])->errorBag('photo');
        }

        $source = self::upright($source, $file);
        [$width, $height] = [imagesx($source), imagesy($source)];

        // crop_size: bagian dari sisi terpendek. crop_x dan crop_y: letak sudut kiri atas, dibagi lebar dan tinggi foto.
        $side = max(1, (int) round(min($width, $height) * ($crop['crop_size'] ?? 1)));
        $x = isset($crop['crop_x']) ? (int) round($crop['crop_x'] * $width) : intdiv($width - $side, 2);
        $y = isset($crop['crop_y']) ? (int) round($crop['crop_y'] * $height) : intdiv($height - $side, 2);

        $photo = imagecreatetruecolor(self::SIZE, self::SIZE);
        imagefill($photo, 0, 0, imagecolorallocate($photo, 255, 255, 255));
        imagecopyresampled($photo, $source, 0, 0, min($x, $width - $side), min($y, $height - $side), self::SIZE, self::SIZE, $side, $side);

        ob_start();
        imagejpeg($photo, null, 85);
        $path = 'foto/' . Str::random(40) . '.jpg';

        if (! self::disk()->put($path, ob_get_clean())) {
            throw ValidationException::withMessages(['photo' => 'Foto gagal disimpan di server. Coba unggah lagi.'])->errorBag('photo');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            self::disk()->delete($path);
        }
    }

    public static function disk()
    {
        return Storage::disk('local');
    }

    // Kamera HP menyimpan foto miring dan mencatat arahnya di EXIF
    private static function upright(\GdImage $image, UploadedFile $file): \GdImage
    {
        if (! function_exists('exif_read_data') || $file->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        $angle = match ((int) (@exif_read_data($file->getRealPath())['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }
}

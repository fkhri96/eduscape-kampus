<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\User;

class HomeController extends Controller
{
    // Halaman beranda yang bisa dibuka siapa saja
    public function index()
    {
        $faculties = Faculty::with(['studyPrograms' => fn ($query) => $query->orderBy('degree')->orderBy('name')])
            ->orderBy('name')
            ->get();

        // Angka diambil dari database. Yang masih nol tidak ditampilkan.
        $statistik = array_filter([
            'Fakultas' => $faculties->count(),
            'Program studi' => $faculties->sum(fn ($faculty) => $faculty->studyPrograms->count()),
            'Dosen' => User::where('role', 'dosen')->where('is_active', true)->count(),
            'Mahasiswa' => User::where('role', 'mahasiswa')->where('is_active', true)->count(),
        ]);

        return view('beranda.index', [
            'faculties' => $faculties,
            'statistik' => $statistik,
            'fotoHero' => $this->foto('beranda/hero')[0] ?? null,
            'fotoSambutan' => $this->foto('beranda/sambutan')[0] ?? null,
            'fotoLengkung' => $this->foto('beranda/lengkung')[0] ?? null,
            'galeri' => array_slice($this->foto('galeri/*'), 0, 5),
        ]);
    }

    // Mencari foto di public/images, misalnya beranda/hero.jpg
    private function foto(string $pola): array
    {
        $berkas = glob(public_path("images/{$pola}.{jpg,jpeg,png,webp}"), GLOB_BRACE) ?: [];

        return array_map(
            fn ($path) => 'images/' . basename(dirname($path)) . '/' . basename($path),
            $berkas
        );
    }
}

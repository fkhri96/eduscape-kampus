<?php

namespace App\Support;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Collection;

// Data akademik yang belum lengkap, dipakai dashboard admin dan halaman laporan
class AcademicFollowUps
{
    // Tiap item: [jumlah, keterangan, halaman untuk membereskannya]. Yang nol tidak ikut.
    public static function all(): Collection
    {
        $active = fn (string $role) => User::where('role', $role)->where('is_active', true);

        return collect([
            [Course::whereNull('lecturer_id')->count(), 'mata kuliah belum punya dosen', route('admin.courses.index', ['perlu' => 'dosen'])],
            [Course::doesntHave('students')->count(), 'mata kuliah belum punya peserta', route('admin.courses.index', ['perlu' => 'peserta'])],
            [$active('dosen')->doesntHave('taughtCourses')->count(), 'dosen belum mengampu mata kuliah', route('admin.reports.index', ['jenis' => 'dosen'])],
            [$active('mahasiswa')->doesntHave('enrolledCourses')->count(), 'mahasiswa belum terdaftar di mata kuliah', route('admin.reports.index', ['jenis' => 'mahasiswa'])],
        ])->filter(fn ($item) => $item[0] > 0);
    }
}

@php
    $peserta = $course->students_count ?? $course->students()->count();
    $akibat = "{$course->name} akan dihapus permanen.";
    if ($peserta) {
        $akibat .= " Daftar {$peserta} pesertanya beserta nilainya ikut terhapus, akun mahasiswanya tetap ada.";
    }
    if ($materi = $course->materials_count ?? $course->materials()->count()) {
        $akibat .= " {$materi} materi beserta filenya juga ikut terhapus.";
    }
@endphp
<x-hapus :action="route('admin.courses.destroy', $course)" jenis="mata kuliah" :nama="$course->name" :akibat="$akibat" :penuh="$penuh ?? false" />

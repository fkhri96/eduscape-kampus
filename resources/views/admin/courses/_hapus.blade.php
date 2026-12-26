@php
    $peserta = $course->students_count ?? $course->students()->count();
    $akibat = "{$course->name} akan dihapus permanen.";
    if ($peserta) {
        $akibat .= " Daftar {$peserta} pesertanya ikut terhapus, akun mahasiswanya tetap ada.";
    }
@endphp
<x-hapus :action="route('admin.courses.destroy', $course)" jenis="mata kuliah" :nama="$course->name" :akibat="$akibat" :penuh="$penuh ?? false" />

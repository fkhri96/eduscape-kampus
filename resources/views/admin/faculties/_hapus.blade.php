@php
    if (!isset($faculty->courses_count)) {
        $faculty->loadCount(['studyPrograms', 'courses']);
    }
    $akibat = "{$faculty->name} akan dihapus permanen.";
    if ($faculty->study_programs_count) {
        $akibat .= " {$faculty->study_programs_count} prodi" . ($faculty->courses_count ? " dan {$faculty->courses_count} mata kuliah" : '') . ' di dalamnya ikut terhapus.';
    }
@endphp
<x-hapus :action="route('admin.faculties.destroy', $faculty)" jenis="fakultas" :nama="$faculty->name" :akibat="$akibat" :penuh="$penuh ?? false" />

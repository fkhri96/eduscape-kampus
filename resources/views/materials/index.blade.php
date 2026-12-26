@extends('layouts.dasbor')

@section('title', 'Materi ' . $course->name . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala :judul="$course->name" :keterangan="'Kode ' . $course->code"
              :kembali="route('dosen.materials.index')" labelKembali="Materi Pembelajaran">
        @if ($meetings->isNotEmpty())
            <a href="{{ route('dosen.courses.materials.create', $course) }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Materi</a>
        @endif
    </x-kepala>

    @include('courses._tab')

    @if ($meetings->isEmpty())
        <x-kosong judul="Belum ada materi" ikon="bi-folder2-open">
            <p>Unggah file atau bagikan tautan. Mahasiswa peserta mata kuliah ini langsung bisa membukanya.</p>
            <a href="{{ route('dosen.courses.materials.create', $course) }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Materi</a>
        </x-kosong>
    @else
        @include('materials._daftar', ['kelola' => true])
    @endif
</main>
@endsection

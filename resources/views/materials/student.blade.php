@extends('layouts.dasbor')

@section('title', $course->name . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala :judul="$course->name" :keterangan="'Kode ' . $course->code"
              :kembali="route('mahasiswa.courses.index')" labelKembali="Mata Kuliah Saya" />

    @include('courses._info', ['tampilDosen' => true])

    @if ($meetings->isEmpty())
        <x-kosong judul="Belum ada materi" ikon="bi-folder2-open">
            <p>Materi dari dosen pengampu akan tampil di sini, dikelompokkan per pertemuan.</p>
        </x-kosong>
    @else
        @include('materials._daftar')
    @endif
</main>
@endsection

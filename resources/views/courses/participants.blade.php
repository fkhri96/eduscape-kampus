@extends('layouts.dasbor')

@section('title', $course->name . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala :judul="$course->name" :keterangan="'Kode ' . $course->code"
              :kembali="route('dosen.courses.index')" labelKembali="Mata Kuliah Saya" />

    @include('courses._info')
    @include('courses._tab')

    <section class="panel" aria-labelledby="judul-peserta">
        <div class="panel-kepala"><h2 id="judul-peserta">Peserta</h2></div>
        @if ($course->students->isEmpty())
            <p class="panel-isi text-body-secondary mb-0">Belum ada peserta. Admin yang menambahkan mahasiswa ke mata kuliah ini.</p>
        @else
            <ul class="panel-daftar">
                @foreach ($course->students as $student)
                    @include('courses._judul-prodi', ['daftar' => $course->students])
                    <li>
                        <x-avatar :pengguna="$student" />
                        <div class="teks">{{ $student->name }}<small>{{ $student->nim ?? $student->email }}</small></div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</main>
@endsection

@extends('layouts.dasbor')

@section('title', 'Mata Kuliah Saya | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Mata Kuliah Saya" keterangan="Mata kuliah yang kamu ampu. Buka salah satu untuk melihat peserta dan materinya." />

    @if ($courses->isEmpty())
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-journal-text">
            <p>Admin belum menetapkan kamu sebagai pengampu. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </x-kosong>
    @else
        <ul class="kisi-kartu">
            @foreach ($courses as $course)
                <li class="kartu">
                    <div class="kartu-atas">
                        <i class="ubin bi bi-journal-text" aria-hidden="true"></i>
                        <div>
                            <h2><a href="{{ route('dosen.courses.show', $course) }}" class="stretched-link">{{ $course->name }}</a></h2>
                            <p>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</p>
                            <p>{{ $course->credits }} SKS, semester {{ $course->semester }}</p>
                        </div>
                    </div>
                    <div class="kartu-kaki">
                        <span>{{ $course->students_count ? $course->students_count.' peserta' : 'Belum ada peserta' }}</span>
                        <span>{{ $course->materials_count ? $course->materials_count.' materi' : 'Belum ada materi' }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

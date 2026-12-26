@extends('layouts.dasbor')

@section('title', 'Mata Kuliah Saya | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Mata Kuliah Saya" :keterangan="$courses->isEmpty() ? 'Mata kuliah yang kamu ikuti tampil di sini.' : $courses->count() . ' mata kuliah, total ' . $courses->sum('credits') . ' SKS.'" />

    @if ($courses->isEmpty())
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-journal-text">
            <p>Kamu belum didaftarkan ke mata kuliah mana pun. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </x-kosong>
    @else
        <ul class="kisi-kartu">
            @foreach ($courses as $course)
                <li class="kartu">
                    <div class="kartu-atas">
                        <i class="ubin bi bi-journal-text" aria-hidden="true"></i>
                        <div>
                            <h2><a href="{{ route('mahasiswa.courses.show', $course) }}" class="stretched-link">{{ $course->name }}</a></h2>
                            <p>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</p>
                            <p>{{ $course->credits }} SKS, semester {{ $course->semester }}</p>
                        </div>
                    </div>
                    <div class="kartu-kaki">
                        <span>{{ $course->lecturer ? 'Dosen: '.$course->lecturer->name : 'Dosen belum ditentukan' }}</span>
                        <span>{{ $course->materials_count ? $course->materials_count.' materi' : 'Belum ada materi' }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

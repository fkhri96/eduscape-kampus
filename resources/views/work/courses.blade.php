@extends('layouts.dasbor')

@section('title', 'Tugas dan Kuis' . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Tugas dan Kuis" keterangan="Pilih mata kuliah untuk membuat tugas atau kuis dan melihat hasilnya." />

    @if ($courses->isEmpty())
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-pencil-square">
            <p>Tugas dan kuis dibuat per mata kuliah, dan admin belum menetapkan kamu sebagai pengampu. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </x-kosong>
    @else
        <ul class="kisi-kartu">
            @foreach ($courses as $course)
                <li class="kartu">
                    <div class="kartu-atas">
                        <i class="ubin bi bi-pencil-square" aria-hidden="true"></i>
                        <div>
                            <h2><a href="{{ route('dosen.courses.work.index', $course) }}" class="stretched-link">{{ $course->name }}</a></h2>
                            <p>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</p>
                        </div>
                    </div>
                    <div class="kartu-kaki">{{ $course->assignments_count }} tugas, {{ $course->quizzes_count }} kuis</div>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

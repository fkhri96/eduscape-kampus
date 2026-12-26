@extends('layouts.dasbor')

@section('title', 'Tugas dan Kuis ' . $course->name . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala :judul="$course->name" :keterangan="'Kode ' . $course->code"
              :kembali="route('dosen.work.index')" labelKembali="Tugas dan Kuis">
        <a href="{{ route('dosen.courses.quizzes.create', $course) }}" class="btn btn-polos btn-baris"><i class="bi bi-plus-lg" aria-hidden="true"></i>Buat Kuis</a>
        <a href="{{ route('dosen.courses.assignments.create', $course) }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Buat Tugas</a>
    </x-kepala>

    @include('courses._tab')

    <section class="panel materi" aria-labelledby="judul-tugas">
        <div class="panel-kepala"><h2 id="judul-tugas">Tugas</h2></div>
        @if ($assignments->isEmpty())
            <p class="panel-isi text-body-secondary mb-0">Belum ada tugas. Mahasiswa bisa mengumpulkan file, tautan, atau tulisan.</p>
        @else
            <ul class="panel-daftar">
                @foreach ($assignments as $assignment)
                    <li>
                        <i class="ubin bi bi-file-earmark-text" aria-hidden="true"></i>
                        <div class="teks">
                            <h3>{{ $assignment->title }}</h3>
                            <small>Batas {{ $assignment->due_text }}</small>
                            <small>{{ $assignment->submissions_count }} dari {{ $course->students_count }} mahasiswa mengumpulkan{{ $assignment->ungraded_count ? ", {$assignment->ungraded_count} belum dinilai" : '' }}</small>
                        </div>
                        <div class="aksi">
                            <a href="{{ route('dosen.courses.assignments.show', [$course, $assignment]) }}" class="tombol-aksi" aria-label="Periksa {{ $assignment->title }}"><i class="bi bi-check2-square" aria-hidden="true"></i>Periksa</a>
                            <a href="{{ route('dosen.courses.assignments.edit', [$course, $assignment]) }}" class="tombol-aksi" aria-label="Edit {{ $assignment->title }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                            @include('assignments._hapus')
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="panel materi" aria-labelledby="judul-kuis">
        <div class="panel-kepala"><h2 id="judul-kuis">Kuis</h2></div>
        @if ($quizzes->isEmpty())
            <p class="panel-isi text-body-secondary mb-0">Belum ada kuis. Soalnya pilihan ganda dan nilainya dihitung otomatis.</p>
        @else
            <ul class="panel-daftar">
                @foreach ($quizzes as $quiz)
                    <li>
                        <i class="ubin bi bi-ui-radios" aria-hidden="true"></i>
                        <div class="teks">
                            <h3>{{ $quiz->title }} @unless ($quiz->is_published) <span class="lencana lencana-emas">Draf</span> @endunless</h3>
                            <small>{{ $quiz->questions_count }} soal, {{ $quiz->duration }} menit, batas {{ $quiz->due_text }}</small>
                            <small>{{ $quiz->is_published ? "{$quiz->attempts_count} dari {$course->students_count} mahasiswa mengerjakan" : 'Belum terlihat oleh mahasiswa' }}</small>
                        </div>
                        <div class="aksi">
                            <a href="{{ route('dosen.courses.quizzes.show', [$course, $quiz]) }}" class="tombol-aksi" aria-label="{{ $quiz->is_published ? 'Hasil' : 'Atur soal' }} {{ $quiz->title }}"><i class="bi {{ $quiz->is_published ? 'bi-check2-square' : 'bi-list-ol' }}" aria-hidden="true"></i>{{ $quiz->is_published ? 'Hasil' : 'Atur soal' }}</a>
                            <a href="{{ route('dosen.courses.quizzes.edit', [$course, $quiz]) }}" class="tombol-aksi" aria-label="Edit {{ $quiz->title }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                            @include('quizzes._hapus')
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</main>
@endsection

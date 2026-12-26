@extends('layouts.dasbor')

@section('title', 'Buat Kuis' . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Buat Kuis" :keterangan="$course->name"
              :kembali="route('dosen.courses.work.index', $course)" labelKembali="Tugas dan Kuis" />

    <form action="{{ route('dosen.courses.quizzes.store', $course) }}" method="POST" class="panel formulir" data-memuat="Menyimpan kuis">
        @include('quizzes._form')
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.work.index', $course) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Lanjut ke Soal</button>
        </div>
    </form>
</main>
@endsection

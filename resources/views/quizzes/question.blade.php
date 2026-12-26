@extends('layouts.dasbor')

@section('title', 'Edit Soal' . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Soal" :keterangan="$quiz->title"
              :kembali="route('dosen.courses.quizzes.show', [$course, $quiz])" labelKembali="Kembali ke kuis" />

    <form action="{{ route('dosen.courses.quizzes.questions.update', [$course, $quiz, $question]) }}" method="POST" class="panel formulir">
        @method('PUT')
        <x-bagian judul="Soal" ikon="bi-ui-radios">@include('quizzes._soal-form')</x-bagian>
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.quizzes.show', [$course, $quiz]) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</main>
@endsection

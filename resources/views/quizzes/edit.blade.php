@extends('layouts.dasbor')

@section('title', 'Edit Kuis' . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Kuis" :keterangan="$course->name"
              :kembali="route('dosen.courses.quizzes.show', [$course, $quiz])" labelKembali="Kembali ke kuis" />

    <form action="{{ route('dosen.courses.quizzes.update', [$course, $quiz]) }}" method="POST" class="panel formulir" data-memuat="Menyimpan kuis">
        @method('PUT')
        @include('quizzes._form')
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.quizzes.show', [$course, $quiz]) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @include('quizzes._hapus', ['penuh' => true])
</main>
@endsection

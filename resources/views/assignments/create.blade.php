@extends('layouts.dasbor')

@section('title', 'Buat Tugas' . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Buat Tugas" :keterangan="$course->name"
              :kembali="route('dosen.courses.work.index', $course)" labelKembali="Tugas dan Kuis" />

    <form action="{{ route('dosen.courses.assignments.store', $course) }}" method="POST" enctype="multipart/form-data" class="panel formulir" data-memuat="Menyimpan tugas">
        @include('assignments._form')
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.work.index', $course) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Tugas</button>
        </div>
    </form>
</main>
@endsection

@extends('layouts.dasbor')

@section('title', 'Edit Tugas' . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Tugas" :keterangan="$course->name"
              :kembali="route('dosen.courses.assignments.show', [$course, $assignment])" labelKembali="Kembali ke tugas" />

    <form action="{{ route('dosen.courses.assignments.update', [$course, $assignment]) }}" method="POST" enctype="multipart/form-data" class="panel formulir" data-memuat="Menyimpan tugas">
        @method('PUT')
        @include('assignments._form')
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.assignments.show', [$course, $assignment]) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @include('assignments._hapus', ['penuh' => true])
</main>
@endsection

@extends('layouts.dasbor')

@section('title', 'Edit Mata Kuliah | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Mata Kuliah" :keterangan="$course->name"
              :kembali="route('admin.courses.show', $course)" labelKembali="Detail mata kuliah" />

    <form action="{{ route('admin.courses.update', $course) }}" method="POST" class="panel formulir">
        @method('PUT')
        @include('admin.courses._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @include('admin.courses._hapus', ['penuh' => true])
</main>
@endsection

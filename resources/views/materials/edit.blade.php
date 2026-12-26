@extends('layouts.dasbor')

@section('title', 'Edit Materi | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Materi" :keterangan="$course->name"
              :kembali="route('dosen.courses.materials.index', $course)" labelKembali="Daftar materi" />

    <form action="{{ route('dosen.courses.materials.update', [$course, $material]) }}" method="POST" enctype="multipart/form-data"
          class="panel formulir" data-memuat="Menyimpan materi">
        @method('PUT')
        @include('materials._form')
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.materials.index', $course) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @include('materials._hapus', ['penuh' => true])
</main>
@endsection

@extends('layouts.dasbor')

@section('title', 'Tambah Materi | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Tambah Materi" :keterangan="$course->name"
              :kembali="route('dosen.courses.materials.index', $course)" labelKembali="Daftar materi" />

    <form action="{{ route('dosen.courses.materials.store', $course) }}" method="POST" enctype="multipart/form-data"
          class="panel formulir" data-memuat="Menyimpan materi">
        @include('materials._form')
        <div class="formulir-kaki">
            <a href="{{ route('dosen.courses.materials.index', $course) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Materi</button>
        </div>
    </form>
</main>
@endsection

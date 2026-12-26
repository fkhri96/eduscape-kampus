@extends('layouts.dasbor')

@section('title', 'Tambah Prodi | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Tambah Program Studi" keterangan="Prodi baru langsung bisa dipilih saat membuat mata kuliah."
              :kembali="$studyProgram->faculty_id ? route('admin.faculties.show', $studyProgram->faculty_id) : route('admin.faculties.index')" labelKembali="Kembali ke fakultas" />

    <form action="{{ route('admin.study-programs.store') }}" method="POST" class="panel formulir">
        @include('admin.study-programs._form')
        <div class="formulir-kaki">
            <a href="{{ $studyProgram->faculty_id ? route('admin.faculties.show', $studyProgram->faculty_id) : route('admin.faculties.index') }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Prodi</button>
        </div>
    </form>
</main>
@endsection

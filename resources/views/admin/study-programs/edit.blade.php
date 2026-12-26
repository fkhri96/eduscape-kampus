@extends('layouts.dasbor')

@section('title', 'Edit Prodi | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Program Studi" :keterangan="$studyProgram->degree . ' ' . $studyProgram->name"
              :kembali="route('admin.faculties.show', $studyProgram->faculty_id)" labelKembali="Kembali ke fakultas" />

    <form action="{{ route('admin.study-programs.update', $studyProgram) }}" method="POST" class="panel formulir">
        @method('PUT')
        @include('admin.study-programs._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.faculties.show', $studyProgram->faculty_id) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @include('admin.study-programs._hapus', ['penuh' => true, 'prodi' => $studyProgram])
</main>
@endsection

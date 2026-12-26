@extends('layouts.dasbor')

@section('title', 'Tambah Mata Kuliah | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Tambah Mata Kuliah" keterangan="Setelah disimpan, kamu langsung bisa menambahkan pesertanya."
              :kembali="route('admin.courses.index')" labelKembali="Mata Kuliah" />

    <form action="{{ route('admin.courses.store') }}" method="POST" class="panel formulir">
        @include('admin.courses._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Mata Kuliah</button>
        </div>
    </form>
</main>
@endsection

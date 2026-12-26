@extends('layouts.dasbor')

@section('title', 'Tambah Fakultas | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Tambah Fakultas" keterangan="Setelah disimpan, kamu langsung bisa mengisi program studinya."
              :kembali="route('admin.faculties.index')" labelKembali="Fakultas & Prodi" />

    <form action="{{ route('admin.faculties.store') }}" method="POST" class="panel formulir">
        @include('admin.faculties._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.faculties.index') }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Fakultas</button>
        </div>
    </form>
</main>
@endsection

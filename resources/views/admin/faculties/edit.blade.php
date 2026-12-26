@extends('layouts.dasbor')

@section('title', 'Edit Fakultas | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Fakultas" :keterangan="$faculty->name"
              :kembali="route('admin.faculties.show', $faculty)" labelKembali="Detail fakultas" />

    <form action="{{ route('admin.faculties.update', $faculty) }}" method="POST" class="panel formulir">
        @method('PUT')
        @include('admin.faculties._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.faculties.show', $faculty) }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @include('admin.faculties._hapus', ['penuh' => true])
</main>
@endsection

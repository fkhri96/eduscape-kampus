@extends('layouts.dasbor')

@section('title', 'Tambah Pengguna | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Tambah Pengguna" keterangan="Akun langsung aktif setelah disimpan."
              :kembali="route('admin.users.index')" labelKembali="Manajemen Pengguna" />

    <form action="{{ route('admin.users.store') }}" method="POST" class="panel formulir">
        @include('admin.users._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.users.index') }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
        </div>
    </form>
</main>
@endsection

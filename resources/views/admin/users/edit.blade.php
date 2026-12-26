@extends('layouts.dasbor')

@section('title', 'Edit Pengguna | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Edit Pengguna" :keterangan="$user->name"
              :kembali="route('admin.users.index')" labelKembali="Manajemen Pengguna" />

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="panel formulir">
        @method('PUT')
        @include('admin.users._form')
        <div class="formulir-kaki">
            <a href="{{ route('admin.users.index') }}" class="btn btn-polos btn-baris">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    @unless ($user->is(auth()->user()))
        @include('admin.users._hapus', ['penuh' => true])
    @endunless
</main>
@endsection

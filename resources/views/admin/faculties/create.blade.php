@extends('layouts.app')

@section('title', 'Tambah Fakultas | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5" style="max-width: 720px;">
    <h1 class="h3 fw-bold mb-3">Tambah Fakultas</h1>
    <div class="garis-kop mb-4"></div>

    <form action="{{ route('admin.faculties.store') }}" method="POST" class="bg-white border rounded-3 p-4">
        @include('admin.faculties._form')

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary fw-semibold">Simpan Fakultas</button>
            <a href="{{ route('admin.faculties.index') }}" class="btn btn-light border btn-baris">Batal</a>
        </div>
    </form>
</main>
@endsection

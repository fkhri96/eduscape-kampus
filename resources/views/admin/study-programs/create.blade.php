@extends('layouts.app')

@section('title', 'Tambah Prodi | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5" style="max-width: 720px;">
    <h1 class="h3 fw-bold mb-3">Tambah Program Studi</h1>
    <div class="garis-kop mb-4"></div>

    <form action="{{ route('admin.study-programs.store') }}" method="POST" class="bg-white border rounded-3 p-4">
        @include('admin.study-programs._form')

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary fw-semibold">Simpan Prodi</button>
            <a href="{{ $studyProgram->faculty_id ? route('admin.faculties.show', $studyProgram->faculty_id) : route('admin.faculties.index') }}"
               class="btn btn-light border btn-baris">Batal</a>
        </div>
    </form>
</main>
@endsection

@extends('layouts.app')

@section('title', 'Edit Mata Kuliah | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5" style="max-width: 720px;">
    <h1 class="h3 fw-bold mb-3">Edit Mata Kuliah</h1>
    <div class="garis-kop mb-4"></div>

    <form action="{{ route('admin.courses.update', $course) }}" method="POST" class="bg-white border rounded-3 p-4">
        @method('PUT')
        @include('admin.courses._form')

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
            <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-light border btn-baris">Batal</a>
        </div>
    </form>
</main>
@endsection

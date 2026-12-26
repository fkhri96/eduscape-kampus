@extends('layouts.app')

@section('title', $course->name . ' | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('dosen.courses.index') }}" class="btn btn-light border btn-baris mb-4">Kembali ke Mata Kuliah Saya</a>

    <h1 class="h3 fw-bold mb-1 text-break">{{ $course->name }}</h1>
    <p class="text-body-secondary mb-3">Kode mata kuliah: <strong>{{ $course->code }}</strong></p>
    <div class="garis-kop mb-4"></div>

    @include('courses._info')

    <h2 class="h5 fw-bold mb-3">Peserta</h2>
    @if ($course->students->isEmpty())
        <div class="bg-white border rounded-3 p-4">
            <p class="text-body-secondary mb-0">Belum ada peserta. Admin yang menambahkan mahasiswa ke mata kuliah ini.</p>
        </div>
    @else
        <ul class="daftar-orang bg-white border rounded-3">
            @foreach ($course->students as $student)
                <li>
                    <div class="text-break">
                        <span class="fw-semibold">{{ $student->name }}</span>
                        <div class="small text-body-secondary">{{ $student->nim ?? $student->email }}</div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

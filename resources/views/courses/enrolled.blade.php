@extends('layouts.app')

@section('title', 'Mata Kuliah Saya | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('dashboard') }}" class="btn btn-light border btn-baris mb-4">Kembali ke Dashboard</a>

    <h1 class="h3 fw-bold mb-1">Mata Kuliah Saya</h1>
    <p class="text-body-secondary mb-3">
        {{ $courses->isEmpty() ? 'Mata kuliah yang kamu ikuti tampil di sini.' : $courses->count().' mata kuliah, total '.$courses->sum('credits').' SKS.' }}
    </p>
    <div class="garis-kop mb-4"></div>

    @if ($courses->isEmpty())
        <div class="bg-white border rounded-3 p-4 p-md-5">
            <h2 class="h5 fw-bold">Belum ada mata kuliah</h2>
            <p class="text-body-secondary mb-0">Kamu belum didaftarkan ke mata kuliah mana pun. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </div>
    @else
        <ul class="daftar-matkul">
            @foreach ($courses as $course)
                <li>
                    <h2>{{ $course->name }}</h2>
                    <p>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</p>
                    <p>{{ $course->credits }} SKS, semester {{ $course->semester }}</p>
                    <p class="kaki">{{ $course->lecturer ? 'Dosen: '.$course->lecturer->name : 'Dosen belum ditentukan' }}</p>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

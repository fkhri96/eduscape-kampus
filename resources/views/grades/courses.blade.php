@extends('layouts.dasbor')

@section('title', 'Penilaian Mahasiswa | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Penilaian Mahasiswa" keterangan="Pilih mata kuliah untuk mengisi nilai pesertanya." />

    @if ($courses->isEmpty())
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-clipboard-check">
            <p>Nilai diisi per mata kuliah, dan admin belum menetapkan kamu sebagai pengampu. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </x-kosong>
    @else
        <ul class="kisi-kartu">
            @foreach ($courses as $course)
                @php
                    $peserta = $course->students->count();
                    $selesai = $course->students->filter(fn ($student) => $student->pivot->total($course) !== null)->count();
                @endphp
                <li class="kartu">
                    <div class="kartu-atas">
                        <i class="ubin bi bi-clipboard-check" aria-hidden="true"></i>
                        <div>
                            <h2><a href="{{ route('dosen.courses.grades.edit', $course) }}" class="stretched-link">{{ $course->name }}</a></h2>
                            <p>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</p>
                        </div>
                    </div>
                    <div class="kartu-kaki">{{ $peserta ? "{$selesai} dari {$peserta} mahasiswa sudah lengkap" : 'Belum ada peserta' }}</div>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

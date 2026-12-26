@extends('layouts.dasbor')

@section('title', 'Materi Pembelajaran | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Materi Pembelajaran" keterangan="Pilih mata kuliah untuk melihat dan mengatur materinya." />

    @if ($courses->isEmpty())
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-folder2-open">
            <p>Materi diunggah per mata kuliah, dan admin belum menetapkan kamu sebagai pengampu. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </x-kosong>
    @else
        <ul class="kisi-kartu">
            @foreach ($courses as $course)
                <li class="kartu">
                    <div class="kartu-atas">
                        <i class="ubin bi bi-folder2-open" aria-hidden="true"></i>
                        <div>
                            <h2><a href="{{ route('dosen.courses.materials.index', $course) }}" class="stretched-link">{{ $course->name }}</a></h2>
                            <p>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</p>
                            @if ($course->materials_max_created_at)
                                <p>Terakhir ditambah {{ \Illuminate\Support\Carbon::parse($course->materials_max_created_at)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="kartu-kaki">
                        <span>{{ $course->materials_count ? $course->materials_count.' materi' : 'Belum ada materi' }}</span>
                        <div class="aksi">
                            <a href="{{ route('dosen.courses.materials.create', $course) }}" class="tombol-aksi"
                               aria-label="Tambah materi {{ $course->name }}"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah</a>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</main>
@endsection

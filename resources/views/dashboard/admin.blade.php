@extends('layouts.dasbor')

@section('title', 'Dashboard Admin | EduSpace Campus')

@section('isi')
<main class="container py-4 py-lg-5">
    @include('dashboard._kepala')

    <ul class="ringkas mb-4" aria-label="Ringkasan data">
        @foreach ($summary as [$nama, $jumlah, $rincian, $rute])
            <li>
                <a href="{{ route($rute) }}">
                    <strong>{{ $jumlah }}</strong>
                    <span>{{ $nama }}<small>{{ $rincian }}</small></span>
                </a>
            </li>
        @endforeach
    </ul>

    <div class="row g-4">
        <section class="col-lg-7" aria-labelledby="judul-tindak">
            <div class="panel">
                <h2 id="judul-tindak">Perlu dilengkapi</h2>
                @if ($followUps->isEmpty())
                    <p class="panel-kosong">Semua mata kuliah sudah punya dosen dan peserta, dan semua akun aktif sudah punya mata kuliah.</p>
                @else
                    <ul class="panel-daftar">
                        @foreach ($followUps as [$jumlah, $teks, $tautan])
                            <li><a href="{{ $tautan }}"><strong>{{ $jumlah }}</strong><span>{{ $teks }}</span></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section class="col-lg-5" aria-labelledby="judul-matkul">
            <div class="panel">
                <h2 id="judul-matkul">Mata kuliah terbaru</h2>
                @if ($latestCourses->isEmpty())
                    <div class="panel-kosong">
                        <p>Belum ada mata kuliah. Buat yang pertama, lalu pilih dosen dan pesertanya.</p>
                        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-baris fw-semibold">Tambah Mata Kuliah</a>
                    </div>
                @else
                    <ul class="panel-daftar">
                        @foreach ($latestCourses as $course)
                            <li>
                                <a href="{{ route('admin.courses.show', $course) }}">
                                    <span class="fw-semibold">{{ $course->name }}
                                        <small>{{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}, {{ $course->lecturer?->name ?? 'belum ada dosen' }}</small></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>
</main>
@endsection

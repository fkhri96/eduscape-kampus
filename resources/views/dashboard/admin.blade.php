@extends('layouts.dasbor')

@section('title', 'Dashboard Admin | EduSpace Campus')

@section('isi')
<main class="halaman">
    @include('dashboard._kepala')

    <ul class="kartu-angka" aria-label="Ringkasan data">
        @foreach ($summary as [$nama, $jumlah, $rincian, $rute, $ikon])
            <li>
                <a href="{{ route($rute) }}">
                    <span>{{ $nama }}<strong>{{ $jumlah }}</strong><small>{{ $rincian }}</small></span>
                    <i class="ubin bi {{ $ikon }}" aria-hidden="true"></i>
                </a>
            </li>
        @endforeach
    </ul>

    <div class="kisi">
        <section class="panel panel-kerja gelap" aria-labelledby="judul-tindak">
            <div class="panel-kepala"><h2 id="judul-tindak">Perlu dilengkapi</h2></div>
            @if ($followUps->isEmpty())
                <p>{{ $courses ? 'Semua mata kuliah sudah punya dosen dan peserta, dan semua akun aktif sudah punya mata kuliah.' : 'Belum ada yang perlu dilengkapi. Daftarnya muncul setelah ada mata kuliah.' }}</p>
            @else
                <ul class="panel-daftar">
                    @foreach ($followUps as [$jumlah, $teks, $tautan])
                        <li><a href="{{ $tautan }}"><strong>{{ $jumlah }}</strong><span>{{ $teks }}</span><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="panel" aria-labelledby="judul-siap">
            <div class="panel-kepala"><h2 id="judul-siap">Berapa mata kuliah yang siap berjalan?</h2></div>
            <div class="panel-isi">
                @if ($courses)
                    <div class="kesiapan">
                        <div class="busur">
                            {{-- Panjang busur dianggap 100, jadi tiap bagian langsung memakai persennya --}}
                            <svg viewBox="0 0 200 176" aria-hidden="true">
                                @php $mulai = 0; @endphp
                                @foreach ($readiness as [$nama, $jumlah, $warna])
                                    @php $panjang = $jumlah / $courses * 100; @endphp
                                    @if ($jumlah)
                                        <path d="M 43.4 156.6 A 80 80 0 1 1 156.6 156.6" pathLength="100" style="stroke: {{ $warna }}"
                                              stroke-dasharray="{{ round($panjang - ($jumlah < $courses ? 1 : 0), 2) }} 200" stroke-dashoffset="{{ round(-$mulai, 2) }}" />
                                    @endif
                                    @php $mulai += $panjang; @endphp
                                @endforeach
                            </svg>
                            <p><strong>{{ round($readiness[0][1] / $courses * 100) }}%</strong>{{ $readiness[0][1] }} dari {{ $courses }} siap</p>
                        </div>
                        <ul class="legenda">
                            @foreach ($readiness as [$nama, $jumlah, $warna])
                                <li style="--warna: {{ $warna }}">{{ $nama }}<strong>{{ $jumlah }}</strong></li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p class="text-body-secondary">Belum ada mata kuliah. Buat yang pertama, lalu pilih dosen dan pesertanya.</p>
                    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Tambah Mata Kuliah</a>
                @endif
            </div>
        </section>
    </div>

    <div class="kisi">
        <section class="panel" aria-labelledby="judul-matkul">
            <div class="panel-kepala">
                <h2 id="judul-matkul">Mata kuliah terbaru</h2>
                @if ($courses)
                    <a href="{{ route('admin.courses.index') }}">Lihat semua</a>
                @endif
            </div>
            @if ($latestCourses->isEmpty())
                <p class="panel-isi text-body-secondary mb-0">Mata kuliah yang baru ditambahkan muncul di sini.</p>
            @else
                <ul class="panel-daftar">
                    @foreach ($latestCourses as $course)
                        <li>
                            <i class="ubin bi bi-journal-text" aria-hidden="true"></i>
                            <div class="teks nama-data">
                                <div>
                                    <a href="{{ route('admin.courses.show', $course) }}">{{ $course->name }}</a>
                                    <small>{{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}, {{ $course->lecturer?->name ?? 'belum ada dosen' }}</small>
                                </div>
                            </div>
                            <span class="lencana">{{ $course->credits }} SKS</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="panel" aria-labelledby="judul-fakultas">
            <div class="panel-kepala">
                <h2 id="judul-fakultas">Mata kuliah per fakultas</h2>
                @if ($faculties->isNotEmpty())
                    <a href="{{ route('admin.faculties.index') }}">Lihat semua</a>
                @endif
            </div>
            @if ($faculties->isEmpty())
                <div class="panel-isi">
                    <p class="text-body-secondary">Belum ada fakultas. Buat fakultas dan prodinya dulu, lalu isi mata kuliahnya.</p>
                    <a href="{{ route('admin.faculties.create') }}" class="btn btn-primary">Tambah Fakultas</a>
                </div>
            @else
                <ul class="batang">
                    @foreach ($faculties as $faculty)
                        <li>
                            <a href="{{ route('admin.faculties.show', $faculty) }}">
                                <span>{{ $faculty->name }}</span><strong>{{ $faculty->courses_count }}</strong>
                                <i style="--isi: {{ round($faculty->courses_count / max(1, $faculties->max('courses_count')) * 100, 1) }}%"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</main>
@endsection

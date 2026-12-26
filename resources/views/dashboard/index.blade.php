
@extends('layouts.app')

@section('title', $dashboard['title'] . ' | EduSpace Campus')

@php
    // Menu per peran. Item tanpa route belum dibuat, jadi tampil sebagai "Segera".
    $menu = match ($user->role) {
        'admin' => ['Administrasi', [
            ['Manajemen Pengguna', 'bi-people', 'admin.users.index'],
            ['Fakultas & Prodi', 'bi-building', 'admin.faculties.index'],
            ['Mata Kuliah', 'bi-journal-text', 'admin.courses.index'],
            ['Laporan Akademik', 'bi-bar-chart', 'admin.reports.index'],
        ]],
        'dosen' => ['Akademik', [
            ['Mata Kuliah Saya', 'bi-journal-text', 'dosen.courses.index'],
            ['Tugas & Kuis', 'bi-pencil-square', null],
            ['Penilaian', 'bi-clipboard-check', null],
        ]],
        default => ['Pembelajaran', [
            ['Mata Kuliah Saya', 'bi-journal-text', 'mahasiswa.courses.index'],
            ['Materi Belajar', 'bi-file-earmark-text', null],
            ['Tugas & Kuis', 'bi-pencil-square', null],
            ['Nilai Saya', 'bi-award', null],
        ]],
    };

    // Halaman tujuan untuk fitur yang sudah jadi di daftar Akses Cepat
    $tujuanFitur = [
        'Manajemen pengguna' => ['admin.users.index', 'bi-people', 'Buka dan kelola datanya'],
        'Fakultas dan program studi' => ['admin.faculties.index', 'bi-building', 'Buka dan kelola datanya'],
        'Mata kuliah' => ['admin.courses.index', 'bi-journal-text', 'Buka dan kelola datanya'],
        'Laporan akademik' => ['admin.reports.index', 'bi-bar-chart', 'Lihat, cetak, dan unduh rekapnya'],
        'Mata kuliah yang diampu' => ['dosen.courses.index', 'bi-journal-text', 'Lihat daftar dan pesertanya'],
        'Mata kuliah saya' => ['mahasiswa.courses.index', 'bi-journal-text', 'Lihat daftar dan dosennya'],
    ];
@endphp

@section('content')
<div class="dasbor">
    <div class="dasbor-atas gelap d-md-none">
        <a href="{{ route('dashboard') }}" class="brand brand-terang">EduSpace Campus</a>
        <button class="btn btn-garis btn-baris" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-sisi"
                aria-controls="menu-sisi">Menu</button>
    </div>

    <aside class="sisi gelap offcanvas-md offcanvas-start" id="menu-sisi" tabindex="-1" aria-label="Menu dashboard">
        <div class="sisi-isi">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('beranda') }}" class="brand brand-terang">EduSpace Campus</a>
                <button type="button" class="btn-close btn-close-white d-md-none p-3" data-bs-dismiss="offcanvas"
                        data-bs-target="#menu-sisi" aria-label="Tutup menu"></button>
            </div>

            <nav aria-label="Menu {{ $menu[0] }}">
                <h2>Menu utama</h2>
                <ul>
                    <li><a href="{{ route('dashboard') }}" aria-current="page"><i class="bi bi-grid" aria-hidden="true"></i>Dashboard</a></li>
                </ul>

                <h2>{{ $menu[0] }}</h2>
                <ul>
                    @foreach ($menu[1] as [$nama, $ikon, $rute])
                        <li>
                            @if ($rute)
                                <a href="{{ route($rute) }}"><i class="bi {{ $ikon }}" aria-hidden="true"></i>{{ $nama }}</a>
                            @else
                                <span><i class="bi {{ $ikon }}" aria-hidden="true"></i>{{ $nama }}<small>Segera</small></span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form action="{{ route('logout') }}" method="POST" data-konfirmasi="Kamu perlu login lagi untuk membuka dashboard."
                  data-judul="Keluar dari akun?" data-tombol="Ya, keluar" data-ikon="question">
                @csrf
                <button class="btn btn-garis btn-baris w-100" type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <main>
        <section class="salam">
            <p class="eyebrow">{{ $dashboard['title'] }}</p>
            <h1>Halo, {{ $user->name }}</h1>
            <p>{{ $dashboard['description'] }}</p>
        </section>

        <h2 class="h4 fw-bold mb-3">Akses Cepat</h2>
        <ul class="akses">
            @foreach ($dashboard['features'] as $feature)
                @php([$rute, $ikon, $ajakan] = $tujuanFitur[$feature] ?? [null, null, null])
                <li>
                    @if ($rute)
                        <a href="{{ route($rute) }}">
                            <i class="bi {{ $ikon }}" aria-hidden="true"></i>
                            <strong>{{ $feature }}</strong>
                            <small>{{ $ajakan }}</small>
                        </a>
                    @else
                        <div>
                            <strong>{{ $feature }}</strong>
                            <small>Segera hadir</small>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>

        <h2 class="h4 fw-bold mb-3">Informasi Akun</h2>
        <div class="card p-4">
            <dl class="row mb-0">
                <dt class="col-sm-3 fw-normal text-body-secondary">Nama</dt>
                <dd class="col-sm-9 text-break">{{ $user->name }}</dd>
                <dt class="col-sm-3 fw-normal text-body-secondary">Email</dt>
                <dd class="col-sm-9 text-break">{{ $user->email }}</dd>
                <dt class="col-sm-3 fw-normal text-body-secondary">Peran</dt>
                <dd class="col-sm-9 mb-0">{{ ucfirst($user->role) }}</dd>
            </dl>
        </div>
    </main>
</div>
@endsection

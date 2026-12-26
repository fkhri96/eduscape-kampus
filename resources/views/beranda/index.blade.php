@extends('layouts.app')

@section('title', 'EduSpace Campus | Platform pembelajaran digital kampus')

@php
    $tujuan = auth()->check() ? route('dashboard') : route('login');
    $labelTujuan = auth()->check() ? 'Buka Dashboard' : 'Masuk';
@endphp

@section('content')
<header id="beranda">
    <div class="topbar gelap">
        <div class="container">
            <ul>
                <li><a href="{{ config('kampus.whatsapp') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i>{{ config('kampus.telepon') }}</a></li>
                <li><a href="mailto:{{ config('kampus.email') }}"><i class="bi bi-envelope-fill" aria-hidden="true"></i>{{ config('kampus.email') }}</a></li>
                <li><a href="{{ config('kampus.peta') }}" target="_blank" rel="noopener"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ config('kampus.alamat_singkat') }}</a></li>
            </ul>
            <a href="{{ $tujuan }}" class="btn btn-aksen">{{ $labelTujuan }}</a>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-kampus" aria-label="Navigasi utama">
        <div class="container">
            <a href="{{ route('beranda') }}" class="brand"><x-logo ukuran="52" />EduSpace Campus</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false">Menu</button>
            <div class="collapse navbar-collapse justify-content-end" id="menu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#beranda" aria-current="page"><span>Beranda</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang"><span>Tentang</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil"><span>Profil</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#akademik"><span>Akademik</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur"><span>Fitur</span></a></li>
                    @if ($galeri)
                        <li class="nav-item"><a class="nav-link" href="#galeri"><span>Galeri</span></a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="#kontak"><span>Kontak</span></a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="beranda">
    <section class="hero gelap">
        @if ($fotoHero)
            <img src="{{ asset($fotoHero) }}" alt="Gedung kampus dilihat dari udara dengan latar dua gunung" class="hero-foto" width="1600" height="700" fetchpriority="high">
            <div class="hero-lapis"></div>
        @endif
        <div class="container">
            <h1>Belajar Lebih Mudah, Raih <em>Masa Depan</em></h1>
            <p>Satu ruang digital untuk materi kuliah, tugas, ujian, dan perjalanan akademikmu.</p>
            <div class="hero-tombol">
                <a href="{{ $tujuan }}" class="btn btn-aksen">{{ auth()->check() ? 'Buka Dashboard' : 'Masuk ke Akun' }}</a>
                <a href="#akademik" class="btn btn-garis">Lihat Fakultas</a>
            </div>
        </div>
        @unless ($fotoHero)
            @include('beranda._gedung')
        @endunless
    </section>

    <div class="container">
        <ul class="jalur">
            <li>
                <i class="bi bi-mortarboard" aria-hidden="true"></i>
                <div><h2>Mahasiswa</h2><p>Akses materi dan pantau kegiatan belajar.</p></div>
            </li>
            <li>
                <i class="bi bi-easel" aria-hidden="true"></i>
                <div><h2>Dosen</h2><p>Kelola materi dan kegiatan perkuliahan.</p></div>
            </li>
            <li>
                <i class="bi bi-person-gear" aria-hidden="true"></i>
                <div><h2>Admin</h2><p>Kelola pengguna dan sistem akademik.</p></div>
            </li>
            <li>
                <i class="bi bi-building" aria-hidden="true"></i>
                <div><h2>Fakultas &amp; Prodi</h2><p>Data fakultas dan prodi di satu tempat.</p></div>
            </li>
        </ul>
    </div>

    <section class="bagian" id="tentang">
        <div class="container sambutan">
            @if ($fotoSambutan)
                <img src="{{ asset($fotoSambutan) }}" alt="Mahasiswa duduk bersama melihat laptop di halaman kampus" class="bingkai-foto" data-muncul="kiri" width="1200" height="800" loading="lazy">
            @else
                <div class="bingkai-foto tempat-foto">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    <span>[Foto suasana kampus]</span>
                </div>
            @endif
            <div data-muncul="kanan">
                <p class="eyebrow">Selamat datang di</p>
                <h2>EduSpace Campus</h2>
                <p>EduSpace Campus adalah platform pembelajaran digital {{ config('kampus.nama') }}. Admin, dosen, dan mahasiswa masuk lewat satu halaman, lalu melihat dashboard sesuai perannya.</p>
                @if ($statistik)
                    <dl class="angka">
                        @foreach ($statistik as $nama => $jumlah)
                            <div><dt>{{ $nama }}</dt><dd>{{ number_format($jumlah, 0, ',', '.') }}</dd></div>
                        @endforeach
                    </dl>
                @endif
                <a href="#fitur" class="btn btn-primary">Lihat Fitur Platform</a>
            </div>
        </div>
    </section>

    <section class="profil gelap" id="profil">
        <div class="container">
            <div data-muncul>
                <p class="eyebrow">Profil kampus</p>
                <h2>{{ config('kampus.nama') }}</h2>
                <p>{{ config('kampus.profil') }}</p>
                <dl class="fakta">
                    @foreach (config('kampus.fakta') as $label => $nilai)
                        <div><dt>{{ $label }}</dt><dd>{{ $nilai }}</dd></div>
                    @endforeach
                </dl>
                <a href="{{ config('kampus.situs') }}" class="btn btn-garis" target="_blank" rel="noopener">Buka Situs Resmi Kampus</a>
            </div>
            <div>
                <div data-muncul style="--urut: 1">
                    <h3>Visi</h3>
                    <p class="serif visi">{{ config('kampus.visi') }}</p>
                </div>
                <h3 data-muncul style="--urut: 2">Misi</h3>
                <ol class="misi">
                    @foreach (config('kampus.misi') as $misi)
                        <li data-muncul style="--urut: {{ $loop->index + 2 }}">{{ $misi }}</li>
                    @endforeach
                </ol>
                <p class="catatan-visi">Visi dan misi di atas adalah ringkasan. <a href="{{ config('kampus.halaman_visi') }}" target="_blank" rel="noopener">Baca teks lengkapnya</a></p>
            </div>
        </div>
    </section>

    <section class="bagian bg-white" id="akademik">
        <div class="container">
            <div data-muncul>
                <p class="eyebrow">Akademik</p>
                <h2>Fakultas dan Program Studi</h2>
            </div>
            <div class="akademik">
                @if ($faculties->isEmpty())
                    <div class="kartu-fakultas">
                        <h3>Data fakultas belum diisi</h3>
                        <p class="mb-0">Begitu admin menambahkan fakultas lewat menu Fakultas &amp; Prodi, daftarnya langsung tampil di sini.</p>
                    </div>
                @else
                    <div class="daftar-fakultas">
                        @foreach ($faculties as $faculty)
                            <article class="kartu-fakultas" data-muncul style="--urut: {{ $loop->index % 2 }}">
                                <h3>{{ $faculty->name }}</h3>
                                @if ($faculty->description)
                                    <p>{{ \Illuminate\Support\Str::limit($faculty->description, 140) }}</p>
                                @endif
                                @if ($faculty->studyPrograms->isNotEmpty())
                                    <ul>
                                        @foreach ($faculty->studyPrograms as $prodi)
                                            <li>{{ $prodi->degree }} {{ $prodi->name }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="mb-0">Program studi belum diisi.</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="lengkung" data-muncul style="--urut: 2">
                    @if ($fotoLengkung)
                        <img src="{{ asset($fotoLengkung) }}" alt="Dua wisudawan mengenakan toga" class="lengkung-atas" width="300" height="230" loading="lazy">
                    @else
                        <div class="lengkung-atas"><i class="bi bi-book" aria-hidden="true"></i></div>
                    @endif
                    <div class="lengkung-bawah">
                        <p class="serif">Satu Ruang Belajar</p>
                        <p class="kecil">Admin, Dosen, Mahasiswa</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bagian" id="fitur">
        <div class="container">
            <div data-muncul>
                <p class="eyebrow">Fitur</p>
                <h2>Yang Ada di Platform Ini</h2>
            </div>
            <ul class="daftar-fitur">
                <li class="siap" data-muncul>
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <h3>Manajemen Pengguna</h3>
                    <p>Admin membuat akun dan mengatur peran admin, dosen, dan mahasiswa.</p>
                    <span class="label-status">Tersedia</span>
                </li>
                <li class="siap" data-muncul style="--urut: 1">
                    <i class="bi bi-building" aria-hidden="true"></i>
                    <h3>Fakultas &amp; Prodi</h3>
                    <p>Admin mengelola daftar fakultas beserta program studinya.</p>
                    <span class="label-status">Tersedia</span>
                </li>
                <li class="siap" data-muncul style="--urut: 2">
                    <i class="bi bi-journal-text" aria-hidden="true"></i>
                    <h3>Mata Kuliah</h3>
                    <p>Mata kuliah yang diampu dosen dan diikuti mahasiswa, lengkap dengan materinya.</p>
                    <span class="label-status">Tersedia</span>
                </li>
                <li data-muncul style="--urut: 3">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <h3>Tugas &amp; Kuis</h3>
                    <p>Tugas, kuis, dan penilaian dosen untuk mahasiswa.</p>
                    <span class="label-status">Segera hadir</span>
                </li>
            </ul>
        </div>
    </section>

    @if ($galeri)
        <section class="bagian pt-0" id="galeri">
            <div class="container">
                <div data-muncul>
                    <p class="eyebrow">Galeri</p>
                    <h2>Suasana Kampus</h2>
                </div>
                <div class="galeri">
                    @foreach ($galeri as $foto)
                        <div data-muncul="buka" style="--urut: {{ $loop->index < 2 ? $loop->index : $loop->index - 2 }}">
                            <img src="{{ asset($foto) }}" alt="{{ \Illuminate\Support\Str::of(pathinfo($foto, PATHINFO_FILENAME))->replaceMatches('/^\d+-/', '')->replace('-', ' ')->ucfirst() }}"
                                 width="800" height="600" loading="lazy">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="container">
        <section class="ajakan gelap" data-muncul>
            @auth
                <h2>Halo, {{ auth()->user()->name }}</h2>
                <p>Kamu sudah masuk. Lanjutkan dari dashboard.</p>
            @else
                <h2>Sudah Punya Akun?</h2>
                <p>Masuk dengan email yang didaftarkan admin kampus.</p>
            @endauth
            <a href="{{ $tujuan }}" class="btn btn-aksen">{{ auth()->check() ? 'Buka Dashboard' : 'Masuk Sekarang' }}</a>
        </section>
    </div>
</main>

<footer class="kaki-situs gelap" id="kontak">
    <div class="container">
        <div class="kolom">
            <div>
                <a href="{{ route('beranda') }}" class="brand brand-terang"><x-logo ukuran="52" />EduSpace Campus</a>
                <p class="mt-3 mb-0">Platform pembelajaran digital kampus<br>untuk admin, dosen, dan mahasiswa.</p>
                <ul class="medsos">
                    @foreach (config('kampus.medsos') as $akun)
                        <li><a href="{{ $akun['url'] }}" target="_blank" rel="noopener" aria-label="{{ $akun['nama'] }} {{ config('kampus.nama') }}" title="{{ $akun['nama'] }}"><i class="bi {{ $akun['ikon'] }}" aria-hidden="true"></i></a></li>
                    @endforeach
                </ul>
            </div>
            <nav aria-label="Tautan bawah">
                <h2>Tautan</h2>
                <ul>
                    <li class="p-0"><a href="#tentang">Tentang</a></li>
                    <li class="p-0"><a href="#profil">Profil kampus</a></li>
                    <li class="p-0"><a href="#akademik">Fakultas dan prodi</a></li>
                    <li class="p-0"><a href="#fitur">Fitur platform</a></li>
                    <li class="p-0"><a href="{{ $tujuan }}">{{ $labelTujuan }}</a></li>
                </ul>
            </nav>
            <div>
                <h2>Kontak</h2>
                <ul>
                    <li>{{ config('kampus.alamat') }}</li>
                    <li class="p-0"><a href="{{ config('kampus.peta') }}" target="_blank" rel="noopener"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Buka di Google Maps</a></li>
                    <li class="p-0"><a href="{{ config('kampus.whatsapp') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i>{{ config('kampus.telepon') }} (WhatsApp)</a></li>
                    <li class="p-0"><a href="mailto:{{ config('kampus.email') }}"><i class="bi bi-envelope-fill" aria-hidden="true"></i>{{ config('kampus.email') }}</a></li>
                </ul>
            </div>
        </div>
        <p class="hak">&copy; {{ date('Y') }} EduSpace Campus. Semua hak dilindungi.@if ($fotoHero && config('kampus.kredit_foto')) Foto: {{ config('kampus.kredit_foto') }}.@endif</p>
    </div>
</footer>
@endsection

@push('scripts')
<script src="{{ asset('js/beranda.js') }}?v={{ filemtime(public_path('js/beranda.js')) }}" defer></script>
@endpush

@extends('layouts.app')

@section('title', 'Masuk | EduSpace Campus')

{{-- Notifikasi ditampilkan di dalam formulir login --}}
@section('flash')
@endsection

@php
    $adaFoto = is_file(public_path('images/beranda/login.jpg'));
@endphp

@section('content')
<div class="halaman-login">
    <aside class="login-kampus gelap">
        <a href="{{ route('beranda') }}" class="brand brand-terang">EduSpace Campus</a>
        <p class="serif login-slogan">Belajar Lebih Mudah, Raih <em>Masa Depan</em></p>
        @if ($adaFoto)
            <div class="login-lengkung">
                <img src="{{ asset('images/beranda/login.jpg') }}" alt="Bangunan beratap joglo di {{ config('kampus.nama') }}"
                     width="1000" height="1029" fetchpriority="high">
            </div>
        @endif
    </aside>

    <main class="login-formulir">
        <a href="{{ route('beranda') }}" class="login-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke beranda</a>

        <div class="login-isi">
            <h1>Masuk ke akunmu</h1>
            <p class="login-pengantar">Untuk admin, dosen, dan mahasiswa.</p>

            <form action="{{ route('login.process') }}" method="POST" id="form-login" data-memuat="Memeriksa akun...">
                @csrf

                @if (session('success'))
                    <div class="pesan pesan-sukses" role="status" data-pesan="success" data-judul="Sampai jumpa!">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="pesan pesan-gagal" role="alert" id="pesan-gagal" data-pesan="error" data-judul="Login gagal" data-fokus="#password">{{ $errors->first() }}</div>
                @endif

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="kolom">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" class="form-control"
                               placeholder="Email yang didaftarkan admin" value="{{ old('email') }}"
                               autocomplete="username" required autofocus
                               @if ($errors->any()) aria-invalid="true" aria-describedby="pesan-gagal" @endif>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <div class="kolom kolom-password">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Password akunmu" autocomplete="current-password" required
                               @if ($errors->any()) aria-invalid="true" aria-describedby="pesan-gagal" @endif>
                        {{-- Dimunculkan oleh script di bawah, supaya tidak jadi tombol mati tanpa JavaScript --}}
                        <button type="button" class="tombol-lihat" id="lihat-password" aria-controls="password"
                                aria-label="Tampilkan password" title="Tampilkan password" hidden><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                </div>

                <label class="ingat" for="remember">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-primary" id="tombol-masuk">Masuk</button>
            </form>

            <p class="login-bantuan">Lupa password atau belum punya akun?<br><a href="{{ route('beranda') }}#kontak">Lihat kontak kampus</a></p>
        </div>

        <footer class="login-kaki">&copy; {{ date('Y') }} EduSpace Campus.@if ($adaFoto && config('kampus.kredit_foto')) Foto: {{ config('kampus.kredit_foto') }}.@endif</footer>
    </main>
</div>
@endsection

@push('scripts')
<script>
    const password = document.getElementById('password');
    const lihat = document.getElementById('lihat-password');
    const masuk = document.getElementById('tombol-masuk');

    const aturPassword = (tampil) => {
        const label = tampil ? 'Sembunyikan password' : 'Tampilkan password';
        password.type = tampil ? 'text' : 'password';
        lihat.setAttribute('aria-label', label);
        lihat.title = label;
        lihat.firstElementChild.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
    };

    lihat.hidden = false;
    lihat.addEventListener('click', () => aturPassword(password.type === 'password'));

    document.getElementById('form-login').addEventListener('submit', () => {
        aturPassword(false);
        masuk.disabled = true;
        masuk.textContent = 'Memeriksa akun...';
    });

    // Tombol Back browser bisa menampilkan halaman lama dengan tombol masih terkunci
    window.addEventListener('pageshow', () => {
        masuk.disabled = false;
        masuk.textContent = 'Masuk';
    });
</script>
@endpush

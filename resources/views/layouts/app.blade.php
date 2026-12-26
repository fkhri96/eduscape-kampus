
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduSpace Campus')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ikon-uby.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Source+Serif+4:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    {{-- ?v= berubah saat file diedit, supaya browser tidak memakai CSS lama --}}
    <link href="{{ asset('css/eduspace.css') }}?v={{ filemtime(public_path('css/eduspace.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    {{-- Sapaan sesudah login, dimunculkan sebagai pop-up oleh js/notifikasi.js --}}
    @if (session('sapaan'))
        <p class="visually-hidden" data-pesan="success" data-judul="{{ session('sapaan') }}">Kamu berhasil masuk.</p>
    @endif

    {{-- Halaman yang menampilkan notifikasi sendiri mengosongkan section ini --}}
    @section('flash')
        @include('layouts._flash')
    @show

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.33/dist/sweetalert2.all.min.js"
            integrity="sha384-AOJkkYnsWNpk0KbT9fx7kZxSPIuq7vsWPjqikecI+hpQPddrgnULLUKliaGjpHEE" crossorigin="anonymous" defer></script>
    <script src="{{ asset('js/notifikasi.js') }}?v={{ filemtime(public_path('js/notifikasi.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>

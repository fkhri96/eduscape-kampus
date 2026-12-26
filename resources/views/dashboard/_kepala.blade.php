@php
    $sekarang = now('Asia/Jakarta')->locale('id');
    $waktu = match (true) {
        $sekarang->hour < 4 => 'malam',
        $sekarang->hour < 11 => 'pagi',
        $sekarang->hour < 15 => 'siang',
        $sekarang->hour < 18 => 'sore',
        default => 'malam',
    };
@endphp
<header class="sapaan">
    <div>
        <p>Selamat {{ $waktu }},</p>
        <h1>{{ $user->name }}</h1>
        <p>{{ $sekarang->translatedFormat('l, d F Y') }}</p>
    </div>
    @if ($user->role === 'admin')
        <form action="{{ route('admin.courses.index') }}" method="GET" class="cari" role="search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="search" class="form-control" placeholder="Cari mata kuliah" aria-label="Cari mata kuliah" required>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    @endif
</header>

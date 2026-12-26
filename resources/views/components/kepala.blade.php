{{-- Kepala halaman: tautan kembali, judul, keterangan, dan tombol utama lewat slot --}}
@props(['judul', 'keterangan' => null, 'kembali' => null, 'labelKembali' => 'Kembali'])
<header {{ $attributes->class('kepala') }}>
    @if ($kembali)
        <a href="{{ $kembali }}" class="kepala-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i>{{ $labelKembali }}</a>
    @endif
    <div class="kepala-baris">
        <div class="text-break">
            <h1>{{ $judul }}</h1>
            @if ($keterangan)
                <p>{{ $keterangan }}</p>
            @endif
        </div>
        @if ($slot->isNotEmpty())
            <div class="kepala-aksi">{{ $slot }}</div>
        @endif
    </div>
</header>

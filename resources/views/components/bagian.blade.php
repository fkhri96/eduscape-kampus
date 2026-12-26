{{-- Satu kelompok isian di formulir: penjelasan di kiri, kolomnya di kanan --}}
@props(['judul', 'ikon', 'keterangan' => null])
<div class="bagian-form">
    <div class="bagian-form-judul">
        <i class="ubin bi {{ $ikon }}" aria-hidden="true"></i>
        <div>
            <h2>{{ $judul }}</h2>
            @if ($keterangan)
                <p>{{ $keterangan }}</p>
            @endif
        </div>
    </div>
    <div class="row g-3">{{ $slot }}</div>
</div>

{{-- Hapus data dengan konfirmasi. Kecil di daftar, atau panel penuh di bawah formulir edit (penuh). --}}
@props(['action', 'jenis', 'nama', 'akibat', 'penuh' => false])
@php
    $konfirmasi = [
        'data-konfirmasi' => $akibat,
        'data-judul' => "Hapus {$jenis} ini?",
        'data-tombol' => 'Ya, hapus',
    ];
@endphp
@if ($penuh)
    <section class="panel hapus-data" aria-labelledby="judul-hapus">
        <i class="ubin ubin-merah bi bi-trash3" aria-hidden="true"></i>
        <div>
            <h2 id="judul-hapus">Hapus {{ $jenis }}</h2>
            <p>{{ $akibat }}</p>
        </div>
        <form action="{{ $action }}" method="POST" data-bahaya {{ $attributes->merge($konfirmasi) }}>
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-baris">Hapus {{ ucwords($jenis) }}</button>
        </form>
    </section>
@else
    <form action="{{ $action }}" method="POST" data-bahaya {{ $attributes->merge($konfirmasi) }}>
        @csrf
        @method('DELETE')
        <button type="submit" class="tombol-aksi tombol-hapus" aria-label="Hapus {{ $nama }}"><i class="bi bi-trash3" aria-hidden="true"></i>Hapus</button>
    </form>
@endif

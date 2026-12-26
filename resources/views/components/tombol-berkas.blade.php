{{-- Tombol buka file dan tautan --}}
@props(['pemilik', 'alamat', 'nama'])
@if ($pemilik->file_path)
    <a href="{{ $alamat }}" class="tombol-aksi" @if ($pemilik->viewable_as) target="_blank" rel="noopener" @endif
       aria-label="{{ $pemilik->viewable_as ? 'Buka' : 'Unduh' }} file {{ $nama }}"><i
       class="bi {{ $pemilik->viewable_as ? 'bi-eye' : 'bi-download' }}" aria-hidden="true"></i>{{ $pemilik->viewable_as ? 'Buka' : 'Unduh' }}</a>
@endif
@if ($pemilik->link)
    <a href="{{ $pemilik->link }}" class="tombol-aksi" target="_blank" rel="noopener noreferrer"
       aria-label="Buka tautan {{ $nama }}"><i class="bi bi-link-45deg" aria-hidden="true"></i>Buka tautan</a>
@endif

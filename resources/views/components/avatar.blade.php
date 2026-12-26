{{-- Foto profil, atau inisial kalau belum ada. Namanya selalu tertulis di sebelahnya, jadi tidak perlu dibacakan lagi. --}}
@props(['pengguna'])
@if ($pengguna->photo_path)
    {{-- ?v= berubah saat foto diganti, supaya browser tidak memakai foto lama --}}
    <img src="{{ route('account.photo', $pengguna) }}?v={{ substr(md5($pengguna->photo_path), 0, 8) }}" alt="" width="40" height="40" {{ $attributes->class('avatar') }}>
@else
    @php
        $kata = preg_split('/\s+/u', trim($pengguna->name), -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];
        $inisial = mb_substr($kata[0], 0, 1) . (count($kata) > 1 ? mb_substr(end($kata), 0, 1) : '');
    @endphp
    <span {{ $attributes->class('avatar') }} aria-hidden="true">{{ mb_strtoupper($inisial) }}</span>
@endif

{{-- Inisial nama: huruf depan kata pertama dan terakhir --}}
@props(['nama'])
@php
    $kata = preg_split('/\s+/u', trim($nama), -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];
    $inisial = mb_substr($kata[0], 0, 1) . (count($kata) > 1 ? mb_substr(end($kata), 0, 1) : '');
@endphp
<span {{ $attributes->class('avatar') }} aria-hidden="true">{{ mb_strtoupper($inisial) }}</span>

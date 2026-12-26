{{-- Keadaan kosong: sebabnya apa dan langkah berikutnya apa --}}
@props(['judul', 'ikon' => 'bi-inbox'])
<div {{ $attributes->class('panel kosong-data') }}>
    <i class="ubin bi {{ $ikon }}" aria-hidden="true"></i>
    <h2>{{ $judul }}</h2>
    {{ $slot }}
</div>

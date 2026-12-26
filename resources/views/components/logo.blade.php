{{-- Logo kampus. Nama situs selalu tertulis di sebelahnya, jadi gambarnya tidak perlu dibacakan lagi. --}}
@props(['ukuran' => 48])
<img src="{{ asset('images/logo-uby.png') }}" alt="" width="{{ $ukuran }}" height="{{ $ukuran }}" {{ $attributes->class('logo') }}>

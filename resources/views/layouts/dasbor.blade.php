{{-- Kerangka semua halaman setelah login: sidebar di kiri, isi halaman di kanan --}}
@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/dasbor.css') }}?v={{ filemtime(public_path('css/dasbor.css')) }}" rel="stylesheet">
@endpush

{{-- Pesan ditampilkan di dalam isi halaman, bukan di atas sidebar --}}
@section('flash')
@endsection

@section('content')
<div class="dasbor">
    @include('layouts._rail')
    <div class="dasbor-isi">
        @include('layouts._flash')
        @yield('isi')
    </div>
</div>
@endsection

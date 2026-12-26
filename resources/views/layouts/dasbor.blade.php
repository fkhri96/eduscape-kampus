{{-- Kerangka semua halaman setelah login: rail ikon di kiri, isi halaman di kanan --}}
@extends('layouts.app')

@section('content')
<div class="dasbor">
    @include('layouts._rail')
    <div class="dasbor-isi">
        @yield('isi')
    </div>
</div>
@endsection

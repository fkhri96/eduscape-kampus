{{-- Dashboard dosen dan mahasiswa. Dashboard admin ada di admin.blade.php --}}
@extends('layouts.dasbor')

@section('title', $title . ' | EduSpace Campus')

@section('isi')
<main class="container py-4 py-lg-5">
    @include('dashboard._kepala')

    <h2 class="h5 fw-bold mb-3">Akses Cepat</h2>
    <ul class="akses">
        @foreach ($features as $feature)
            <li>
                {{-- Fitur tanpa rute belum dibuat --}}
                @if (isset($feature[2]))
                    <a href="{{ route($feature[2]) }}">
                        <i class="bi {{ $feature[1] }}" aria-hidden="true"></i>
                        <strong>{{ $feature[0] }}</strong>
                        <small>{{ $feature[3] }}</small>
                    </a>
                @else
                    <div>
                        <strong>{{ $feature[0] }}</strong>
                        <small>Segera hadir</small>
                    </div>
                @endif
            </li>
        @endforeach
    </ul>

    <h2 class="h5 fw-bold mb-3">Informasi Akun</h2>
    <div class="card p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3 fw-normal text-body-secondary">Nama</dt>
            <dd class="col-sm-9 text-break">{{ $user->name }}</dd>
            <dt class="col-sm-3 fw-normal text-body-secondary">Email</dt>
            <dd class="col-sm-9 text-break">{{ $user->email }}</dd>
            <dt class="col-sm-3 fw-normal text-body-secondary">Peran</dt>
            <dd class="col-sm-9 mb-0">{{ ucfirst($user->role) }}</dd>
        </dl>
    </div>
</main>
@endsection

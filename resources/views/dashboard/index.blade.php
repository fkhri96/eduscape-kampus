{{-- Dashboard dosen dan mahasiswa. Dashboard admin ada di admin.blade.php --}}
@extends('layouts.dasbor')

@section('title', $title . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    @include('dashboard._kepala')

    <h2 class="visually-hidden">Akses cepat</h2>
    <ul class="akses">
        @foreach ($features as $feature)
            <li>
                {{-- Fitur tanpa rute belum dibuat --}}
                @if (isset($feature[2]))
                    <a href="{{ route($feature[2]) }}">
                        <i class="ubin bi {{ $feature[1] }}" aria-hidden="true"></i>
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

    <section class="panel" aria-labelledby="judul-akun">
        <div class="panel-kepala"><h2 id="judul-akun">Informasi akun</h2></div>
        <dl class="panel-isi row gx-3 mb-0 mx-0 px-3">
            <dt class="col-sm-3 fw-normal text-body-secondary">Nama</dt>
            <dd class="col-sm-9 text-break">{{ $user->name }}</dd>
            <dt class="col-sm-3 fw-normal text-body-secondary">Email</dt>
            <dd class="col-sm-9 text-break">{{ $user->email }}</dd>
            @if ($user->studyProgram)
                <dt class="col-sm-3 fw-normal text-body-secondary">NIM</dt>
                <dd class="col-sm-9">{{ $user->nim }}</dd>
                <dt class="col-sm-3 fw-normal text-body-secondary">Program studi</dt>
                <dd class="col-sm-9">{{ $user->studyProgram->degree }} {{ $user->studyProgram->name }}</dd>
            @endif
            <dt class="col-sm-3 fw-normal text-body-secondary">Peran</dt>
            <dd class="col-sm-9 mb-0">{{ ucfirst($user->role) }}</dd>
        </dl>
    </section>
</main>
@endsection

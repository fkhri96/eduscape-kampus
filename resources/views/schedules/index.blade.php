@extends('layouts.dasbor')

@section('title', 'Jadwal Kuliah | EduSpace Campus')

@php
    $keterangan = [
        'admin' => 'Semua jam kuliah. Buka mata kuliahnya untuk mengubah jadwal.',
        'dosen' => 'Jam mengajarmu dalam seminggu.',
        'mahasiswa' => 'Jam kuliahmu dalam seminggu.',
    ][$user->role];
@endphp

@section('isi')
<main class="halaman">
    <x-kepala judul="Jadwal Kuliah" :keterangan="$keterangan" />

    @if ($semesters->count() > 1)
        <nav class="tab mb-3" aria-label="Saring menurut semester">
            <a href="{{ route('schedules.index') }}" @if (! $semester) aria-current="page" @endif>Semua</a>
            @foreach ($semesters as $pilihan)
                <a href="{{ route('schedules.index', ['semester' => $pilihan]) }}" @if ($semester === $pilihan) aria-current="page" @endif>Semester {{ $pilihan }}</a>
            @endforeach
        </nav>
    @endif

    @if ($days->isEmpty())
        <x-kosong judul="Belum ada jadwal" ikon="bi-calendar-week">
            @if ($user->role === 'admin')
                <p>Buka salah satu mata kuliah, lalu isi jamnya di bagian Jadwal.</p>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-polos btn-baris">Buka Mata Kuliah</a>
            @else
                <p>Jadwal tampil di sini setelah admin mengisi jam untuk mata kuliahmu.</p>
            @endif
        </x-kosong>
    @else
        <div class="jadwal">
            @foreach ($days as $hari => $daftar)
                <section class="panel" aria-labelledby="hari-{{ $hari }}">
                    <div class="panel-kepala">
                        <h2 id="hari-{{ $hari }}">{{ $daftar->first()->day_name }}</h2>
                        @if ($hari === $today) <span class="lencana lencana-emas">Hari ini</span> @endif
                    </div>
                    <ul class="panel-daftar">
                        @foreach ($daftar as $jadwal)
                            @php($matkul = $jadwal->course)
                            <li>
                                <span class="jadwal-jam">{{ $jadwal->hours }}</span>
                                <div class="teks">
                                    <a href="{{ route($user->role . '.courses.show', $matkul) }}">{{ $matkul->name }}</a>
                                    <small>{{ implode(', ', array_filter([$jadwal->place, $matkul->code, $matkul->credits . ' SKS', $user->role === 'mahasiswa' ? null : 'semester ' . $matkul->semester])) }}</small>
                                    @if ($user->role !== 'dosen') <small>{{ $matkul->lecturer?->name ?? 'Dosen belum ditentukan' }}</small> @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    @endif
</main>
@endsection

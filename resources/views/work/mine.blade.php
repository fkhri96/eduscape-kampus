@extends('layouts.dasbor')

@section('title', 'Tugas dan Kuis' . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Tugas dan Kuis" keterangan="Dari semua mata kuliah yang kamu ikuti, yang batasnya paling dekat di atas." />

    @if ($todo->isEmpty() && $done->isEmpty())
        <x-kosong judul="Belum ada tugas atau kuis" ikon="bi-pencil-square">
            <p>Tugas dan kuis dari dosenmu otomatis tampil di sini.</p>
        </x-kosong>
    @else
        <section class="panel materi" aria-labelledby="judul-perlu">
            <div class="panel-kepala"><h2 id="judul-perlu">Perlu dikerjakan</h2></div>
            @if ($todo->isEmpty())
                <p class="panel-isi text-body-secondary mb-0">Tidak ada yang tertunda.</p>
            @else
                @include('work._daftar', ['items' => $todo, 'tampilMatkul' => true])
            @endif
        </section>
        @if ($done->isNotEmpty())
            <section class="panel materi" aria-labelledby="judul-selesai">
                <div class="panel-kepala"><h2 id="judul-selesai">Selesai</h2></div>
                @include('work._daftar', ['items' => $done, 'tampilMatkul' => true])
            </section>
        @endif
    @endif
</main>
@endsection

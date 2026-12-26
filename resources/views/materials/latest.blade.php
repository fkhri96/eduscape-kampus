@extends('layouts.dasbor')

@section('title', 'Materi Belajar | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Materi Belajar" keterangan="Materi dari semua mata kuliah yang kamu ikuti, yang terbaru di atas." />

    @if ($materials->isEmpty())
        <x-kosong judul="Belum ada materi" ikon="bi-folder2-open">
            <p>Dosenmu belum membagikan materi. Materi baru otomatis tampil di sini.</p>
        </x-kosong>
    @else
        <h2 class="visually-hidden">Daftar materi</h2>
        <div class="panel materi">
            <ul class="panel-daftar pt-2">
                @foreach ($materials as $material)
                    @include('materials._item', ['tampilMatkul' => true])
                @endforeach
            </ul>
            {{ $materials->links() }}
        </div>
    @endif
</main>
@endsection

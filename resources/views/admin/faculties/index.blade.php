@extends('layouts.dasbor')

@section('title', 'Fakultas & Prodi | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Fakultas & Prodi" keterangan="Buka sebuah fakultas untuk mengatur program studinya.">
        <a href="{{ route('admin.faculties.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Fakultas</a>
    </x-kepala>

    @if ($faculties->isEmpty())
        <x-kosong judul="Belum ada fakultas" ikon="bi-building">
            <p>Buat yang pertama, lalu isi program studinya.</p>
            <a href="{{ route('admin.faculties.create') }}" class="btn btn-primary">Tambah Fakultas</a>
        </x-kosong>
    @else
        <ul class="kisi-kartu">
            @foreach ($faculties as $faculty)
                <li class="kartu">
                    <div class="kartu-atas">
                        <i class="ubin bi bi-building" aria-hidden="true"></i>
                        <div>
                            <h2><a href="{{ route('admin.faculties.show', $faculty) }}" class="stretched-link">{{ $faculty->name }}</a></h2>
                            <p>Kode {{ $faculty->code }}</p>
                        </div>
                    </div>
                    <div class="kartu-kaki">
                        <span>{{ $faculty->study_programs_count }} prodi, {{ $faculty->courses_count }} mata kuliah</span>
                        <div class="aksi">
                            <a href="{{ route('admin.faculties.edit', $faculty) }}" class="tombol-aksi" aria-label="Edit {{ $faculty->name }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                            @include('admin.faculties._hapus')
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
        {{ $faculties->links() }}
    @endif
</main>
@endsection

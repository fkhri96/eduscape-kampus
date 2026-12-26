@extends('layouts.dasbor')

@section('title', 'Mata Kuliah | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala judul="Mata Kuliah" keterangan="Buka sebuah mata kuliah untuk mengatur mahasiswa pesertanya.">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Mata Kuliah</a>
    </x-kepala>

    @if ($courses->isEmpty() && !$disaring)
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-journal-text">
            <p>Buat yang pertama, lalu pilih dosen dan pesertanya.</p>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Tambah Mata Kuliah</a>
        </x-kosong>
    @else
        <div class="panel">
            <form action="{{ route('admin.courses.index') }}" method="GET" class="saringan saringan-3" role="search">
                <div>
                    <label for="search" class="form-label">Cari</label>
                    <input type="search" id="search" name="search" class="form-control" value="{{ request('search') }}"
                           placeholder="Nama atau kode mata kuliah">
                </div>
                <div>
                    <label for="prodi" class="form-label">Program studi</label>
                    <select id="prodi" name="prodi" class="form-select">
                        <option value="">Semua prodi</option>
                        @foreach ($studyPrograms as $prodi)
                            <option value="{{ $prodi->id }}" @selected(request('prodi') == $prodi->id)>{{ $prodi->degree }} {{ $prodi->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="perlu" class="form-label">Kelengkapan</label>
                    <select id="perlu" name="perlu" class="form-select">
                        <option value="">Semua</option>
                        <option value="dosen" @selected(request('perlu') === 'dosen')>Belum ada dosen</option>
                        <option value="peserta" @selected(request('perlu') === 'peserta')>Belum ada peserta</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-polos btn-baris">Terapkan</button>
                    @if ($disaring)
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-link btn-baris">Tampilkan semua</a>
                    @endif
                </div>
            </form>

            @if ($courses->isEmpty())
                <x-kosong judul="Tidak ada yang cocok" ikon="bi-search" class="border-0">
                    <p>Coba kata kunci atau saringan lain, atau tekan <strong>Tampilkan semua</strong>.</p>
                </x-kosong>
            @else
                <table class="table tabel tabel-susun">
                    <thead>
                        <tr>
                            <th scope="col">Mata kuliah</th>
                            <th scope="col">Dosen pengampu</th>
                            <th scope="col" class="text-end">SKS</th>
                            <th scope="col" class="text-end">Semester</th>
                            <th scope="col" class="text-end">Peserta</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td>
                                    <div class="nama-data">
                                        <i class="ubin bi bi-journal-text" aria-hidden="true"></i>
                                        <div>
                                            <a href="{{ route('admin.courses.show', $course) }}">{{ $course->name }}</a>
                                            <small>{{ $course->code }}, {{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Dosen" class="text-break">
                                    @if ($course->lecturer)
                                        {{ $course->lecturer->name }}
                                    @else
                                        <span class="lencana lencana-emas">Belum ditentukan</span>
                                    @endif
                                </td>
                                <td data-label="SKS" class="text-end">{{ $course->credits }}</td>
                                <td data-label="Semester" class="text-end">{{ $course->semester }}</td>
                                <td data-label="Peserta" class="text-end">{{ $course->students_count }}</td>
                                <td>
                                    <div class="aksi flex-nowrap">
                                        <a href="{{ route('admin.courses.edit', $course) }}" class="tombol-aksi" aria-label="Edit {{ $course->name }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                                        @include('admin.courses._hapus')
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $courses->links() }}
            @endif
        </div>
    @endif
</main>
@endsection

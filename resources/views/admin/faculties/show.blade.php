@extends('layouts.dasbor')

@section('title', $faculty->name . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala :judul="$faculty->name" :keterangan="'Kode ' . $faculty->code"
              :kembali="route('admin.faculties.index')" labelKembali="Fakultas & Prodi">
        <a href="{{ route('admin.faculties.edit', $faculty) }}" class="btn btn-polos btn-baris"><i class="bi bi-pencil" aria-hidden="true"></i>Edit Fakultas</a>
        <a href="{{ route('admin.study-programs.create', ['faculty' => $faculty->id]) }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Prodi</a>
    </x-kepala>

    @if ($faculty->description)
        <p class="mb-4 text-break" style="max-width: 70ch; white-space: pre-line;">{{ $faculty->description }}</p>
    @endif

    @if ($faculty->studyPrograms->isEmpty())
        <x-kosong judul="Belum ada program studi" ikon="bi-mortarboard">
            <p>Tekan <strong>Tambah Prodi</strong> untuk mengisi fakultas ini.</p>
        </x-kosong>
    @else
        <section class="panel" aria-labelledby="judul-prodi">
            <div class="panel-kepala">
                <h2 id="judul-prodi">Program studi</h2>
                <span class="lencana">{{ $faculty->studyPrograms->count() }} prodi</span>
            </div>
            <table class="table tabel tabel-susun">
                <thead>
                    <tr>
                        <th scope="col">Program studi</th>
                        <th scope="col">Jenjang</th>
                        <th scope="col" class="text-end">Mata kuliah</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($faculty->studyPrograms as $prodi)
                        <tr>
                            <td>
                                <div class="nama-data">
                                    <i class="ubin bi bi-mortarboard" aria-hidden="true"></i>
                                    <div><strong>{{ $prodi->name }}</strong><small>Kode {{ $prodi->code }}</small></div>
                                </div>
                            </td>
                            <td data-label="Jenjang">{{ $prodi->degree }}</td>
                            <td data-label="Mata kuliah" class="text-end">{{ $prodi->courses_count }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('admin.study-programs.edit', $prodi) }}" class="tombol-aksi" aria-label="Edit {{ $prodi->name }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                                    @include('admin.study-programs._hapus')
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif
</main>
@endsection

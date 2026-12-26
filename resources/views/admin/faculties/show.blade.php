@extends('layouts.app')

@section('title', $faculty->name . ' | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('admin.faculties.index') }}" class="btn btn-light border btn-baris mb-4">Kembali ke daftar fakultas</a>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div class="text-break">
            <h1 class="h3 fw-bold mb-1">{{ $faculty->name }}</h1>
            <p class="text-body-secondary mb-0">Kode fakultas: <strong>{{ $faculty->code }}</strong></p>
        </div>
        <a href="{{ route('admin.faculties.edit', $faculty) }}" class="btn btn-outline-secondary btn-baris">Edit Fakultas</a>
    </div>

    <div class="garis-kop mb-4"></div>

    @if ($faculty->description)
        <p class="mb-4 text-break" style="max-width: 70ch; white-space: pre-line;">{{ $faculty->description }}</p>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h2 class="h5 fw-bold mb-0">Program studi</h2>
        <a href="{{ route('admin.study-programs.create', ['faculty' => $faculty->id]) }}"
           class="btn btn-primary fw-semibold">Tambah Prodi</a>
    </div>

    @if ($faculty->studyPrograms->isEmpty())
        <div class="bg-white border rounded-3 p-4">
            <p class="text-body-secondary mb-0">
                Fakultas ini belum punya program studi. Tekan <strong>Tambah Prodi</strong> untuk mengisinya.
            </p>
        </div>
    @else
        <div class="bg-white border rounded-3 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-3 ps-md-4 d-none d-md-table-cell">Kode</th>
                        <th scope="col" class="ps-3">Program studi</th>
                        <th scope="col" class="d-none d-md-table-cell">Jenjang</th>
                        <th scope="col" class="pe-3 pe-md-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($faculty->studyPrograms as $prodi)
                        <tr>
                            <td class="ps-3 ps-md-4 d-none d-md-table-cell text-break">{{ $prodi->code }}</td>
                            <td class="ps-3 py-3 text-break">
                                <span class="fw-semibold">{{ $prodi->name }}</span>
                                <div class="small text-body-secondary d-md-none">{{ $prodi->code }}, {{ $prodi->degree }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $prodi->degree }}</td>
                            <td class="pe-3 pe-md-4">
                                <div class="d-flex flex-wrap justify-content-end gap-2">
                                    <a href="{{ route('admin.study-programs.edit', $prodi) }}"
                                       class="btn btn-outline-secondary btn-baris"
                                       aria-label="Edit {{ $prodi->name }}">Edit</a>
                                    <form action="{{ route('admin.study-programs.destroy', $prodi) }}" method="POST"
                                          data-konfirmasi="{{ $prodi->degree }} {{ $prodi->name }} akan dihapus permanen.{{ $prodi->courses_count ? ' '.$prodi->courses_count.' mata kuliah di dalamnya ikut terhapus.' : '' }}"
                                          data-judul="Hapus program studi ini?" data-tombol="Ya, hapus" data-bahaya>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-baris"
                                                aria-label="Hapus {{ $prodi->name }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</main>
@endsection

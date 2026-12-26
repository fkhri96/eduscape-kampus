@extends('layouts.app')

@section('title', 'Fakultas & Prodi | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('dashboard') }}" class="btn btn-light border btn-baris mb-4">Kembali ke Dashboard</a>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Fakultas & Prodi</h1>
            <p class="text-body-secondary mb-0">Buka sebuah fakultas untuk mengatur program studinya.</p>
        </div>
        <a href="{{ route('admin.faculties.create') }}" class="btn btn-primary fw-semibold">Tambah Fakultas</a>
    </div>

    <div class="garis-kop mb-4"></div>

    @if ($faculties->isEmpty())
        <div class="bg-white border rounded-3 p-4 p-md-5">
            <h2 class="h5 fw-bold">Belum ada fakultas</h2>
            <p class="text-body-secondary mb-0">
                Tekan <strong>Tambah Fakultas</strong> untuk membuat yang pertama, lalu isi program studinya.
            </p>
        </div>
    @else
        <div class="bg-white border rounded-3 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-3 ps-md-4 d-none d-md-table-cell">Kode</th>
                        <th scope="col" class="ps-3">Fakultas</th>
                        <th scope="col" class="d-none d-md-table-cell">Program studi</th>
                        <th scope="col" class="pe-3 pe-md-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($faculties as $faculty)
                        <tr>
                            <td class="ps-3 ps-md-4 d-none d-md-table-cell text-break">{{ $faculty->code }}</td>
                            <td class="ps-3 py-3 text-break">
                                <a href="{{ route('admin.faculties.show', $faculty) }}" class="fw-semibold">{{ $faculty->name }}</a>
                                <div class="small text-body-secondary d-md-none">
                                    {{ $faculty->code }}, {{ $faculty->study_programs_count }} prodi
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $faculty->study_programs_count }} prodi</td>
                            <td class="pe-3 pe-md-4">
                                <div class="d-flex flex-wrap justify-content-end gap-2">
                                    <a href="{{ route('admin.faculties.edit', $faculty) }}"
                                       class="btn btn-outline-secondary btn-baris"
                                       aria-label="Edit {{ $faculty->name }}">Edit</a>
                                    <form action="{{ route('admin.faculties.destroy', $faculty) }}" method="POST"
                                          data-konfirmasi="{{ $faculty->name }} akan dihapus permanen.{{ $faculty->study_programs_count ? ' '.$faculty->study_programs_count.' prodi'.($faculty->courses_count ? ' dan '.$faculty->courses_count.' mata kuliah' : '').' di dalamnya ikut terhapus.' : '' }}"
                                          data-judul="Hapus fakultas ini?" data-tombol="Ya, hapus" data-bahaya>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-baris"
                                                aria-label="Hapus {{ $faculty->name }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $faculties->links() }}</div>
    @endif
</main>
@endsection

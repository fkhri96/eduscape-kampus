@extends('layouts.app')

@section('title', 'Mata Kuliah | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('dashboard') }}" class="btn btn-light border btn-baris mb-4">Kembali ke Dashboard</a>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Mata Kuliah</h1>
            <p class="text-body-secondary mb-0">Buka sebuah mata kuliah untuk mengatur mahasiswa pesertanya.</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary fw-semibold">Tambah Mata Kuliah</a>
    </div>

    <div class="garis-kop mb-4"></div>

    @if ($courses->isNotEmpty() || $disaring)
        <form action="{{ route('admin.courses.index') }}" method="GET" class="saringan saringan-3 mb-4" role="search">
            <div>
                <label for="search" class="form-label fw-semibold">Cari</label>
                <input type="search" id="search" name="search" class="form-control" value="{{ request('search') }}"
                       placeholder="Nama atau kode mata kuliah">
            </div>
            <div>
                <label for="prodi" class="form-label fw-semibold">Program studi</label>
                <select id="prodi" name="prodi" class="form-select">
                    <option value="">Semua prodi</option>
                    @foreach ($studyPrograms as $prodi)
                        <option value="{{ $prodi->id }}" @selected(request('prodi') == $prodi->id)>{{ $prodi->degree }} {{ $prodi->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="perlu" class="form-label fw-semibold">Kelengkapan</label>
                <select id="perlu" name="perlu" class="form-select">
                    <option value="">Semua</option>
                    <option value="dosen" @selected(request('perlu') === 'dosen')>Belum ada dosen</option>
                    <option value="peserta" @selected(request('perlu') === 'peserta')>Belum ada peserta</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-baris">Terapkan</button>
                @if ($disaring)
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-link btn-baris">Tampilkan semua</a>
                @endif
            </div>
        </form>
    @endif

    @if ($courses->isEmpty())
        <div class="bg-white border rounded-3 p-4 p-md-5">
            @if ($disaring)
                <h2 class="h5 fw-bold">Tidak ada yang cocok</h2>
                <p class="text-body-secondary mb-0">Coba kata kunci atau saringan lain, atau tekan <strong>Tampilkan semua</strong>.</p>
            @else
                <h2 class="h5 fw-bold">Belum ada mata kuliah</h2>
                <p class="text-body-secondary mb-0">
                    Tekan <strong>Tambah Mata Kuliah</strong> untuk membuat yang pertama, lalu pilih dosen dan pesertanya.
                </p>
            @endif
        </div>
    @else
        <div class="bg-white border rounded-3 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-3 ps-md-4 d-none d-lg-table-cell">Kode</th>
                        <th scope="col" class="ps-3">Mata kuliah</th>
                        <th scope="col" class="d-none d-lg-table-cell text-nowrap">Dosen pengampu</th>
                        <th scope="col" class="d-none d-lg-table-cell text-end">SKS</th>
                        <th scope="col" class="d-none d-lg-table-cell text-end">Semester</th>
                        <th scope="col" class="d-none d-lg-table-cell text-end">Peserta</th>
                        <th scope="col" class="pe-3 pe-md-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td class="ps-3 ps-md-4 d-none d-lg-table-cell text-break" style="min-width: 120px;">{{ $course->code }}</td>
                            <td class="ps-3 py-3 text-break">
                                <a href="{{ route('admin.courses.show', $course) }}" class="fw-semibold">{{ $course->name }}</a>
                                <div class="small text-body-secondary">{{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</div>
                                <div class="small text-body-secondary d-lg-none">
                                    {{ $course->code }}, {{ $course->credits }} SKS, semester {{ $course->semester }}<br>
                                    {{ $course->lecturer?->name ?? 'Dosen belum ditentukan' }}, {{ $course->students_count }} peserta
                                </div>
                            </td>
                            <td class="d-none d-lg-table-cell text-break">
                                @if ($course->lecturer)
                                    {{ $course->lecturer->name }}
                                @else
                                    <span class="text-body-secondary">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell text-end">{{ $course->credits }}</td>
                            <td class="d-none d-lg-table-cell text-end">{{ $course->semester }}</td>
                            <td class="d-none d-lg-table-cell text-end">{{ $course->students_count }}</td>
                            <td class="pe-3 pe-md-4">
                                <div class="d-flex flex-wrap flex-lg-nowrap justify-content-end gap-2">
                                    <a href="{{ route('admin.courses.edit', $course) }}"
                                       class="btn btn-outline-secondary btn-baris"
                                       aria-label="Edit {{ $course->name }}">Edit</a>
                                    <form action="{{ route('admin.courses.destroy', $course) }}" method="POST"
                                          data-konfirmasi="{{ $course->name }} akan dihapus permanen.{{ $course->students_count ? ' Daftar '.$course->students_count.' pesertanya ikut terhapus, akun mahasiswanya tetap ada.' : '' }}"
                                          data-judul="Hapus mata kuliah ini?" data-tombol="Ya, hapus" data-bahaya>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-baris"
                                                aria-label="Hapus {{ $course->name }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $courses->links() }}</div>
    @endif
</main>
@endsection

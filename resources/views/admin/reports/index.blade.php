@extends('layouts.app')

@section('title', 'Laporan Akademik | EduSpace Campus')

@php
    $judul = $types[$filter['jenis']];
    $saringan = array_filter(['fakultas' => $filter['fakultas']?->id, 'semester' => $filter['semester']]);
@endphp

@section('content')
<main class="container py-4 py-lg-5 laporan">
    <a href="{{ route('dashboard') }}" class="btn btn-light border btn-baris mb-4 bukan-cetak">Kembali ke Dashboard</a>

    <div class="bukan-cetak mb-3">
        <h1 class="h3 fw-bold mb-1">Laporan Akademik</h1>
        <p class="text-body-secondary mb-0">Rekap mata kuliah, dosen, dan mahasiswa dari data yang tersimpan saat ini.</p>
    </div>

    {{-- Kepala surat, hanya muncul di kertas --}}
    <div class="kop-cetak">
        <p class="fw-bold mb-0">{{ config('kampus.nama') }}</p>
        <p class="mb-0">{{ config('kampus.alamat') }}</p>
    </div>

    <div class="garis-kop mb-4"></div>

    @if (!$hasCourses)
        <div class="bg-white border rounded-3 p-4 p-md-5">
            <h2 class="h5 fw-bold">Belum ada yang bisa dilaporkan</h2>
            <p class="text-body-secondary">Laporan dihitung dari mata kuliah, dosen pengampu, dan pesertanya. Buat mata kuliah pertama dulu.</p>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary fw-semibold">Tambah Mata Kuliah</a>
        </div>
    @else
        <section class="bukan-cetak mb-5" aria-labelledby="judul-tindak">
            <h2 class="h5 fw-bold mb-3" id="judul-tindak">Perlu dilengkapi</h2>
            @if ($followUps->isEmpty())
                <p class="mb-0">Semua mata kuliah sudah punya dosen dan peserta, dan semua akun aktif sudah punya mata kuliah.</p>
            @else
                <ul class="tindak">
                    @foreach ($followUps as [$jumlah, $teks, $tautan])
                        <li><a href="{{ $tautan }}"><strong>{{ $jumlah }}</strong> <span>{{ $teks }}</span></a></li>
                    @endforeach
                </ul>
            @endif
        </section>

        <nav class="tab-laporan bukan-cetak" aria-label="Jenis laporan">
            @foreach ($types as $jenis => $nama)
                <a href="{{ route('admin.reports.index', ['jenis' => $jenis] + $saringan) }}"
                   @if ($jenis === $filter['jenis']) aria-current="page" @endif>{{ $nama }}</a>
            @endforeach
        </nav>

        <form action="{{ route('admin.reports.index') }}" method="GET" class="saringan mb-4 bukan-cetak">
            <input type="hidden" name="jenis" value="{{ $filter['jenis'] }}">
            <div>
                <label for="fakultas" class="form-label fw-semibold">Fakultas</label>
                <select id="fakultas" name="fakultas" class="form-select">
                    <option value="">Semua fakultas</option>
                    @foreach ($faculties as $faculty)
                        <option value="{{ $faculty->id }}" @selected($filter['fakultas']?->id === $faculty->id)>{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="semester" class="form-label fw-semibold">Semester</label>
                <select id="semester" name="semester" class="form-select">
                    <option value="">Semua semester</option>
                    @foreach (range(1, \App\Models\Course::MAX_SEMESTER) as $semester)
                        <option value="{{ $semester }}" @selected($filter['semester'] === $semester)>Semester {{ $semester }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-baris">Terapkan</button>
                @if ($saringan)
                    <a href="{{ route('admin.reports.index', ['jenis' => $filter['jenis']]) }}" class="btn btn-link btn-baris">Tampilkan semua</a>
                @endif
            </div>
        </form>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">{{ $judul }}</h2>
                <p class="text-body-secondary mb-0">
                    {{ $filter['fakultas']->name ?? 'Semua fakultas' }}, {{ $filter['semester'] ? 'semester '.$filter['semester'] : 'semua semester' }}<span class="kop-cetak">.
                    Dicetak {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
                </p>
            </div>
            @if ($report['rows']->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 bukan-cetak">
                    {{-- Dimunculkan oleh script di bawah karena mencetak butuh JavaScript --}}
                    <button type="button" class="btn btn-light border btn-baris" id="cetak" hidden>Cetak</button>
                    <a href="{{ route('admin.reports.export', ['jenis' => $filter['jenis']] + $saringan) }}"
                       class="btn btn-primary btn-baris fw-semibold">Unduh untuk Excel</a>
                </div>
            @endif
        </div>

        @if ($report['rows']->isEmpty())
            <div class="bg-white border rounded-3 p-4">
                <p class="text-body-secondary mb-0">Tidak ada data untuk saringan ini. Pilih fakultas atau semester lain, atau tekan <strong>Tampilkan semua</strong>.</p>
            </div>
        @else
            <div class="bg-white border rounded-3 overflow-hidden">
                <table class="table align-middle mb-0 tabel-laporan">
                    <thead>
                        <tr>
                            <th scope="col">{{ $report['name'] }}</th>
                            @foreach ($report['columns'] as $kolom)
                                <th scope="col" class="text-end">{{ $kolom }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report['rows'] as $baris)
                            <tr>
                                <th scope="row">
                                    {{ $baris['name'] }}
                                    <small>{{ $baris['note'] }}</small>
                                    @if ($baris['values'][0] === 0)
                                        <small class="kosong">Belum ada mata kuliah{{ $filter['semester'] ? ' semester '.$filter['semester'] : '' }}</small>
                                    @endif
                                </th>
                                @foreach ($baris['values'] as $i => $nilai)
                                    <td class="text-end" data-label="{{ $report['columns'][$i] }}">{{ $nilai }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    @if ($report['total'])
                        <tfoot>
                            <tr>
                                <th scope="row">Total</th>
                                @foreach ($report['total'] as $i => $nilai)
                                    <td class="text-end" data-label="{{ $report['columns'][$i] }}">{{ $nilai }}</td>
                                @endforeach
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
            @if ($report['total'])
                <p class="small text-body-secondary mt-3 mb-0">
                    Orang yang sama dihitung satu kali di baris Total, jadi angkanya bisa lebih kecil dari jumlah tiap baris.
                </p>
            @endif
        @endif
    @endif
</main>
@endsection

@push('scripts')
<script>
    const cetak = document.getElementById('cetak');
    if (cetak) {
        cetak.hidden = false;
        cetak.addEventListener('click', () => window.print());
    }
</script>
@endpush

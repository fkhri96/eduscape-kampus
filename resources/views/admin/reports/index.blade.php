@extends('layouts.dasbor')

@section('title', 'Laporan Akademik | EduSpace Campus')

@php
    $judul = $types[$filter['jenis']];
    $saringan = array_filter(['fakultas' => $filter['fakultas']?->id, 'semester' => $filter['semester']]);
@endphp

@section('isi')
<main class="halaman laporan">
    <x-kepala judul="Laporan Akademik" class="bukan-cetak"
              keterangan="Rekap mata kuliah, dosen, dan mahasiswa dari data yang tersimpan saat ini." />

    {{-- Kepala surat, hanya muncul di kertas --}}
    <div class="kop-cetak">
        <x-logo ukuran="56" />
        <p class="fw-bold mb-0">{{ config('kampus.nama') }}</p>
        <p class="mb-0">{{ config('kampus.alamat') }}</p>
    </div>

    <div class="garis-kop kop-cetak mb-4"></div>

    @if (!$hasCourses)
        <x-kosong judul="Belum ada yang bisa dilaporkan" ikon="bi-bar-chart">
            <p>Laporan dihitung dari mata kuliah, dosen pengampu, dan pesertanya. Buat mata kuliah pertama dulu.</p>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Tambah Mata Kuliah</a>
        </x-kosong>
    @else
        <section class="panel bukan-cetak mb-3" aria-labelledby="judul-tindak">
            <div class="panel-kepala"><h2 id="judul-tindak">Perlu dilengkapi</h2></div>
            <div class="panel-isi">
                @if ($followUps->isEmpty())
                    <p class="lengkap"><i class="ubin bi bi-check-lg" aria-hidden="true"></i>Semua mata kuliah sudah punya dosen dan peserta, dan semua akun aktif sudah punya mata kuliah.</p>
                @else
                    <ul class="tindak">
                        @foreach ($followUps as [$jumlah, $teks, $tautan])
                            <li><a href="{{ $tautan }}"><strong>{{ $jumlah }}</strong> <span>{{ $teks }}</span></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <div class="panel">
            <nav class="tab alat justify-content-start gap-2 bukan-cetak" aria-label="Jenis laporan">
                @foreach ($types as $jenis => $nama)
                    <a href="{{ route('admin.reports.index', ['jenis' => $jenis] + $saringan) }}"
                       @if ($jenis === $filter['jenis']) aria-current="page" @endif>{{ $nama }}</a>
                @endforeach
            </nav>

            <form action="{{ route('admin.reports.index') }}" method="GET" class="saringan bukan-cetak">
                <input type="hidden" name="jenis" value="{{ $filter['jenis'] }}">
                <div>
                    <label for="fakultas" class="form-label">Fakultas</label>
                    <select id="fakultas" name="fakultas" class="form-select">
                        <option value="">Semua fakultas</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}" @selected($filter['fakultas']?->id === $faculty->id)>{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="semester" class="form-label">Semester</label>
                    <select id="semester" name="semester" class="form-select">
                        <option value="">Semua semester</option>
                        @foreach (range(1, \App\Models\Course::MAX_SEMESTER) as $semester)
                            <option value="{{ $semester }}" @selected($filter['semester'] === $semester)>Semester {{ $semester }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-polos btn-baris">Terapkan</button>
                    @if ($saringan)
                        <a href="{{ route('admin.reports.index', ['jenis' => $filter['jenis']]) }}" class="btn btn-link btn-baris">Tampilkan semua</a>
                    @endif
                </div>
            </form>

            <div class="panel-kepala flex-wrap pb-3">
                <div>
                    <h2 class="mb-1">{{ $judul }}</h2>
                    <p class="text-body-secondary mb-0">
                        {{ $filter['fakultas']->name ?? 'Semua fakultas' }}, {{ $filter['semester'] ? 'semester '.$filter['semester'] : 'semua semester' }}<span class="kop-cetak">.
                        Dicetak {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
                    </p>
                </div>
                @if ($report['rows']->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 bukan-cetak">
                        {{-- Dimunculkan oleh script di bawah karena mencetak butuh JavaScript --}}
                        <button type="button" class="btn btn-polos btn-baris" id="cetak" hidden>Cetak</button>
                        <a href="{{ route('admin.reports.export', ['jenis' => $filter['jenis']] + $saringan) }}"
                           class="btn btn-primary text-white"><i class="bi bi-download" aria-hidden="true"></i>Unduh untuk Excel</a>
                    </div>
                @endif
            </div>

            @if ($report['rows']->isEmpty())
                <div class="panel-isi">
                    <p class="text-body-secondary mb-0">Tidak ada data untuk saringan ini. Pilih fakultas atau semester lain, atau tekan <strong>Tampilkan semua</strong>.</p>
                </div>
            @else
                <table class="table tabel tabel-laporan">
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
                @if ($report['total'])
                    <p class="panel-isi small text-body-secondary pt-3 mb-0">
                        Orang yang sama dihitung satu kali di baris Total, jadi angkanya bisa lebih kecil dari jumlah tiap baris.
                    </p>
                @endif
            @endif
        </div>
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

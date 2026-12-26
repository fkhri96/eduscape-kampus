@extends('layouts.dasbor')

@section('title', 'Nilai | EduSpace Campus')

@php
    use App\Models\Enrollment;
@endphp

@section('isi')
<main class="halaman">
    <x-kepala judul="Nilai" keterangan="Nilai akhir muncul setelah semua komponennya diisi dosen." />

    @if ($courses->isEmpty())
        <x-kosong judul="Belum ada mata kuliah" ikon="bi-clipboard-check">
            <p>Kamu belum didaftarkan ke mata kuliah mana pun. Hubungi admin kampus kalau seharusnya sudah ada.</p>
        </x-kosong>
    @else
        <div class="panel">
            <table class="table tabel tabel-susun tabel-nilai">
                <thead>
                    <tr>
                        <th scope="col">Mata kuliah</th>
                        @foreach (Enrollment::COMPONENTS as $nama)
                            <th scope="col">{{ $nama }}</th>
                        @endforeach
                        <th scope="col">Nilai akhir</th>
                        <th scope="col">Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        @php $total = $course->pivot->total($course); @endphp
                        <tr>
                            <td>
                                <div class="nama-data">
                                    <i class="ubin bi bi-journal-text" aria-hidden="true"></i>
                                    <div>
                                        <strong>{{ $course->name }}</strong>
                                        <small>{{ $course->code }}, {{ $course->credits }} SKS, {{ $course->lecturer?->name ?? 'dosen belum ditentukan' }}</small>
                                    </div>
                                </div>
                            </td>
                            @foreach (Enrollment::COMPONENTS as $key => $nama)
                                @php $nilai = $course->pivot->{"{$key}_score"}; @endphp
                                <td data-label="{{ $nama }} ({{ $course->{"{$key}_weight"} }}%)">
                                    @if ($nilai === null) <span class="kosong-nilai">Belum ada</span> @else {{ Enrollment::format($nilai) }} @endif
                                    <small class="kosong-nilai d-none d-xl-block">bobot {{ $course->{"{$key}_weight"} }}%</small>
                                </td>
                            @endforeach
                            <td data-label="Nilai akhir" class="hasil"><strong>{{ $total === null ? '-' : Enrollment::format($total) }}</strong></td>
                            <td data-label="Huruf" class="hasil"><strong>{{ $total === null ? '-' : Enrollment::letter($total) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</main>
@endsection

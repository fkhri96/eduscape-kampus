@extends('layouts.dasbor')

@section('title', $quiz->title . ' | EduSpace Campus')

@php
    use App\Models\Enrollment;
@endphp

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala :judul="$quiz->title" :keterangan="$course->name . ', batas ' . $quiz->due_text"
              :kembali="route('mahasiswa.work.index')" labelKembali="Tugas dan Kuis" />

    @if ($attempt)
        <section class="panel mb-3" aria-labelledby="judul-hasil">
            <div class="panel-kepala"><h2 id="judul-hasil">Hasil kuis</h2></div>
            <div class="panel-isi">
                <p class="small text-body-secondary mb-0">Dikumpulkan {{ $quiz->wib($attempt->submitted_at) }}</p>
                <div class="hasil-nilai">
                    <p>Nilai <strong>{{ Enrollment::format($attempt->score) }}</strong></p>
                    @unless ($quiz->isPastDue()) <p>Kunci jawaban bisa dilihat setelah {{ $quiz->due_text }}.</p> @endunless
                </div>
            </div>
        </section>
        @if ($quiz->isPastDue())
            <section class="panel" aria-labelledby="judul-bahas">
                <div class="panel-kepala"><h2 id="judul-bahas">Pembahasan</h2></div>
                @foreach ($quiz->questions as $question)
                    <div class="soal-baris">@include('quizzes._soal', ['nomor' => $loop->iteration, 'jawaban' => $attempt->answers ?? []])</div>
                @endforeach
            </section>
        @endif
    @elseif ($quiz->isPastDue())
        <x-kosong judul="Kuis sudah ditutup" ikon="bi-ui-radios"><p>Batas waktunya sudah lewat dan kamu tidak mengerjakannya. Hubungi dosenmu kalau ada kendala.</p></x-kosong>
    @else
        <section class="panel" aria-labelledby="judul-mulai">
            <div class="panel-kepala"><h2 id="judul-mulai">Sebelum mulai</h2></div>
            <div class="panel-isi">
                @if ($quiz->description) <p class="teks-panjang mb-3">{{ $quiz->description }}</p> @endif
                <ul class="aturan">
                    <li>{{ $quiz->questions->count() }} soal pilihan ganda, waktunya {{ $quiz->duration }} menit.</li>
                    <li>Hanya bisa dikerjakan satu kali. Waktu tetap berjalan walaupun halamannya ditutup.</li>
                    <li>Jawaban tersimpan otomatis, dan dikumpulkan sendiri saat waktunya habis.</li>
                    <li>Kuis ditutup {{ $quiz->due_text }}, walaupun waktumu belum habis.</li>
                </ul>
                <form action="{{ route('mahasiswa.quizzes.start', [$course, $quiz]) }}" method="POST" data-judul="Mulai kuis sekarang?" data-tombol="Ya, mulai" data-simbol="bi-stopwatch"
                      data-konfirmasi="Waktu {{ $quiz->duration }} menit langsung berjalan dan tidak bisa dihentikan.">
                    @csrf
                    <button type="submit" class="btn btn-primary">Mulai Kuis</button>
                </form>
            </div>
        </section>
    @endif
</main>
@endsection

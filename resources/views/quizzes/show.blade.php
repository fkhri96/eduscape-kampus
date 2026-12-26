@extends('layouts.dasbor')

@section('title', $quiz->title . ' | EduSpace Campus')

@php
    use App\Models\Enrollment;
@endphp

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala :judul="$quiz->title" :keterangan="$course->name . ', ' . $quiz->duration . ' menit, batas ' . $quiz->due_text"
              :kembali="route('dosen.courses.work.index', $course)" labelKembali="Tugas dan Kuis">
        <a href="{{ route('dosen.courses.quizzes.edit', [$course, $quiz]) }}" class="btn btn-polos btn-baris"><i class="bi bi-pencil" aria-hidden="true"></i>Edit Kuis</a>
        @if (! $quiz->is_published && $quiz->questions->isNotEmpty())
            <form action="{{ route('dosen.courses.quizzes.publish', [$course, $quiz]) }}" method="POST" data-judul="Terbitkan kuis ini?" data-tombol="Ya, terbitkan" data-simbol="bi-send"
                  data-konfirmasi="Mahasiswa langsung bisa mengerjakannya, dan soalnya tidak bisa diubah setelah ada yang mulai.">
                @csrf
                @method('PUT')
                <input type="hidden" name="publish" value="1">
                <button type="submit" class="btn btn-primary">Terbitkan Kuis</button>
            </form>
        @elseif ($quiz->is_published && $attempts->isEmpty())
            <form action="{{ route('dosen.courses.quizzes.publish', [$course, $quiz]) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="publish" value="0">
                <button type="submit" class="btn btn-polos btn-baris">Tarik Jadi Draf</button>
            </form>
        @endif
    </x-kepala>

    @if ($quiz->is_published)
        <section class="panel materi mb-3" aria-labelledby="judul-hasil">
            <div class="panel-kepala"><h2 id="judul-hasil">Hasil mahasiswa</h2></div>
            @if ($students->isEmpty())
                <p class="panel-isi text-body-secondary mb-0">Belum ada peserta di mata kuliah ini.</p>
            @else
                <ul class="panel-daftar">
                    @foreach ($students as $student)
                        @php $attempt = $attempts->get($student->id); @endphp
                        <li>
                            <x-avatar :nama="$student->name" />
                            <div class="teks">
                                <h3>{{ $student->name }}</h3>
                                <small>{{ $attempt?->submitted_at ? 'Dikumpulkan ' . $quiz->wib($attempt->submitted_at) : ($attempt ? 'Sedang mengerjakan' : ($quiz->isPastDue() ? 'Tidak mengerjakan' : 'Belum mengerjakan')) }}</small>
                            </div>
                            @if ($attempt?->submitted_at)
                                <span class="lencana lencana-hijau">Nilai {{ Enrollment::format($attempt->score) }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    <section class="panel mb-3" aria-labelledby="judul-soal">
        <div class="panel-kepala">
            <h2 id="judul-soal">Soal ({{ $quiz->questions->count() }})</h2>
            @unless ($quiz->is_published) <span class="lencana lencana-emas">Draf</span> @endunless
        </div>
        @forelse ($quiz->questions as $question)
            <div class="soal-baris">
                @include('quizzes._soal', ['nomor' => $loop->iteration])
                @unless ($quiz->is_published)
                    <div class="aksi">
                        <a href="{{ route('dosen.courses.quizzes.questions.edit', [$course, $quiz, $question]) }}" class="tombol-aksi" aria-label="Edit soal {{ $loop->iteration }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                        <x-hapus :action="route('dosen.courses.quizzes.questions.destroy', [$course, $quiz, $question])" jenis="soal" :nama="'soal ' . $loop->iteration"
                                 :akibat="'Soal nomor ' . $loop->iteration . ' akan dihapus dari kuis ini.'" />
                    </div>
                @endunless
            </div>
        @empty
            <p class="panel-isi text-body-secondary mb-0">Belum ada soal. Tambahkan di bawah, lalu terbitkan kuisnya.</p>
        @endforelse
    </section>

    @unless ($quiz->is_published)
        <form action="{{ route('dosen.courses.quizzes.questions.store', [$course, $quiz]) }}" method="POST" class="panel formulir" id="tambah-soal">
            <x-bagian judul="Tambah soal" ikon="bi-plus-lg" keterangan="Semua soal bernilai sama. Totalnya otomatis jadi skala 0 sampai 100.">
                @include('quizzes._soal-form', ['question' => new \App\Models\Question()])
            </x-bagian>
            <div class="formulir-kaki"><button type="submit" class="btn btn-primary">Tambah Soal</button></div>
        </form>
    @endunless
</main>
@endsection

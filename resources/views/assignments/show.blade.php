@extends('layouts.dasbor')

@section('title', $assignment->title . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala :judul="$assignment->title" :keterangan="$course->name . ', batas ' . $assignment->due_text"
              :kembali="route('dosen.courses.work.index', $course)" labelKembali="Tugas dan Kuis">
        <a href="{{ route('dosen.courses.assignments.edit', [$course, $assignment]) }}" class="btn btn-polos btn-baris"><i class="bi bi-pencil" aria-hidden="true"></i>Edit Tugas</a>
    </x-kepala>

    @include('assignments._isi')

    @if ($students->isEmpty())
        <x-kosong judul="Belum ada peserta" ikon="bi-people">
            <p>Pengumpulan tampil di sini setelah admin menambahkan mahasiswa ke mata kuliah ini.</p>
        </x-kosong>
    @else
        <form action="{{ route('dosen.courses.assignments.grade', [$course, $assignment]) }}" method="POST" class="panel materi">
            @csrf
            @method('PUT')
            <div class="panel-kepala"><h2>Pengumpulan</h2><span>{{ $students->filter(fn ($student) => $submissions->has($student->id))->count() }} dari {{ $students->count() }}</span></div>
            <ul class="panel-daftar">
                @foreach ($students as $student)
                    @php $submission = $submissions->get($student->id); @endphp
                    <li>
                        <x-avatar :nama="$student->name" />
                        <div class="teks">
                            <h3>{{ $student->name }}</h3>
                            @if (! $submission)
                                <small>{{ $assignment->isPastDue() ? 'Tidak mengumpulkan sampai batas waktu' : 'Belum mengumpulkan' }}</small>
                            @else
                                <small>{{ \App\Models\Assignment::wib($submission->submitted_at) }}{{ $submission->summary ? ", {$submission->summary}" : '' }}</small>
                                @if ($submission->isLate($assignment)) <span class="lencana lencana-emas mt-1">Terlambat</span> @endif
                                @if ($submission->note) <p>{{ $submission->note }}</p> @endif
                                <div class="nilai-tugas">
                                    <div>
                                        <label for="nilai-{{ $submission->id }}" class="form-label">Nilai<span class="visually-hidden"> {{ $student->name }}</span></label>
                                        <input type="number" id="nilai-{{ $submission->id }}" name="scores[{{ $submission->id }}]" min="0" max="100" step="0.01"
                                               class="form-control @error("scores.{$submission->id}") is-invalid @enderror" value="{{ old("scores.{$submission->id}", $submission->score) }}">
                                        @error("scores.{$submission->id}") <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div>
                                        <label for="catatan-{{ $submission->id }}" class="form-label">Catatan<span class="visually-hidden"> untuk {{ $student->name }}</span> <span class="fw-normal">(boleh kosong)</span></label>
                                        <input type="text" id="catatan-{{ $submission->id }}" name="feedback[{{ $submission->id }}]" maxlength="1000"
                                               class="form-control @error("feedback.{$submission->id}") is-invalid @enderror" value="{{ old("feedback.{$submission->id}", $submission->feedback) }}">
                                        @error("feedback.{$submission->id}") <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if ($submission && ($submission->file_path || $submission->link))
                            <div class="aksi">
                                <x-tombol-berkas :pemilik="$submission" :alamat="route('submissions.file', $submission)" :nama="$student->name" />
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
            @if ($submissions->isNotEmpty())
                <div class="formulir-kaki align-items-center">
                    <p class="me-auto mb-0 small text-body-secondary">Setelah dinilai, mahasiswa tidak bisa mengganti tugasnya. Kosongkan nilainya untuk membukanya lagi.</p>
                    <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                </div>
            @endif
        </form>
    @endif
</main>
@endsection

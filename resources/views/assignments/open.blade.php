@extends('layouts.dasbor')

@section('title', $assignment->title . ' | EduSpace Campus')

@php
    use App\Models\Enrollment;
@endphp

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala :judul="$assignment->title" :keterangan="$course->name . ', batas ' . $assignment->due_text"
              :kembali="route('mahasiswa.work.index')" labelKembali="Tugas dan Kuis" />

    @include('assignments._isi')

    @if ($submission->exists)
        <section class="panel mb-3" aria-labelledby="judul-kiriman">
            <div class="panel-kepala">
                <h2 id="judul-kiriman">Yang kamu kumpulkan</h2>
                <span class="lencana {{ $submission->isLate($assignment) ? 'lencana-emas' : 'lencana-hijau' }}">{{ $submission->isLate($assignment) ? 'Terlambat' : 'Tepat waktu' }}</span>
            </div>
            <div class="panel-isi">
                <p class="small text-body-secondary mb-2">{{ \App\Models\Assignment::wib($submission->submitted_at) }}{{ $submission->file_path ? ", {$submission->file_name}" : '' }}</p>
                @if ($submission->note) <p class="teks-panjang">{{ $submission->note }}</p> @endif
                <div class="aksi justify-content-start mt-3">
                    <x-tombol-berkas :pemilik="$submission" :alamat="route('submissions.file', $submission)" nama="yang kamu kumpulkan" />
                </div>
                @if ($submission->score !== null)
                    <div class="hasil-nilai">
                        <p>Nilai <strong>{{ Enrollment::format($submission->score) }}</strong></p>
                        @if ($submission->feedback) <p class="teks-panjang">Catatan dosen: {{ $submission->feedback }}</p> @endif
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($submission->score === null)
        <form action="{{ route('mahasiswa.assignments.submit', [$course, $assignment]) }}" method="POST" enctype="multipart/form-data"
              class="panel formulir" data-memuat="Mengumpulkan tugas">
            @csrf
            @method('PUT')
            <x-bagian :judul="$submission->exists ? 'Ganti kiriman' : 'Kumpulkan tugas'" ikon="bi-upload"
                      :keterangan="$assignment->isPastDue() ? 'Batas waktunya sudah lewat. Kirimanmu akan ditandai terlambat.' : 'Isi tulisan, file, tautan, atau gabungannya. Masih bisa diganti sampai dinilai.'">
                <div class="col-12">
                    <label for="note" class="form-label">Tulisan <span class="fw-normal">(boleh kosong)</span></label>
                    <textarea id="note" name="note" rows="5" maxlength="10000"  class="form-control @error('note') is-invalid @enderror"
                              @error('note') aria-invalid="true" aria-describedby="note-error" @enderror>{{ old('note', $submission->note) }}</textarea>
                    @error('note') <div id="note-error" class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <x-lampiran :pemilik="$submission" />
            </x-bagian>
            <div class="formulir-kaki">
                <button type="submit" class="btn btn-primary">{{ $submission->exists ? 'Kirim Ulang' : 'Kumpulkan Tugas' }}</button>
            </div>
        </form>
    @endif
</main>
@endsection

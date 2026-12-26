@extends('layouts.app')

@section('title', $course->name . ' | EduSpace Campus')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('admin.courses.index') }}" class="btn btn-light border btn-baris mb-4">Kembali ke daftar mata kuliah</a>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div class="text-break">
            <h1 class="h3 fw-bold mb-1">{{ $course->name }}</h1>
            <p class="text-body-secondary mb-0">Kode mata kuliah: <strong>{{ $course->code }}</strong></p>
        </div>
        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-outline-secondary btn-baris">Edit Mata Kuliah</a>
    </div>

    <div class="garis-kop mb-4"></div>

    @include('courses._info', ['tampilDosen' => true])

    <div class="row g-4">
        <section class="col-lg-7">
            <h2 class="h5 fw-bold mb-3">Peserta</h2>
            @if ($course->students->isEmpty())
                <div class="bg-white border rounded-3 p-4">
                    <p class="text-body-secondary mb-0">Belum ada peserta. Centang mahasiswa di daftar <strong>Tambah peserta</strong>, lalu simpan.</p>
                </div>
            @else
                <ul class="daftar-orang bg-white border rounded-3">
                    @foreach ($course->students as $student)
                        <li>
                            <div class="text-break">
                                <span class="fw-semibold">{{ $student->name }}</span>
                                <div class="small text-body-secondary">{{ $student->nim ?? $student->email }}</div>
                            </div>
                            <form action="{{ route('admin.courses.students.destroy', [$course, $student]) }}" method="POST"
                                  data-konfirmasi="{{ $student->name }} tidak lagi terdaftar di {{ $course->name }}. Akunnya tetap ada."
                                  data-judul="Keluarkan peserta ini?" data-tombol="Ya, keluarkan" data-bahaya>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-baris"
                                        aria-label="Keluarkan {{ $student->name }}">Keluarkan</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="col-lg-5">
            <h2 class="h5 fw-bold mb-3">Tambah peserta</h2>
            @if ($available->isEmpty())
                <div class="bg-white border rounded-3 p-4">
                    <p class="text-body-secondary mb-0">
                        {{ $course->students->isEmpty()
                            ? 'Belum ada akun mahasiswa yang aktif. Buat dulu di Manajemen Pengguna.'
                            : 'Semua mahasiswa aktif sudah menjadi peserta.' }}
                    </p>
                </div>
            @else
                <form action="{{ route('admin.courses.students.store', $course) }}" method="POST" class="bg-white border rounded-3 p-3 p-md-4">
                    @csrf
                    @if ($errors->any())
                        <div class="pesan pesan-gagal" role="alert">{{ $errors->first() }}</div>
                    @endif

                    {{-- Dimunculkan oleh script di bawah, supaya tidak jadi kolom mati tanpa JavaScript --}}
                    <div class="mb-3" id="kolom-cari" hidden>
                        <label for="cari-mahasiswa" class="form-label fw-semibold">Cari mahasiswa</label>
                        <input type="search" id="cari-mahasiswa" class="form-control" placeholder="Nama, NIM, atau email" autocomplete="off">
                    </div>

                    <fieldset>
                        <legend class="visually-hidden">Pilih mahasiswa</legend>
                        <div class="pilih-orang" id="pilihan">
                            @foreach ($available as $student)
                                <label>
                                    <input type="checkbox" class="form-check-input" name="students[]" value="{{ $student->id }}"
                                           @checked(in_array($student->id, old('students', [])))>
                                    <span class="text-break">{{ $student->name }}
                                        <small class="d-block text-body-secondary">{{ $student->nim ?? $student->email }}</small></span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-body-secondary small mb-0 mt-2" id="kosong" hidden>Tidak ada mahasiswa yang cocok.</p>
                    </fieldset>

                    <button type="submit" class="btn btn-primary fw-semibold w-100 mt-3">Tambahkan yang Dicentang</button>
                </form>
            @endif
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
    // Kolom cari baru berguna kalau daftarnya panjang
    const pilihan = [...document.querySelectorAll('#pilihan label')];
    if (pilihan.length > 6) {
        const cari = document.getElementById('cari-mahasiswa');
        document.getElementById('kolom-cari').hidden = false;
        cari.addEventListener('input', () => {
            const kata = cari.value.trim().toLowerCase();
            pilihan.forEach((baris) => { baris.hidden = !baris.textContent.toLowerCase().includes(kata); });
            document.getElementById('kosong').hidden = pilihan.some((baris) => !baris.hidden);
        });
        // Enter di kolom cari jangan sampai mengirim formulir
        cari.addEventListener('keydown', (event) => { if (event.key === 'Enter') event.preventDefault(); });
    }
</script>
@endpush

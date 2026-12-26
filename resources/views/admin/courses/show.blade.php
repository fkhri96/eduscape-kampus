@extends('layouts.dasbor')

@section('title', $course->name . ' | EduSpace Campus')

@section('isi')
<main class="halaman">
    <x-kepala :judul="$course->name" :keterangan="'Kode ' . $course->code"
              :kembali="route('admin.courses.index')" labelKembali="Mata Kuliah">
        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-polos btn-baris"><i class="bi bi-pencil" aria-hidden="true"></i>Edit Mata Kuliah</a>
    </x-kepala>

    @include('courses._info', ['tampilDosen' => true])

    @include('admin.courses._jadwal')

    <div class="row g-3">
        <section class="col-xl-7" aria-labelledby="judul-peserta">
            <div class="panel">
                <div class="panel-kepala">
                    <h2 id="judul-peserta">Peserta</h2>
                    <span class="lencana">{{ $course->students->count() }} mahasiswa</span>
                </div>
                @if ($course->students->isEmpty())
                    <p class="panel-isi text-body-secondary mb-0">Belum ada peserta. Centang mahasiswa di daftar <strong>Tambah peserta</strong>, lalu simpan.</p>
                @else
                    <ul class="panel-daftar">
                        @foreach ($course->students as $student)
                            @include('courses._judul-prodi', ['daftar' => $course->students])
                            <li>
                                <x-avatar :pengguna="$student" />
                                <div class="teks">{{ $student->name }}<small>{{ $student->nim ?? $student->email }}</small></div>
                                <form action="{{ route('admin.courses.students.destroy', [$course, $student]) }}" method="POST"
                                      data-konfirmasi="{{ $student->name }} tidak lagi terdaftar di {{ $course->name }} dan nilainya di sini ikut terhapus. Akunnya tetap ada."
                                      data-judul="Keluarkan peserta ini?" data-tombol="Ya, keluarkan" data-simbol="bi-person-dash" data-bahaya>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol-aksi tombol-hapus"
                                            aria-label="Keluarkan {{ $student->name }}">Keluarkan</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section class="col-xl-5" aria-labelledby="judul-tambah">
            <div class="panel">
                <div class="panel-kepala"><h2 id="judul-tambah">Tambah peserta</h2></div>
                @if ($available->isEmpty())
                    <p class="panel-isi text-body-secondary mb-0">
                        {{ $course->students->isEmpty()
                            ? 'Belum ada akun mahasiswa yang aktif. Buat dulu di Manajemen Pengguna.'
                            : 'Semua mahasiswa aktif sudah menjadi peserta.' }}
                    </p>
                @else
                    <form action="{{ route('admin.courses.students.store', $course) }}" method="POST" class="panel-isi">
                        @csrf
                        @if ($errors->any())
                            <div class="pesan pesan-gagal" role="alert">{{ $errors->first() }}</div>
                        @endif

                        {{-- Dimunculkan oleh script di bawah, supaya tidak jadi kolom mati tanpa JavaScript --}}
                        <div class="mb-3" id="kolom-cari" hidden>
                            <label for="cari-mahasiswa" class="form-label">Cari mahasiswa</label>
                            <input type="search" id="cari-mahasiswa" class="form-control" placeholder="Nama, NIM, atau prodi" autocomplete="off">
                        </div>

                        <fieldset>
                            <legend class="visually-hidden">Pilih mahasiswa</legend>
                            <div class="pilih-orang" id="pilihan">
                                @foreach ($available as $namaProdi => $daftar)
                                    <fieldset data-prodi="{{ $namaProdi }}">
                                        <legend>{{ $namaProdi }} <span>{{ $daftar->count() }} mahasiswa</span></legend>
                                        @foreach ($daftar as $student)
                                            <label>
                                                <input type="checkbox" class="form-check-input" name="students[]" value="{{ $student->id }}"
                                                       @checked(in_array($student->id, old('students', [])))>
                                                <span class="text-break">{{ $student->name }}
                                                    <small class="d-block text-body-secondary">{{ $student->nim ?? $student->email }}</small></span>
                                            </label>
                                        @endforeach
                                    </fieldset>
                                @endforeach
                            </div>
                            <p class="text-body-secondary small mb-0 mt-2" id="kosong" hidden>Tidak ada mahasiswa yang cocok.</p>
                        </fieldset>

                        <button type="submit" class="btn btn-primary w-100 mt-3">Tambahkan yang Dicentang</button>
                    </form>
                @endif
            </div>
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
            pilihan.forEach((baris) => {
                const isi = `${baris.textContent} ${baris.closest('[data-prodi]').dataset.prodi}`;
                baris.hidden = !isi.toLowerCase().includes(kata);
            });
            document.querySelectorAll('[data-prodi]').forEach((prodi) => { prodi.hidden = !prodi.querySelector('label:not([hidden])'); });
            document.getElementById('kosong').hidden = pilihan.some((baris) => !baris.hidden);
        });
        // Enter di kolom cari jangan sampai mengirim formulir
        cari.addEventListener('keydown', (event) => { if (event.key === 'Enter') event.preventDefault(); });
    }
</script>
@endpush

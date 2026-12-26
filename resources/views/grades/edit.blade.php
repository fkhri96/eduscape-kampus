@extends('layouts.dasbor')

@section('title', 'Penilaian ' . $course->name . ' | EduSpace Campus')

@php
    use App\Models\Enrollment;
@endphp

@section('isi')
<main class="halaman">
    <x-kepala :judul="$course->name" :keterangan="'Kode ' . $course->code"
              :kembali="route('dosen.grades.index')" labelKembali="Penilaian Mahasiswa" />

    @include('courses._tab')

    @if ($course->students->isEmpty())
        <x-kosong judul="Belum ada peserta" ikon="bi-people">
            <p>Nilai bisa diisi setelah admin menambahkan mahasiswa ke mata kuliah ini.</p>
        </x-kosong>
    @else
        <form action="{{ route('dosen.courses.grades.update', $course) }}" method="POST" class="panel" id="form-nilai"
              data-huruf="{{ json_encode(Enrollment::LETTERS) }}">
            @csrf
            @method('PUT')

            <div class="panel-kepala"><h2 id="judul-bobot">Bobot nilai</h2></div>
            <div class="bobot" role="group" aria-labelledby="judul-bobot">
                @foreach (Enrollment::COMPONENTS as $key => $nama)
                    <div>
                        <label for="bobot-{{ $key }}" class="form-label">{{ $nama }} (%)</label>
                        <input type="number" id="bobot-{{ $key }}" name="weights[{{ $key }}]" data-bobot="{{ $key }}" min="0" max="100" required
                               class="form-control @if ($errors->has('weights') || $errors->has("weights.{$key}")) is-invalid @endif"
                               value="{{ old("weights.{$key}", $course->{"{$key}_weight"}) }}" aria-describedby="bobot-bantuan">
                    </div>
                @endforeach
                <p id="bobot-bantuan">
                    @if ($errors->has('weights') || $errors->has('weights.*'))
                        <strong class="text-danger">{{ $errors->first('weights') ?: $errors->first('weights.*') }}</strong><br>
                    @endif
                    Jumlahnya harus 100%, sekarang <strong id="jumlah-bobot">{{ collect(Enrollment::COMPONENTS)->keys()->sum(fn ($key) => $course->{"{$key}_weight"}) }}%</strong>.<br>
                    A mulai 85, B mulai 70, C mulai 55, D mulai 40, di bawahnya E.
                </p>
            </div>

            <table class="table tabel tabel-susun tabel-nilai">
                <thead>
                    <tr>
                        <th scope="col">Mahasiswa</th>
                        @foreach (Enrollment::COMPONENTS as $nama)
                            <th scope="col">{{ $nama }}</th>
                        @endforeach
                        <th scope="col">Nilai akhir</th>
                        <th scope="col">Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($course->students as $student)
                        @include('courses._judul-prodi', ['daftar' => $course->students, 'kolom' => 6])
                        @php $total = $student->pivot->total($course); @endphp
                        <tr>
                            <td>
                                <div class="nama-data">
                                    <x-avatar :pengguna="$student" />
                                    <div><strong>{{ $student->name }}</strong><small>{{ $student->nim ?? $student->email }}</small></div>
                                </div>
                            </td>
                            @foreach (Enrollment::COMPONENTS as $key => $nama)
                                @php $kolom = "scores.{$student->id}.{$key}"; @endphp
                                <td data-label="{{ $nama }}">
                                    <input type="number" name="scores[{{ $student->id }}][{{ $key }}]" data-nilai="{{ $key }}" min="0" max="100" step="0.01"
                                           class="form-control isi-nilai @error($kolom) is-invalid @enderror"
                                           value="{{ old($kolom, $student->pivot->{"{$key}_score"}) }}"
                                           aria-label="{{ $nama }} {{ $student->name }}" @error($kolom) aria-invalid="true" @enderror>
                                    @error($kolom) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </td>
                            @endforeach
                            <td data-label="Nilai akhir" class="hasil"><strong data-akhir>{{ $total === null ? '-' : Enrollment::format($total) }}</strong></td>
                            <td data-label="Huruf" class="hasil"><strong data-huruf-akhir>{{ $total === null ? '-' : Enrollment::letter($total) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="formulir-kaki align-items-center">
                <p class="me-auto mb-0 small text-body-secondary">Nilai yang disimpan langsung terlihat oleh mahasiswanya. Kosongkan kalau belum dinilai.</p>
                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
            </div>
        </form>
    @endif
</main>
@endsection

@push('scripts')
<script>
    // Nilai akhir ikut berubah selagi dosen mengetik. Hitungan resminya tetap di Enrollment::total().
    (() => {
        const form = document.getElementById('form-nilai');
        if (!form) return;
        const huruf = Object.entries(JSON.parse(form.dataset.huruf));
        const bobot = [...form.querySelectorAll('[data-bobot]')];
        let berubah = false;

        const hitung = () => {
            const jumlah = bobot.reduce((total, isian) => total + Number(isian.value), 0);
            document.getElementById('jumlah-bobot').textContent = `${jumlah}%`;
            bobot[0].setCustomValidity(jumlah === 100 ? '' : `Jumlah bobot harus 100%, sekarang ${jumlah}%.`);

            form.querySelectorAll('tbody tr:not(.baris-prodi)').forEach((baris) => {
                let total = 0;
                const lengkap = bobot.every((isian) => {
                    const nilai = baris.querySelector(`[data-nilai="${isian.dataset.bobot}"]`).value;
                    total += Number(isian.value) * Number(nilai);
                    return nilai !== '' || Number(isian.value) === 0;
                });
                total = Math.round(total) / 100;
                const tampil = jumlah === 100 && lengkap;
                baris.querySelector('[data-akhir]').textContent = tampil ? String(total).replace('.', ',') : '-';
                baris.querySelector('[data-huruf-akhir]').textContent = tampil ? (huruf.find(([, batas]) => total >= batas) ?? ['E'])[0] : '-';
            });
        };

        form.addEventListener('input', () => { berubah = true; hitung(); });
        form.addEventListener('submit', () => { berubah = false; });
        // Nilai yang belum disimpan tidak hilang begitu saja saat pindah halaman
        window.addEventListener('beforeunload', (event) => { if (berubah) event.preventDefault(); });
        hitung();
    })();
</script>
@endpush

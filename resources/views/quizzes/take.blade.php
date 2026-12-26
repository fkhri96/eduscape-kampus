@extends('layouts.dasbor')

@section('title', $quiz->title . ' | EduSpace Campus')

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala :judul="$quiz->title" :keterangan="$course->name" />

    <form action="{{ route('mahasiswa.quizzes.finish', [$course, $quiz]) }}" method="POST" id="kuis" data-simpan="{{ route('mahasiswa.quizzes.save', [$course, $quiz]) }}"
          data-sisa="{{ max(0, now()->diffInSeconds($attempt->ends_at, false)) }}" data-judul="Kumpulkan jawaban?" data-tombol="Ya, kumpulkan" data-simbol="bi-send"
          data-konfirmasi="Setelah dikumpulkan, jawaban tidak bisa diubah lagi.">
        @csrf
        <div class="waktu-kuis gelap">
            <p>Sisa waktu <strong id="sisa" role="timer">{{ $quiz->wib($attempt->ends_at) }}</strong></p>
            <p id="terjawab"></p>
            <p id="simpanan" role="status">Jawaban tersimpan otomatis</p>
        </div>
        <p class="visually-hidden" role="status" id="kabar-waktu"></p>

        @foreach ($quiz->questions as $question)
            <fieldset class="panel soal-kuis">
                <legend><span>{{ $loop->iteration }}.</span> {{ $question->body }}</legend>
                @foreach ($question->options as $i => $pilihan)
                    <label><input type="radio" name="answers[{{ $question->id }}]" value="{{ $i }}" class="form-check-input"
                                  @checked(($attempt->answers[$question->id] ?? null) === $i)><span>{{ $pilihan }}</span></label>
                @endforeach
            </fieldset>
        @endforeach
        <div class="d-flex justify-content-end"><button type="submit" class="btn btn-primary">Kumpulkan Jawaban</button></div>
    </form>
</main>
@endsection

@push('scripts')
<script>
    (() => {
        const form = document.getElementById('kuis');
        const tampil = (id, teks) => { document.getElementById(id).textContent = teks; };
        const habis = Date.now() + Number(form.dataset.sisa) * 1000;
        const jumlah = form.querySelectorAll('fieldset').length;
        const isi = () => form.querySelectorAll('input[type=radio]:checked').length;
        const kabar = new Map([[300, 'Sisa waktu 5 menit.'], [60, 'Sisa waktu 1 menit.']]);
        let antrean = Promise.resolve();
        let ulang;

        // Simpan satu per satu, supaya jawaban lama tidak menimpa yang baru
        const simpan = () => {
            clearTimeout(ulang);
            tampil('simpanan', 'Menyimpan jawaban');
            antrean = antrean.then(async () => {
                const data = new FormData(form);
                data.append('_method', 'PUT');
                try {
                    const jawab = await fetch(form.dataset.simpan, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
                    if (jawab.status === 409) { location.reload(); return; }
                    if (!jawab.ok) throw new Error(jawab.status);
                    tampil('simpanan', 'Jawaban tersimpan');
                } catch {
                    tampil('simpanan', 'Belum tersimpan, dicoba lagi');
                    clearTimeout(ulang);
                    ulang = setTimeout(simpan, 5000);
                }
            });
        };
        const hitung = () => tampil('terjawab', `${isi()} dari ${jumlah} soal dijawab`);
        form.addEventListener('change', () => { hitung(); simpan(); });
        hitung();

        const detak = () => {
            const sisa = Math.max(0, Math.ceil((habis - Date.now()) / 1000));
            const dua = (angka) => String(angka).padStart(2, '0');
            const jam = Math.floor(sisa / 3600);
            tampil('sisa', `${jam ? `${jam}:` : ''}${dua(Math.floor(sisa / 60) % 60)}:${dua(sisa % 60)}`);
            kabar.forEach((teks, batas) => {
                if (sisa > batas) return;
                kabar.delete(batas);
                if (sisa > batas - 5) tampil('kabar-waktu', teks);
            });
            if (sisa === 0) {
                clearInterval(jamKuis);
                form.submit();
            }
        };
        const jamKuis = setInterval(detak, 500);
        detak();
    })();
</script>
@endpush

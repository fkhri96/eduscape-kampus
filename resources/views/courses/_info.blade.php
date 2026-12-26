{{-- Ringkasan mata kuliah, dipakai halaman admin, dosen, dan mahasiswa --}}
<dl class="info-matkul">
    <div><dt>Program studi</dt><dd>{{ $course->studyProgram->degree }} {{ $course->studyProgram->name }}</dd></div>
    @isset($tampilDosen)
        <div><dt>Dosen pengampu</dt><dd>{{ $course->lecturer?->name ?? 'Belum ditentukan' }}</dd></div>
    @endisset
    <div><dt>SKS</dt><dd>{{ $course->credits }}</dd></div>
    <div><dt>Semester</dt><dd>{{ $course->semester }}</dd></div>
    <div><dt>Peserta</dt><dd>{{ $course->students_count ?? $course->students->count() }}</dd></div>
</dl>

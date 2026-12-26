{{-- Pindah antara materi, tugas, peserta, dan penilaian di satu mata kuliah dosen. Butuh materials_count dan students_count. --}}
<nav class="tab tab-matkul" aria-label="Isi mata kuliah">
    <a href="{{ route('dosen.courses.materials.index', $course) }}" @if (request()->routeIs('dosen.courses.materials.*')) aria-current="page" @endif>
        Materi <span>{{ $course->materials_count }}</span></a>
    <a href="{{ route('dosen.courses.work.index', $course) }}" @if (request()->routeIs('dosen.courses.work.*')) aria-current="page" @endif>
        Tugas &amp; Kuis</a>
    <a href="{{ route('dosen.courses.show', $course) }}" @if (request()->routeIs('dosen.courses.show')) aria-current="page" @endif>
        Peserta <span>{{ $course->students_count ?? $course->students->count() }}</span></a>
    <a href="{{ route('dosen.courses.grades.edit', $course) }}" @if (request()->routeIs('dosen.courses.grades.*')) aria-current="page" @endif>
        Penilaian</a>
</nav>

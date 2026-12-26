{{-- Judul prodi di atas mahasiswa pertamanya, hanya kalau pesertanya lebih dari satu prodi. Dipakai di dalam @foreach peserta. --}}
@if ($daftar->first()->study_program_id !== $daftar->last()->study_program_id
    && ($loop->first || $daftar[$loop->index - 1]->study_program_id !== $student->study_program_id))
    @isset($kolom)
        <tr class="baris-prodi"><th colspan="{{ $kolom }}" scope="colgroup">{{ $student->program_label }}</th></tr>
    @else
        <li class="baris-prodi"><h3>{{ $student->program_label }}</h3><span>{{ $daftar->where('study_program_id', $student->study_program_id)->count() }} mahasiswa</span></li>
    @endisset
@endif

{{-- Satu materi di daftar. $kelola menampilkan tombol dosen, $tampilMatkul menyebut mata kuliahnya. --}}
<li>
    <i class="ubin bi {{ $material->icon }}" aria-hidden="true"></i>
    <div class="teks">
        <h3>{{ $material->title }}</h3>
        @isset($tampilMatkul)
            <small><a href="{{ route('mahasiswa.courses.show', $material->course) }}">{{ $material->course->name }}</a>, pertemuan {{ $material->meeting }}</small>
        @endisset
        @if ($material->description)
            <p>{{ $material->description }}</p>
        @endif
        <small>{{ $material->summary }}, ditambahkan {{ $material->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y') }}</small>
    </div>
    <div class="aksi">
        @if ($material->file_path)
            <a href="{{ route('materials.file', $material) }}" class="tombol-aksi"
               @if ($material->viewable_as) target="_blank" rel="noopener" @endif
               aria-label="{{ $material->viewable_as ? 'Buka' : 'Unduh' }} file {{ $material->title }}"><i
               class="bi {{ $material->viewable_as ? 'bi-eye' : 'bi-download' }}" aria-hidden="true"></i>{{ $material->viewable_as ? 'Buka' : 'Unduh' }}</a>
        @endif
        @if ($material->link)
            <a href="{{ $material->link }}" class="tombol-aksi" target="_blank" rel="noopener noreferrer"
               aria-label="Buka tautan {{ $material->title }}"><i class="bi bi-link-45deg" aria-hidden="true"></i>Buka tautan</a>
        @endif
        @isset($kelola)
            <a href="{{ route('dosen.courses.materials.edit', [$course, $material]) }}" class="tombol-aksi"
               aria-label="Edit {{ $material->title }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
            @include('materials._hapus')
        @endisset
    </div>
</li>

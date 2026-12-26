{{-- Petunjuk dan lampiran tugas --}}
<section class="panel mb-3" aria-labelledby="judul-petunjuk">
    <div class="panel-kepala"><h2 id="judul-petunjuk">Petunjuk</h2></div>
    <div class="panel-isi">
        <p class="teks-panjang">{{ $assignment->description }}</p>
        @if ($assignment->file_path || $assignment->link)
            <div class="aksi justify-content-start mt-3">
                <x-tombol-berkas :pemilik="$assignment" :alamat="route('assignments.file', $assignment)" :nama="$assignment->title" />
            </div>
        @endif
    </div>
</section>

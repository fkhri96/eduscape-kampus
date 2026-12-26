@csrf

<x-bagian judul="Keterangan" ikon="bi-card-text" keterangan="Materi dikelompokkan per pertemuan supaya mudah dicari mahasiswa.">
    <div class="col-12">
        <label for="title" class="form-label">Judul</label>
        <input type="text" id="title" name="title" maxlength="255" required
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $material->title) }}" placeholder="Contoh: Pengenalan HTML"
               @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <div id="title-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6">
        <label for="meeting" class="form-label">Pertemuan</label>
        <select id="meeting" name="meeting" required class="form-select @error('meeting') is-invalid @enderror"
                @error('meeting') aria-invalid="true" aria-describedby="meeting-error" @enderror>
            <option value="">Pilih pertemuan</option>
            @foreach (range(1, \App\Models\Material::MAX_MEETING) as $nomor)
                <option value="{{ $nomor }}" @selected(old('meeting', $material->meeting) == $nomor)>Pertemuan {{ $nomor }}</option>
            @endforeach
        </select>
        @error('meeting') <div id="meeting-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Penjelasan <span class="fw-normal">(boleh kosong)</span></label>
        <textarea id="description" name="description" rows="3" maxlength="2000"
                  class="form-control @error('description') is-invalid @enderror"
                  @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $material->description) }}</textarea>
        @error('description') <div id="description-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

<x-bagian judul="Isi materi" ikon="bi-paperclip" keterangan="Isi file, tautan, atau keduanya. Untuk video, pakai tautan.">
    @if ($material->file_path)
        <div class="col-12">
            <div class="file-kini">
                <i class="ubin bi {{ $material->icon }}" aria-hidden="true"></i>
                <div>
                    <strong>{{ $material->file_name }}</strong>
                    <label class="form-check">
                        <input type="checkbox" name="remove_file" value="1" class="form-check-input" @checked(old('remove_file'))>
                        Hapus file ini
                    </label>
                </div>
            </div>
        </div>
    @endif
    <div class="col-12">
        <label for="file" class="form-label">{{ $material->file_path ? 'Ganti file' : 'File' }}</label>
        <input type="file" id="file" name="file" data-maks="{{ \App\Models\Material::MAX_MB }}"
               accept="{{ collect(\App\Models\Material::FILE_TYPES)->keys()->map(fn ($jenis) => '.' . $jenis)->implode(',') }}"
               class="form-control @error('file') is-invalid @enderror"
               aria-describedby="file-bantuan @error('file') file-error @enderror" @error('file') aria-invalid="true" @enderror>
        <div id="file-bantuan" class="form-text">
            PDF, Word, PowerPoint, Excel, ZIP, JPG, atau PNG. Maksimal {{ \App\Models\Material::MAX_MB }} MB.
            @if ($errors->any() && ! $errors->has('file'))
                <strong>Kalau tadi sudah memilih file, pilih lagi.</strong>
            @endif
        </div>
        @error('file') <div id="file-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="link" class="form-label">Tautan</label>
        <input type="url" id="link" name="link" maxlength="2048"
               class="form-control @error('link') is-invalid @enderror"
               value="{{ old('link', $material->link) }}" placeholder="https://"
               @error('link') aria-invalid="true" aria-describedby="link-error" @enderror>
        @error('link') <div id="link-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

@push('scripts')
<script>
    // File yang terlalu besar ditolak sebelum dikirim, supaya dosen tidak menunggu unggahan yang pasti gagal
    document.getElementById('file').addEventListener('change', ({ target }) => {
        const maks = Number(target.dataset.maks);
        const terlaluBesar = target.files[0]?.size > maks * 1024 * 1024;
        target.setCustomValidity(terlaluBesar ? `File ini lebih dari ${maks} MB. Perkecil dulu, atau bagikan lewat tautan.` : '');
        target.reportValidity();
    });
</script>
@endpush

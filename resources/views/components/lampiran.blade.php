{{-- Isian file dan tautan untuk model yang memakai HasFile --}}
@props(['pemilik'])
@if ($pemilik->file_path)
    <div class="col-12">
        <div class="file-kini">
            <i class="ubin bi {{ $pemilik->icon }}" aria-hidden="true"></i>
            <div>
                <strong>{{ $pemilik->file_name }}</strong>
                <label class="form-check">
                    <input type="checkbox" name="remove_file" value="1" class="form-check-input" @checked(old('remove_file'))>
                    Hapus file ini
                </label>
            </div>
        </div>
    </div>
@endif
<div class="col-12">
    <label for="file" class="form-label">{{ $pemilik->file_path ? 'Ganti file' : 'File' }}</label>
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
           value="{{ old('link', $pemilik->link) }}" placeholder="https://"
           @error('link') aria-invalid="true" aria-describedby="link-error" @enderror>
    @error('link') <div id="link-error" class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@push('scripts')
<script>
    // File yang terlalu besar ditolak sebelum dikirim, supaya tidak menunggu unggahan yang pasti gagal
    document.getElementById('file').addEventListener('change', ({ target }) => {
        const maks = Number(target.dataset.maks);
        const terlaluBesar = target.files[0]?.size > maks * 1024 * 1024;
        target.setCustomValidity(terlaluBesar ? `File ini lebih dari ${maks} MB. Perkecil dulu, atau bagikan lewat tautan.` : '');
        target.reportValidity();
    });
</script>
@endpush

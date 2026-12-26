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
    <x-lampiran :pemilik="$material" />
</x-bagian>

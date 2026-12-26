@csrf

<x-bagian judul="Data fakultas" ikon="bi-building" keterangan="Kode harus berbeda dari fakultas lain.">
    <div class="col-sm-8">
        <label for="name" class="form-label">Nama fakultas</label>
        <input type="text" id="name" name="name" maxlength="255" required
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $faculty->name) }}" placeholder="Contoh: Fakultas Teknik"
               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <div id="name-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-4">
        <label for="code" class="form-label">Kode fakultas</label>
        <input type="text" id="code" name="code" maxlength="50" required
               class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $faculty->code) }}" placeholder="Contoh: FT"
               @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
        @error('code') <div id="code-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Deskripsi (opsional)</label>
        <textarea id="description" name="description" rows="4" maxlength="2000"
                  class="form-control @error('description') is-invalid @enderror"
                  @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $faculty->description) }}</textarea>
        @error('description') <div id="description-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

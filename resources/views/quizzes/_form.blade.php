@csrf

<x-bagian judul="Kuis" ikon="bi-ui-radios" keterangan="Kuis disimpan sebagai draf dulu. Mahasiswa baru melihatnya setelah kamu terbitkan.">
    <div class="col-12">
        <label for="title" class="form-label">Judul</label>
        <input type="text" id="title" name="title" maxlength="255" required class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $quiz->title) }}" placeholder="Contoh: Kuis dasar HTML" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <div id="title-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Petunjuk <span class="fw-normal">(boleh kosong)</span></label>
        <textarea id="description" name="description" rows="3" maxlength="2000"  class="form-control @error('description') is-invalid @enderror"
                  @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $quiz->description) }}</textarea>
        @error('description') <div id="description-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-5">
        <label for="duration" class="form-label">Lama pengerjaan (menit)</label>
        <input type="number" id="duration" name="duration" min="1" max="{{ \App\Models\Quiz::MAX_DURATION }}" required
               class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $quiz->duration ?? 30) }}"
               @error('duration') aria-invalid="true" aria-describedby="duration-error" @enderror>
        @error('duration') <div id="duration-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-7">
        <x-batas-waktu :pemilik="$quiz" />
    </div>
    <div class="col-12"><p class="form-text m-0">Setelah batas waktu, kuis ditutup dan mahasiswa yang sudah mengerjakan bisa melihat kunci jawabannya.</p></div>
</x-bagian>

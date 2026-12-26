@csrf

<x-bagian judul="Tugas" ikon="bi-card-text" keterangan="Tugas langsung terlihat oleh mahasiswa peserta setelah disimpan.">
    <div class="col-12">
        <label for="title" class="form-label">Judul</label>
        <input type="text" id="title" name="title" maxlength="255" required class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $assignment->title) }}" placeholder="Contoh: Membuat halaman profil" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <div id="title-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Petunjuk pengerjaan</label>
        <textarea id="description" name="description" rows="5" maxlength="5000" required class="form-control @error('description') is-invalid @enderror"
                  @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $assignment->description) }}</textarea>
        @error('description') <div id="description-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-7">
        <x-batas-waktu :pemilik="$assignment" />
        <div class="form-text">Lewat batas ini mahasiswa masih bisa mengumpulkan, tapi ditandai terlambat.</div>
    </div>
</x-bagian>

<x-bagian judul="Lampiran" ikon="bi-paperclip" keterangan="Boleh kosong. Misalnya lembar soal atau contoh.">
    <x-lampiran :pemilik="$assignment" />
</x-bagian>

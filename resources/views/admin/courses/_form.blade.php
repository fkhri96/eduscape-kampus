@csrf

<x-bagian judul="Mata kuliah" ikon="bi-journal-text" keterangan="Nama, kode, dan prodi yang menawarkannya.">
    <div class="col-12">
        <label for="name" class="form-label">Nama mata kuliah</label>
        <input type="text" id="name" name="name" maxlength="255" required
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $course->name) }}" placeholder="Contoh: Pemrograman Web"
               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <div id="name-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-5">
        <label for="code" class="form-label">Kode</label>
        <input type="text" id="code" name="code" maxlength="50" required
               class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $course->code) }}" placeholder="Contoh: TI101"
               @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
        @error('code') <div id="code-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-7">
        <label for="study_program_id" class="form-label">Program studi</label>
        <select id="study_program_id" name="study_program_id" required
                class="form-select @error('study_program_id') is-invalid @enderror"
                @error('study_program_id') aria-invalid="true" aria-describedby="prodi-error" @enderror>
            <option value="">Pilih program studi</option>
            @foreach ($studyPrograms as $prodi)
                <option value="{{ $prodi->id }}" @selected(old('study_program_id', $course->study_program_id) == $prodi->id)>
                    {{ $prodi->degree }} {{ $prodi->name }}
                </option>
            @endforeach
        </select>
        @error('study_program_id') <div id="prodi-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

<x-bagian judul="Pengajaran" ikon="bi-easel" keterangan="Siapa yang mengajar, berapa SKS, dan di semester berapa.">
    <div class="col-12">
        <label for="lecturer_id" class="form-label">Dosen pengampu</label>
        <select id="lecturer_id" name="lecturer_id"
                class="form-select @error('lecturer_id') is-invalid @enderror"
                aria-describedby="dosen-bantuan @error('lecturer_id') dosen-error @enderror"
                @error('lecturer_id') aria-invalid="true" @enderror>
            <option value="">Belum ditentukan</option>
            @foreach ($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}" @selected(old('lecturer_id', $course->lecturer_id) == $lecturer->id)>
                    {{ $lecturer->name }}{{ $lecturer->is_active ? '' : ' (akun nonaktif)' }}
                </option>
            @endforeach
        </select>
        <div id="dosen-bantuan" class="form-text">
            {{ $lecturers->isEmpty() ? 'Belum ada akun dosen. Buat dulu di Manajemen Pengguna, lalu pilih di sini.' : 'Boleh dikosongkan dan diisi nanti.' }}
        </div>
        @error('lecturer_id') <div id="dosen-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-6">
        <label for="credits" class="form-label">SKS</label>
        <input type="number" id="credits" name="credits" min="1" max="{{ \App\Models\Course::MAX_CREDITS }}" required
               class="form-control @error('credits') is-invalid @enderror" value="{{ old('credits', $course->credits) }}"
               @error('credits') aria-invalid="true" aria-describedby="credits-error" @enderror>
        @error('credits') <div id="credits-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-6">
        <label for="semester" class="form-label">Semester</label>
        <input type="number" id="semester" name="semester" min="1" max="{{ \App\Models\Course::MAX_SEMESTER }}" required
               class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester', $course->semester) }}"
               @error('semester') aria-invalid="true" aria-describedby="semester-error" @enderror>
        @error('semester') <div id="semester-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

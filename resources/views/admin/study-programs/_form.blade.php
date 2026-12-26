@csrf

<x-bagian judul="Data prodi" ikon="bi-mortarboard" keterangan="Kode harus berbeda dari prodi lain.">
    <div class="col-12">
        <label for="name" class="form-label">Nama program studi</label>
        <input type="text" id="name" name="name" maxlength="255" required
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $studyProgram->name) }}" placeholder="Contoh: Teknik Informatika"
               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <div id="name-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6">
        <label for="code" class="form-label">Kode program studi</label>
        <input type="text" id="code" name="code" maxlength="50" required
               class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $studyProgram->code) }}" placeholder="Contoh: IF"
               @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
        @error('code') <div id="code-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6">
        <label for="degree" class="form-label">Jenjang</label>
        <select id="degree" name="degree" required
                class="form-select @error('degree') is-invalid @enderror"
                @error('degree') aria-invalid="true" aria-describedby="degree-error" @enderror>
            <option value="">Pilih jenjang</option>
            @foreach (\App\Models\StudyProgram::DEGREES as $degree)
                <option value="{{ $degree }}" @selected(old('degree', $studyProgram->degree) === $degree)>{{ $degree }}</option>
            @endforeach
        </select>
        @error('degree') <div id="degree-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="faculty_id" class="form-label">Fakultas</label>
        <select id="faculty_id" name="faculty_id" required
                class="form-select @error('faculty_id') is-invalid @enderror"
                @error('faculty_id') aria-invalid="true" aria-describedby="faculty-error" @enderror>
            <option value="">Pilih fakultas</option>
            @foreach ($faculties as $faculty)
                <option value="{{ $faculty->id }}" @selected(old('faculty_id', $studyProgram->faculty_id) == $faculty->id)>
                    {{ $faculty->name }}
                </option>
            @endforeach
        </select>
        @error('faculty_id') <div id="faculty-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

@csrf

<x-bagian judul="Data akun" ikon="bi-person" keterangan="Email dipakai untuk masuk, jadi pastikan alamatnya benar.">
    <div class="col-12">
        <label for="name" class="form-label">Nama lengkap</label>
        <input type="text" id="name" name="name" maxlength="255" required autocomplete="off"
               class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="Nama sesuai data kampus"
               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <div id="name-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" maxlength="255" required autocomplete="off"
               class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="nama@kampus.ac.id"
               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email') <div id="email-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

<x-bagian judul="Peran" ikon="bi-shield-check" keterangan="Menentukan halaman apa saja yang bisa dibuka.">
    <fieldset class="col-12" @error('role') aria-describedby="role-error" @enderror>
        <legend class="visually-hidden">Peran pengguna</legend>
        <div class="pilih-peran">
            @foreach ([
                'admin' => ['bi-gear', 'Mengatur akun, fakultas, mata kuliah, dan laporan.'],
                'dosen' => ['bi-easel', 'Melihat mata kuliah yang diampu dan pesertanya.'],
                'mahasiswa' => ['bi-mortarboard', 'Melihat mata kuliah yang diikuti dan dosennya.'],
            ] as $kunci => [$ikon, $izin])
                <label>
                    <input type="radio" class="form-check-input" name="role" value="{{ $kunci }}" required @checked(old('role', $user->role) === $kunci)>
                    <i class="bi {{ $ikon }}" aria-hidden="true"></i>
                    {{ \App\Models\User::ROLES[$kunci] }}<small>{{ $izin }}</small>
                </label>
            @endforeach
        </div>
        @error('role') <div id="role-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </fieldset>
</x-bagian>

<x-bagian judul="Data mahasiswa" ikon="bi-mortarboard" keterangan="Hanya untuk peran mahasiswa.">
    <div class="col-md-5">
        <label for="nim" class="form-label">NIM</label>
        <input type="text" id="nim" name="nim" maxlength="30" autocomplete="off" class="form-control @error('nim') is-invalid @enderror"
               value="{{ old('nim', $user->nim) }}" @error('nim') aria-invalid="true" aria-describedby="nim-error" @enderror>
        @error('nim') <div id="nim-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-7">
        <label for="study_program_id" class="form-label">Program studi</label>
        <select id="study_program_id" name="study_program_id" class="form-select @error('study_program_id') is-invalid @enderror"
                @error('study_program_id') aria-invalid="true" aria-describedby="prodi-error" @enderror>
            <option value="">Belum ditentukan</option>
            @foreach ($studyPrograms as $prodi)
                <option value="{{ $prodi->id }}" @selected(old('study_program_id', $user->study_program_id) == $prodi->id)>{{ $prodi->degree }} {{ $prodi->name }}</option>
            @endforeach
        </select>
        @error('study_program_id') <div id="prodi-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</x-bagian>

<x-bagian judul="Password" ikon="bi-key" :keterangan="$user->exists ? 'Kosongkan kalau tidak ingin menggantinya.' : 'Berikan ke pemilik akun setelah disimpan.'">
    <div class="col-md-6">
        <label for="password" class="form-label">{{ $user->exists ? 'Password baru' : 'Password' }}</label>
        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" @required(!$user->exists)
               class="form-control @error('password') is-invalid @enderror"
               aria-describedby="password-bantuan @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
        <div id="password-bantuan" class="form-text">Minimal 8 karakter.</div>
        @error('password') <div id="password-error" class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Ulangi password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password"
               class="form-control" @required(!$user->exists)>
    </div>
</x-bagian>

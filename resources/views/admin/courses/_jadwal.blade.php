{{-- Jam kuliah di halaman detail mata kuliah --}}
<section class="panel mb-3" aria-labelledby="judul-jadwal">
    <div class="panel-kepala"><h2 id="judul-jadwal">Jadwal</h2></div>
    @if ($course->schedules->isEmpty())
        <p class="panel-isi text-body-secondary mb-0">Belum ada jadwal untuk mata kuliah ini.</p>
    @else
        <ul class="panel-daftar">
            @foreach ($course->schedules as $jadwal)
                <li>
                    <div class="teks">{{ $jadwal->day_name }}, {{ $jadwal->hours }}<small>{{ $jadwal->place ?: 'Ruang belum ditentukan' }}</small></div>
                    <form action="{{ route('admin.courses.schedules.destroy', [$course, $jadwal]) }}" method="POST"
                          data-konfirmasi="Jadwal {{ $jadwal->day_name }}, {{ $jadwal->hours }} akan dihapus dari {{ $course->name }}."
                          data-judul="Hapus jadwal ini?" data-tombol="Ya, hapus" data-bahaya>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tombol-aksi tombol-hapus" aria-label="Hapus jadwal {{ $jadwal->day_name }}, {{ $jadwal->hours }}">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.courses.schedules.store', $course) }}" method="POST" class="formulir-jadwal">
        @csrf
        <div>
            <label for="day" class="form-label">Hari</label>
            <select id="day" name="day" class="form-select @error('day', 'schedule') is-invalid @enderror" required @error('day', 'schedule') aria-invalid="true" aria-describedby="day-error" @enderror>
                @foreach (\App\Models\CourseSchedule::DAYS as $nomor => $hari)
                    <option value="{{ $nomor }}" @selected(old('day') == $nomor)>{{ $hari }}</option>
                @endforeach
            </select>
            @error('day', 'schedule') <div id="day-error" class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        @foreach ([
            ['starts_at', 'Mulai', 'time', true, null],
            ['ends_at', 'Selesai', 'time', true, null],
            ['room', 'Ruang', 'text', false, 50],
            ['class_group', 'Kelas (boleh kosong)', 'text', false, 10],
        ] as [$kolom, $label, $jenis, $wajib, $maks])
            <div>
                <label for="{{ $kolom }}" class="form-label">{{ $label }}</label>
                <input type="{{ $jenis }}" id="{{ $kolom }}" name="{{ $kolom }}" value="{{ old($kolom) }}" @required($wajib) @if ($maks) maxlength="{{ $maks }}" autocomplete="off" @endif
                       class="form-control @error($kolom, 'schedule') is-invalid @enderror"
                       @error($kolom, 'schedule') aria-invalid="true" aria-describedby="{{ $kolom }}-error" @enderror>
                @error($kolom, 'schedule') <div id="{{ $kolom }}-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <button type="submit" class="btn btn-primary">Tambah Jadwal</button>
    </form>
</section>

@extends('layouts.dasbor')

@section('title', 'Pengaturan Akun | EduSpace Campus')

@php
    $foto = \App\Support\ProfilePhoto::class;
    $admin = $user->role === 'admin';
@endphp

@section('isi')
<main class="halaman halaman-sempit">
    <x-kepala judul="Pengaturan Akun" :keterangan="\App\Models\User::ROLES[$user->role] ?? ''" />

    <section class="panel mb-3" aria-label="Foto profil">
        <x-bagian judul="Foto profil" ikon="bi-person-circle" keterangan="Terlihat olehmu, admin, dan dosen yang mengajarmu.">
            <div class="col-12 atur-foto">
                <x-avatar :pengguna="$user" id="foto-kini" />
                {{-- Muncul setelah foto dipilih --}}
                <div class="geser-foto" id="geser-foto" hidden>
                    <div class="bingkai-foto" id="bingkai-foto" tabindex="0" role="group" aria-label="Posisi foto" aria-describedby="geser-bantuan"><img id="foto-baru" alt="Foto yang dipilih" draggable="false"></div>
                    <label for="perbesar" class="form-label">Perbesar</label>
                    <input type="range" id="perbesar" class="form-range" min="1" max="5" step="0.01" value="1">
                    <p id="geser-bantuan" class="form-text m-0">Geser fotonya untuk mengatur posisi. Bisa juga dengan tombol panah.</p>
                </div>
                <form action="{{ route('account.photo.update') }}" method="POST" enctype="multipart/form-data" data-memuat="Menyimpan foto">
                    @csrf
                    @method('PUT')
                    <label for="photo" class="form-label">{{ $user->photo_path ? 'Ganti foto' : 'Pilih foto' }}</label>
                    <input type="file" id="photo" name="photo" required accept="image/jpeg,image/png,image/webp" data-maks="{{ $foto::MAX_MB }}"
                           class="form-control @error('photo', 'photo') is-invalid @enderror" aria-describedby="photo-bantuan @error('photo', 'photo') photo-error @enderror"
                           @error('photo', 'photo') aria-invalid="true" @enderror>
                    <div id="photo-bantuan" class="form-text">JPG, PNG, atau WebP. Maksimal {{ $foto::MAX_MB }} MB.</div>
                    @error('photo', 'photo') <div id="photo-error" class="invalid-feedback">{{ $message }}</div> @enderror
                    @foreach (['crop_x', 'crop_y', 'crop_size'] as $potong) <input type="hidden" name="{{ $potong }}" disabled> @endforeach
                    <button type="submit" class="btn btn-primary mt-3">Simpan Foto</button>
                </form>
            </div>
            @if ($user->photo_path)
                <div class="col-12">
                    <x-hapus :action="route('account.photo.destroy')" jenis="foto profil" nama="foto profil" akibat="Fotomu akan diganti inisial namamu." />
                </div>
            @endif
        </x-bagian>
    </section>

    <form action="{{ route('account.update') }}" method="POST" class="panel formulir mb-3">
        @csrf
        @method('PUT')
        <x-bagian judul="Data akun" ikon="bi-person" keterangan="Email dipakai untuk masuk.">
            <div class="col-12">
                @if ($admin)
                    <label for="name" class="form-label">Nama lengkap</label>
                    <input type="text" id="name" name="name" maxlength="255" required autocomplete="name"
                           class="form-control @error('name', 'profile') is-invalid @enderror" value="{{ old('name', $user->name) }}"
                           @error('name', 'profile') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name', 'profile') <div id="name-error" class="invalid-feedback">{{ $message }}</div> @enderror
                @else
                    <p class="form-label">Nama lengkap</p>
                    <p class="mb-1">{{ $user->name }}</p>
                    <p class="form-text m-0">Nama mengikuti data kampus. Hubungi admin kalau ada yang salah.</p>
                @endif
            </div>
            <div class="col-12">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" maxlength="255" required autocomplete="email" data-asal="{{ $user->email }}"
                       class="form-control @error('email', 'profile') is-invalid @enderror" value="{{ old('email', $user->email) }}"
                       @error('email', 'profile') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email', 'profile') <div id="email-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12" id="konfirmasi-email">
                <label for="email_password" class="form-label">Password sekarang <span class="fw-normal">(untuk mengganti email)</span></label>
                <input type="password" id="email_password" name="email_password" autocomplete="current-password"
                       class="form-control @error('email_password', 'profile') is-invalid @enderror"
                       @error('email_password', 'profile') aria-invalid="true" aria-describedby="email_password-error" @enderror>
                @error('email_password', 'profile') <div id="email_password-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </x-bagian>
        <div class="formulir-kaki"><button type="submit" class="btn btn-primary">Simpan Data</button></div>
    </form>

    <form action="{{ route('account.password') }}" method="POST" class="panel formulir">
        @csrf
        @method('PUT')
        <x-bagian judul="Password" ikon="bi-key" keterangan="Setelah diganti, akunmu keluar dari perangkat lain.">
            @foreach ([
                ['current_password', 'Password sekarang', 'current-password', 'col-12'],
                ['password', 'Password baru', 'new-password', 'col-md-6'],
                ['password_confirmation', 'Ulangi password baru', 'new-password', 'col-md-6'],
            ] as [$kolom, $label, $isi, $lebar])
                <div class="{{ $lebar }}">
                    <label for="{{ $kolom }}" class="form-label">{{ $label }}</label>
                    <input type="password" id="{{ $kolom }}" name="{{ $kolom }}" required autocomplete="{{ $isi }}" @if ($isi === 'new-password') minlength="8" maxlength="72" @endif
                           class="form-control @error($kolom, 'password') is-invalid @enderror"
                           @error($kolom, 'password') aria-invalid="true" aria-describedby="{{ $kolom }}-error" @enderror>
                    @if ($kolom === 'password') <div class="form-text">Minimal 8 karakter.</div> @endif
                    @error($kolom, 'password') <div id="{{ $kolom }}-error" class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </x-bagian>
        <div class="formulir-kaki"><button type="submit" class="btn btn-primary">Ganti Password</button></div>
    </form>
</main>
@endsection

@push('scripts')
<script>
    (() => {
        // Password hanya diminta kalau emailnya memang diganti
        const email = document.getElementById('email');
        const sandi = document.getElementById('email_password');
        const atur = () => {
            const ganti = email.value.trim() !== email.dataset.asal;
            document.getElementById('konfirmasi-email').hidden = !ganti;
            sandi.required = ganti;
        };
        email.addEventListener('input', atur);
        atur();

        // Foto dipilih, digeser, lalu dipotong di server memakai angka yang sama
        const isian = document.getElementById('photo');
        const kini = document.getElementById('foto-kini');
        const kotak = document.getElementById('geser-foto');
        const bingkai = document.getElementById('bingkai-foto');
        const foto = document.getElementById('foto-baru');
        const perbesar = document.getElementById('perbesar');
        // Titik tengah bingkai pada foto, 0 sampai 1
        let tengah = { x: .5, y: .5 };
        let pegang = null;

        const ukuran = () => {
            const skala = bingkai.clientWidth / Math.min(foto.naturalWidth, foto.naturalHeight) * Number(perbesar.value);
            return { lebar: foto.naturalWidth * skala, tinggi: foto.naturalHeight * skala, sisi: bingkai.clientWidth };
        };
        const gambar = () => {
            const { lebar, tinggi, sisi } = ukuran();
            if (!sisi || !foto.naturalWidth) return;
            // Foto selalu memenuhi bingkai, tidak bisa digeser sampai ada bagian kosong
            const jepit = (nilai, panjang) => Math.min(1 - sisi / panjang / 2, Math.max(sisi / panjang / 2, nilai));
            tengah = { x: jepit(tengah.x, lebar), y: jepit(tengah.y, tinggi) };
            const kiri = tengah.x * lebar - sisi / 2;
            const atas = tengah.y * tinggi - sisi / 2;
            foto.style.width = `${lebar}px`;
            foto.style.height = `${tinggi}px`;
            foto.style.transform = `translate(${-kiri}px, ${-atas}px)`;
            const potong = { crop_x: kiri / lebar, crop_y: atas / tinggi, crop_size: 1 / Number(perbesar.value) };
            Object.entries(potong).forEach(([nama, nilai]) => {
                isian.form.elements[nama].disabled = false;
                isian.form.elements[nama].value = Math.min(1, Math.max(0, nilai)).toFixed(6);
            });
        };
        const geser = (x, y) => {
            const { lebar, tinggi } = ukuran();
            tengah = { x: tengah.x - x / lebar, y: tengah.y - y / tinggi };
            gambar();
        };
        const batal = () => {
            kotak.hidden = true;
            kini.hidden = false;
            ['crop_x', 'crop_y', 'crop_size'].forEach((nama) => { isian.form.elements[nama].disabled = true; });
        };

        bingkai.addEventListener('pointerdown', (event) => {
            pegang = { id: event.pointerId, x: event.clientX, y: event.clientY };
            bingkai.setPointerCapture(event.pointerId);
        });
        bingkai.addEventListener('pointermove', (event) => {
            if (pegang?.id !== event.pointerId) return;
            geser(event.clientX - pegang.x, event.clientY - pegang.y);
            pegang = { id: event.pointerId, x: event.clientX, y: event.clientY };
        });
        ['pointerup', 'pointercancel'].forEach((nama) => bingkai.addEventListener(nama, () => { pegang = null; }));
        bingkai.addEventListener('keydown', (event) => {
            const arah = { ArrowLeft: [-10, 0], ArrowRight: [10, 0], ArrowUp: [0, -10], ArrowDown: [0, 10] }[event.key];
            if (!arah) return;
            event.preventDefault();
            geser(...arah);
        });
        perbesar.addEventListener('input', gambar);
        window.addEventListener('resize', gambar);

        foto.addEventListener('load', () => {
            tengah = { x: .5, y: .5 };
            perbesar.value = 1;
            kini.hidden = true;
            kotak.hidden = false;
            gambar();
        });
        foto.addEventListener('error', () => {
            batal();
            isian.setCustomValidity('Foto ini tidak bisa dibaca. Coba foto lain.');
            isian.reportValidity();
        });
        isian.addEventListener('change', () => {
            const file = isian.files[0];
            const maks = Number(isian.dataset.maks);
            const besar = file && file.size > maks * 1024 * 1024;
            const jenis = file && !isian.accept.split(',').includes(file.type);
            isian.setCustomValidity(besar ? `Foto ini lebih dari ${maks} MB. Pilih yang lebih kecil.` : (jenis ? 'Pakai foto JPG, PNG, atau WebP.' : ''));
            if (foto.src) URL.revokeObjectURL(foto.src);
            if (!file || besar || jenis) {
                batal();
                if (file) isian.reportValidity();
                return;
            }
            foto.src = URL.createObjectURL(file);
        });
    })();
</script>
@endpush

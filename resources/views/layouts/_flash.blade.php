{{-- Pesan dari server. js/notifikasi.js menampilkannya sebagai pop-up. --}}
@foreach (['success' => ['success', 'Berhasil!'], 'error' => ['danger', 'Gagal!']] as $jenis => [$warna, $judul])
    @if (session($jenis))
        <div class="container pt-3 wadah-pesan">
            <div class="alert alert-{{ $warna }} alert-dismissible fade show mb-0" role="alert"
                 data-pesan="{{ $jenis }}" @if ($jenis === 'success') data-toast @endif>
                <strong>{{ $judul }}</strong> <span data-teks>{{ session($jenis) }}</span>
                <button type="button" class="btn-close" aria-label="Tutup" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
@endforeach

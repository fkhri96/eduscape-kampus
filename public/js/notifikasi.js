// Pop-up SweetAlert2 untuk seluruh halaman. Diatur lewat atribut di HTML:
//   data-pesan="success|error"   pesan dari server, dimunculkan saat halaman dibuka
//   data-konfirmasi="..."        form yang harus dikonfirmasi dulu (hapus, keluar)
//   data-bahaya                  konfirmasi untuk hal yang tidak bisa dibatalkan, tombolnya merah
//   data-simbol="bi-..."         ikon konfirmasi, bawaannya tempat sampah atau pintu keluar
//   data-memuat="..."            form yang menampilkan pop-up tunggu saat dikirim
// Kalau SweetAlert2 gagal dimuat, pesan biasa di halaman dan confirm() bawaan browser tetap dipakai.
(() => {
    const adaSwal = typeof Swal !== 'undefined';
    const warna = { success: '#1E5A41', error: '#B3261E' };
    const popup = adaSwal && Swal.mixin({
        heightAuto: false,
        buttonsStyling: false,
        customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-outline-secondary' },
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        const { konfirmasi, judul, tombol, simbol, bahaya, memuat } = form.dataset;

        if (konfirmasi) {
            event.preventDefault();
            if (!adaSwal) {
                if (confirm(konfirmasi)) form.submit();
                return;
            }
            const berbahaya = bahaya !== undefined;
            popup.fire({
                icon: berbahaya ? 'warning' : 'question',
                iconHtml: `<i class="bi ${simbol || (berbahaya ? 'bi-trash3' : 'bi-box-arrow-right')}"></i>`,
                title: judul,
                text: konfirmasi,
                showCancelButton: true,
                focusCancel: true,
                reverseButtons: true,
                confirmButtonText: tombol,
                cancelButtonText: 'Batal',
                customClass: {
                    icon: berbahaya ? 'ikon-tanya ikon-bahaya' : 'ikon-tanya',
                    confirmButton: berbahaya ? 'btn btn-danger' : 'btn btn-primary',
                    cancelButton: 'btn btn-outline-secondary',
                },
                // Pop-up tetap terbuka dengan tanda tunggu sampai halaman berikutnya muncul
                showLoaderOnConfirm: true,
                allowOutsideClick: () => !Swal.isLoading(),
                preConfirm: () => {
                    form.submit();
                    return new Promise(() => {});
                },
            });
            return;
        }

        if (memuat && adaSwal) {
            popup.fire({
                title: memuat,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading(),
            });
        }
    });

    if (!adaSwal) return;

    // Tombol Back browser bisa menampilkan halaman lama dengan pop-up tunggu masih terbuka
    window.addEventListener('pageshow', (event) => { if (event.persisted) Swal.close(); });

    const pesan = document.querySelector('[data-pesan]');
    if (!pesan) return;

    const { pesan: jenis, judul, fokus, toast } = pesan.dataset;
    const teks = (pesan.querySelector('[data-teks]') || pesan).textContent.trim();

    if (jenis === 'success') {
        pesan.hidden = true;
        popup.fire(toast === undefined
            ? { icon: 'success', iconColor: warna.success, title: judul, text: teks, timer: 2200, timerProgressBar: true, showConfirmButton: false }
            : { icon: 'success', iconColor: warna.success, title: teks, toast: true, position: 'top-end', timer: 3500, timerProgressBar: true, showConfirmButton: false });
    } else {
        popup.fire({
            icon: 'error',
            iconColor: warna.error,
            title: judul || 'Gagal',
            text: teks,
            confirmButtonText: fokus ? 'Coba Lagi' : 'Tutup',
            didClose: () => fokus && document.querySelector(fokus)?.focus(),
        });
    }
})();

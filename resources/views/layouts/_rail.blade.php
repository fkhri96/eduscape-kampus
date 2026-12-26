{{-- Sidebar yang bisa dibuka dan diciutkan jadi ikon saja. Di HP jadi menu geser. Isinya hanya halaman yang sudah jadi. --}}
@php
    // [nama, ikon, rute tujuan, pola rute yang membuat menu ini aktif]
    $menu = [
        ['Dashboard', 'bi-grid', 'dashboard', ['dashboard', 'admin.dashboard']],
        ...match (auth()->user()->role) {
            'admin' => [
                ['Pengguna', 'bi-people', 'admin.users.index', ['admin.users.*']],
                ['Fakultas & Prodi', 'bi-building', 'admin.faculties.index', ['admin.faculties.*', 'admin.study-programs.*']],
                ['Mata Kuliah', 'bi-journal-text', 'admin.courses.index', ['admin.courses.*']],
                ['Laporan', 'bi-bar-chart', 'admin.reports.index', ['admin.reports.*']],
            ],
            'dosen' => [
                ['Mata Kuliah', 'bi-journal-text', 'dosen.courses.index', ['dosen.courses.*']],
            ],
            default => [
                ['Mata Kuliah', 'bi-journal-text', 'mahasiswa.courses.index', ['mahasiswa.courses.*']],
            ],
        },
    ];
@endphp

{{-- Dijalankan sebelum sidebar digambar, supaya lebarnya tidak berubah tiba-tiba saat pindah halaman --}}
<script>
    (() => {
        let pilihan = null;
        try { pilihan = localStorage.getItem('sidebar'); } catch {}
        // Belum pernah memilih: terbuka di layar lebar, ciut di layar yang lebih sempit
        const buka = pilihan ? pilihan === 'buka' : matchMedia('(min-width: 1200px)').matches;
        document.documentElement.classList.toggle('sidebar-buka', buka);
    })();
</script>

<div class="dasbor-atas gelap d-md-none">
    <a href="{{ route('dashboard') }}" class="brand brand-terang">EduSpace Campus</a>
    <button class="btn btn-garis btn-baris" type="button" data-bs-toggle="offcanvas" data-bs-target="#rail"
            aria-controls="rail">Menu</button>
</div>

<aside class="rail gelap offcanvas-md offcanvas-start" id="rail" tabindex="-1" aria-label="Menu utama">
    <div class="rail-isi">
        <div class="rail-atas">
            <a href="{{ route('beranda') }}" class="rail-tanda">
                <span class="rail-inisial" aria-hidden="true">ES</span>
                <span class="rail-nama rail-merek">EduSpace Campus</span>
            </a>
            <button type="button" class="btn-close btn-close-white d-md-none p-3" data-bs-dismiss="offcanvas"
                    data-bs-target="#rail" aria-label="Tutup menu"></button>
        </div>

        <button type="button" class="rail-tombol" id="tombol-sidebar" aria-controls="menu-sidebar" hidden>
            <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
            <span class="rail-nama"></span>
        </button>

        <nav aria-label="Halaman" id="menu-sidebar">
            <ul>
                @foreach ($menu as [$nama, $ikon, $rute, $pola])
                    <li>
                        <a href="{{ route($rute) }}" @if (request()->routeIs($pola)) aria-current="page" @endif>
                            <i class="bi {{ $ikon }}" aria-hidden="true"></i>
                            <span class="rail-nama">{{ $nama }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <form action="{{ route('logout') }}" method="POST" data-konfirmasi="Kamu perlu login lagi untuk membuka dashboard."
              data-judul="Keluar dari akun?" data-tombol="Ya, keluar" data-ikon="question">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                <span class="rail-nama">Keluar</span>
            </button>
        </form>
    </div>
</aside>

<script>
    (() => {
        const rail = document.getElementById('rail');
        const tombol = document.getElementById('tombol-sidebar');
        const akar = document.documentElement;
        const perbarui = () => {
            const buka = akar.classList.contains('sidebar-buka');
            tombol.setAttribute('aria-expanded', buka);
            // Saat ciut tombolnya hanya panah, jadi namanya diberikan lewat aria-label
            tombol.setAttribute('aria-label', buka ? 'Ciutkan menu' : 'Buka menu');
            tombol.querySelector('.rail-nama').textContent = buka ? 'Ciutkan menu' : '';
        };

        tombol.hidden = false;
        tombol.addEventListener('click', () => {
            const buka = akar.classList.toggle('sidebar-buka');
            try { localStorage.setItem('sidebar', buka ? 'buka' : 'ciut'); } catch {}
            // Mouse masih di atas sidebar saat diciutkan. Tanpa ini sidebar langsung terbuka lagi.
            rail.classList.toggle('rail-tahan', !buka);
            perbarui();
        });
        rail.addEventListener('mouseleave', () => rail.classList.remove('rail-tahan'));
        rail.addEventListener('focusout', (event) => {
            if (!rail.contains(event.relatedTarget)) rail.classList.remove('rail-tahan');
        });
        perbarui();
    })();
</script>

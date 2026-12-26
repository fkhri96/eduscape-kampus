{{-- Sidebar ikon yang melebar saat didekati kursor dan menggeser isi halaman. Di HP jadi menu geser. Isinya hanya halaman yang sudah jadi. --}}
@php
    // [nama, ikon, rute tujuan, pola rute yang membuat menu ini aktif]
    $menu = [
        ['Dashboard', 'bi-grid', 'dashboard', ['dashboard', 'admin.dashboard']],
        ...match (auth()->user()->role) {
            'admin' => [
                ['Pengguna', 'bi-people', 'admin.users.index', ['admin.users.*']],
                ['Fakultas & Prodi', 'bi-building', 'admin.faculties.index', ['admin.faculties.*', 'admin.study-programs.*']],
                ['Mata Kuliah', 'bi-journal-text', 'admin.courses.index', ['admin.courses.*']],
                ['Jadwal', 'bi-calendar-week', 'schedules.index', ['schedules.*']],
                ['Laporan', 'bi-bar-chart', 'admin.reports.index', ['admin.reports.*']],
            ],
            'dosen' => [
                ['Mata Kuliah', 'bi-journal-text', 'dosen.courses.index', ['dosen.courses.index', 'dosen.courses.show']],
                ['Jadwal', 'bi-calendar-week', 'schedules.index', ['schedules.*']],
                ['Materi', 'bi-folder2-open', 'dosen.materials.index', ['dosen.materials.*', 'dosen.courses.materials.*']],
                ['Tugas & Kuis', 'bi-pencil-square', 'dosen.work.index', ['dosen.work.*', 'dosen.courses.work.*', 'dosen.courses.assignments.*', 'dosen.courses.quizzes.*']],
                ['Penilaian', 'bi-clipboard-check', 'dosen.grades.index', ['dosen.grades.*', 'dosen.courses.grades.*']],
            ],
            default => [
                ['Mata Kuliah', 'bi-journal-text', 'mahasiswa.courses.index', ['mahasiswa.courses.*']],
                ['Jadwal', 'bi-calendar-week', 'schedules.index', ['schedules.*']],
                ['Materi', 'bi-folder2-open', 'mahasiswa.materials.index', ['mahasiswa.materials.*']],
                ['Tugas & Kuis', 'bi-pencil-square', 'mahasiswa.work.index', ['mahasiswa.work.*', 'mahasiswa.assignments.*', 'mahasiswa.quizzes.*']],
                ['Nilai', 'bi-clipboard-check', 'mahasiswa.grades.index', ['mahasiswa.grades.*']],
            ],
        },
    ];
@endphp

<div class="dasbor-atas gelap d-md-none">
    <a href="{{ route('dashboard') }}" class="brand brand-terang"><x-logo ukuran="40" />EduSpace Campus</a>
    <button class="btn btn-garis btn-baris" type="button" data-bs-toggle="offcanvas" data-bs-target="#rail"
            aria-controls="rail">Menu</button>
</div>

{{-- Sesudah menu diklik, kursor masih di atas sidebar. Halaman baru langsung digambar dengan sidebar terbuka supaya isinya tidak bergeser dua kali. --}}
<script>
    try {
        if (sessionStorage.getItem('sidebar')) document.documentElement.classList.add('sidebar-lanjut');
        sessionStorage.removeItem('sidebar');
    } catch {}
</script>

<aside class="rail gelap offcanvas-md offcanvas-start" id="rail" tabindex="-1" aria-label="Menu utama">
    <div class="rail-isi">
        <div class="rail-atas">
            <a href="{{ route('beranda') }}" class="rail-tanda">
                <x-logo ukuran="46" />
                <span class="rail-nama rail-merek">EduSpace Campus</span>
            </a>
            <button type="button" class="btn-close btn-close-white d-md-none p-3" data-bs-dismiss="offcanvas"
                    data-bs-target="#rail" aria-label="Tutup menu"></button>
        </div>

        {{-- Hanya tampil di tablet, karena layar sentuh tidak punya kursor --}}
        <button type="button" class="rail-tombol" id="tombol-sidebar" aria-label="Nama menu" aria-expanded="false" aria-controls="menu-sidebar">
            <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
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

        <a href="{{ route('account.edit') }}" class="rail-profil" @if (request()->routeIs('account.*')) aria-current="page" @endif>
            <x-avatar :pengguna="auth()->user()" />
            <span class="rail-nama">{{ auth()->user()->name }}<small>{{ ucfirst(auth()->user()->role) }}, pengaturan akun</small></span>
        </a>

        <form action="{{ route('logout') }}" method="POST" data-konfirmasi="Kamu perlu login lagi untuk membuka dashboard."
              data-judul="Keluar dari akun?" data-tombol="Ya, keluar">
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
        const akar = document.documentElement;

        document.getElementById('tombol-sidebar').addEventListener('click', (event) => {
            const buka = rail.classList.toggle('rail-buka');
            event.currentTarget.setAttribute('aria-expanded', buka);
        });

        // Hanya klik mouse yang perlu diingat. Klik dari keyboard punya detail 0.
        rail.addEventListener('click', (event) => {
            if (!event.detail || !event.target.closest('#menu-sidebar a, .rail-profil') || !matchMedia('(hover: hover)').matches) return;
            try { sessionStorage.setItem('sidebar', 'terbuka'); } catch {}
        });

        const selesai = (event) => {
            if (event.type === 'pointermove' && rail.contains(event.target)) return;
            akar.classList.remove('sidebar-lanjut');
            document.removeEventListener('pointermove', selesai);
        };
        document.addEventListener('pointermove', selesai);
        akar.addEventListener('mouseleave', selesai);
    })();
</script>

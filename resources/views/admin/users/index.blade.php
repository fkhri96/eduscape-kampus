@extends('layouts.dasbor')

@section('title', 'Manajemen Pengguna | EduSpace Campus')

@php
    $peran = request('role');
    $warna = ['admin' => 'lencana-emas', 'dosen' => 'lencana-hijau'];
    $tab = ['' => ['Semua', $totals->sum()]];
    foreach (\App\Models\User::ROLES as $kunci => $nama) {
        $tab[$kunci] = [$nama, $totals->get($kunci, 0)];
    }
@endphp

@section('isi')
<main class="halaman">
    <x-kepala judul="Manajemen Pengguna" keterangan="Akun admin, dosen, dan mahasiswa yang bisa masuk ke EduSpace Campus.">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Pengguna</a>
    </x-kepala>

    <div class="panel">
        <div class="alat">
            <nav class="tab" aria-label="Saring menurut peran">
                @foreach ($tab as $kunci => [$nama, $jumlah])
                    <a href="{{ route('admin.users.index', array_filter(['role' => $kunci, 'search' => $search])) }}"
                       @if ((string) $peran === (string) $kunci) aria-current="page" @endif>{{ $nama }} <span>{{ $jumlah }}</span></a>
                @endforeach
            </nav>
            <form action="{{ route('admin.users.index') }}" method="GET" class="cari" role="search">
                @if ($peran)
                    <input type="hidden" name="role" value="{{ $peran }}">
                    @if ($prodi !== '') <input type="hidden" name="prodi" value="{{ $prodi }}"> @endif
                @endif
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="search" class="form-control" value="{{ $search }}" placeholder="Nama, email, atau NIM" aria-label="Cari nama, email, atau NIM">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        @if ($programTotals->isNotEmpty())
            <nav class="tab tab-prodi" aria-label="Saring menurut program studi">
                <a href="{{ route('admin.users.index', array_filter(['role' => 'mahasiswa', 'search' => $search])) }}" @if ($prodi === '') aria-current="page" @endif>Semua prodi</a>
                @foreach ($programs->filter(fn ($program) => $programTotals->has($program->id)) as $program)
                    <a href="{{ route('admin.users.index', array_filter(['role' => 'mahasiswa', 'prodi' => $program->id, 'search' => $search])) }}"
                       @if ($prodi === (string) $program->id) aria-current="page" @endif>{{ $program->name }}{{ $program->degree === 'S1' ? '' : ' ' . $program->degree }} <span>{{ $programTotals[$program->id] }}</span></a>
                @endforeach
                @if ($programTotals->has(''))
                    <a href="{{ route('admin.users.index', array_filter(['role' => 'mahasiswa', 'prodi' => 'kosong', 'search' => $search])) }}"
                       @if ($prodi === 'kosong') aria-current="page" @endif>Belum ada prodi <span>{{ $programTotals[''] }}</span></a>
                @endif
            </nav>
        @endif

        @if ($users->isEmpty())
            <x-kosong judul="Tidak ada yang cocok" ikon="bi-search" class="border-0">
                <p>{{ $search !== '' ? "Tidak ada akun dengan nama, email, atau NIM \"{$search}\"." : 'Belum ada akun dengan peran ini.' }}</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-polos btn-baris">Tampilkan semua</a>
            </x-kosong>
        @else
            <table class="table tabel tabel-susun">
                <thead>
                    <tr>
                        <th scope="col">Pengguna</th>
                        <th scope="col">Peran</th>
                        <th scope="col">Terdaftar</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        {{-- Judul prodi di atas mahasiswa pertamanya --}}
                        @if ($programTotals->isNotEmpty() && ($loop->first || $users[$loop->index - 1]->study_program_id !== $user->study_program_id))
                            <tr class="baris-prodi"><th colspan="4" scope="colgroup">{{ $user->studyProgram ? $user->studyProgram->degree . ' ' . $user->studyProgram->name : 'Belum ada prodi' }}</th></tr>
                        @endif
                        <tr>
                            <td>
                                <div class="nama-data">
                                    <x-avatar :pengguna="$user" />
                                    <div><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small>
                                        @if ($user->studyProgram) <small>{{ $user->nim }}, {{ $user->studyProgram->degree }} {{ $user->studyProgram->name }}</small> @endif</div>
                                </div>
                            </td>
                            <td>
                                <span class="lencana {{ $warna[$user->role] ?? '' }}">{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</span>
                                @unless ($user->is_active)
                                    <span class="lencana">Nonaktif</span>
                                @endunless
                            </td>
                            <td class="text-nowrap">{{ $user->created_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') ?? 'Tidak tercatat' }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="tombol-aksi" aria-label="Edit {{ $user->name }}"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
                                    @if ($user->is(auth()->user()))
                                        <span class="tombol-aksi bg-transparent">Akunmu</span>
                                    @else
                                        @include('admin.users._hapus')
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $users->links() }}
        @endif
    </div>
</main>
@endsection

@php
    $matkul = match ($user->role) {
        'dosen' => $user->taughtCourses()->count(),
        'mahasiswa' => $user->enrolledCourses()->count(),
        default => 0,
    };
    $akibat = "Akun {$user->name} akan dihapus permanen dan tidak bisa masuk lagi.";
    if ($matkul) {
        $akibat .= $user->role === 'dosen'
            ? " {$matkul} mata kuliah yang diampu tetap ada, tapi dosennya jadi kosong."
            : " Namanya juga hilang dari {$matkul} mata kuliah yang diikuti, beserta nilai, tugas, dan kuis yang sudah dikerjakan.";
    }
@endphp
<x-hapus :action="route('admin.users.destroy', $user)" jenis="pengguna" :nama="$user->name" :akibat="$akibat" :penuh="$penuh ?? false" />

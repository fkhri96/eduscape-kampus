@php
    $jumlah = $prodi->courses_count ?? $prodi->courses()->count();
    $akibat = "{$prodi->degree} {$prodi->name} akan dihapus permanen." . ($jumlah ? " {$jumlah} mata kuliah di dalamnya ikut terhapus." : '');
@endphp
<x-hapus :action="route('admin.study-programs.destroy', $prodi)" jenis="program studi" :nama="$prodi->name" :akibat="$akibat" :penuh="$penuh ?? false" />

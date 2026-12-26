<x-hapus :action="route('dosen.courses.materials.destroy', [$course, $material])" jenis="materi" :nama="$material->title"
         :akibat="$material->title . ($material->file_path ? ' beserta filenya' : '') . ' akan dihapus permanen. Mahasiswa tidak bisa membukanya lagi.'"
         :penuh="$penuh ?? false" />

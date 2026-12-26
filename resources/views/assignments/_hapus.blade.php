<x-hapus :action="route('dosen.courses.assignments.destroy', [$course, $assignment])" jenis="tugas" :nama="$assignment->title"
         :akibat="$assignment->title . ' beserta semua file dan nilai pengumpulannya akan dihapus permanen.'" :penuh="$penuh ?? false" />

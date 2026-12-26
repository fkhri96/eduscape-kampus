<x-hapus :action="route('dosen.courses.quizzes.destroy', [$course, $quiz])" jenis="kuis" :nama="$quiz->title"
         :akibat="$quiz->title . ' beserta soal dan semua hasilnya akan dihapus permanen.'" :penuh="$penuh ?? false" />

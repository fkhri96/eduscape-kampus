<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\InitialAccounts;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Jadwal kelas pagi Teknik Informatika, semester ganjil 2026/2027.
// Aman dijalankan ulang: akun, mata kuliah, dan jadwal yang sudah ada tidak digandakan atau ditimpa.
class ScheduleSeeder extends Seeder
{
    // Email dosen belum diketahui, jadi dibuatkan alamat sementara untuk masuk
    private const LECTURERS = [
        'ana' => ['Ana Aniza Karunia, S.Tr.Sos., M.H.', 'ana.aniza'],
        'rodhotun' => ['Rodhotun Nimah, S.H., S.Ag., M.H.', 'rodhotun.nimah'],
        'aziz' => ['Muhammad Abdul Aziz, M.Kom.', 'muhammad.abdul.aziz'],
        'taman' => ['Taman Ginting, S.Kom., M.Eng.', 'taman.ginting'],
        'taufik' => ['Taufik Nurhidayat, M.Kom.', 'taufik.nurhidayat'],
        'dhefi' => ['Dhefi Intan Lukmana, M.Kom.', 'dhefi.intan'],
        'fanie' => ['Fanie Yuniar Krismonita, M.Pd.', 'fanie.yuniar'],
        'kuswinarni' => ['Dra. Kuswinarni, M.Pd.', 'kuswinarni'],
        'rineka' => ['Rineka Brylian Akbar Satriani, S.Pd., M.Pd.', 'rineka.brylian'],
        'sudarno' => ['Sudarno, S.T., M.Eng.', 'sudarno'],
        'yusuf' => ['Yusuf Eko Rohmadi, S.Kom., M.Eng.', 'yusuf.eko'],
        'rima' => ['Rima Alviani, M.Kom.', 'rima.alviani'],
        'donna' => ['Donna Setiawati, S.Kom., M.M.', 'donna.setiawati'],
        'dwi' => ['Dr. Dwi Imroatus Sholikah, S.H., M.H.', 'dwi.imroatus'],
    ];

    // kode => [nama, SKS (kuliah + praktik), semester, dosen, [[hari, mulai, selesai, ruang, kelas], ...]]
    private const COURSES = [
        'MWK60102' => ['Pancasila', 2, 1, 'ana', [[1, '08:30', '10:10', 'F2.1']]],
        'MWK60101' => ['Agama', 2, 1, 'rodhotun', [[1, '10:30', '12:10', 'F2.1']]],
        'TI60102' => ['Pengenalan Pemrograman', 3, 1, 'aziz', [[2, '11:20', '14:40', 'Lab Kom']]],
        'TI60101' => ['Logika Informatika', 3, 1, 'taman', [[3, '13:00', '16:20', 'Lab Jar']]],
        'TI60103' => ['Algoritma Pemrograman', 4, 1, 'taufik', [[4, '08:00', '10:30', 'Lab Kom']]],
        'UBY60102' => ['Pengantar Teknologi Informasi dan Komunikasi', 2, 1, 'dhefi', [[4, '10:30', '12:10', 'Lab Kom']]],
        'MWK60104' => ['Bahasa Indonesia', 2, 1, 'fanie', [[5, '08:00', '09:40', 'F2.1']]],
        'MWK60103' => ['Kewarganegaraan', 2, 1, 'kuswinarni', [[5, '10:00', '11:40', 'F2.1']]],

        'TI60105' => ['Matematika Diskrit', 3, 3, 'rineka', [[1, '08:00', '09:40', 'Lab Jar', 'A'], [1, '09:40', '11:20', 'Lab Jar', 'B']]],
        'TI60106' => ['Sistem Operasi', 3, 3, 'taman', [[2, '08:00', '09:40', 'E1', 'A'], [2, '09:40', '11:20', 'E1', 'B']]],
        'TI60107' => ['Proyek Inovasi', 3, 3, 'sudarno', [[2, '08:00', '09:40', 'CS', 'B'], [2, '09:40', '11:20', 'CS', 'A']]],
        'TI60109' => ['Keamanan Data dan Informasi', 3, 3, 'taman', [[3, '08:00', '09:40', 'E1', 'A'], [3, '09:40', '11:20', 'E1', 'B']]],
        'TI60110' => ['Aljabar Linier', 3, 3, 'rineka', [[4, '08:00', '09:40', 'E1', 'B'], [4, '09:40', '11:20', 'E1', 'A']]],
        'TI60104' => ['Jaringan Komputer', 4, 3, 'yusuf', [[5, '11:20', '14:20', 'Lab Jar', 'A'], [5, '14:20', '17:40', 'Lab Jar', 'B']]],

        'TI60111' => ['Manajemen Proyek Teknologi Informasi', 3, 5, 'rima', [[1, '08:00', '09:40', 'E1', 'B'], [1, '09:40', '11:20', 'E1', 'A']]],
        'TI60118' => ['Internet of Things', 3, 5, 'sudarno', [[1, '08:00', '09:40', 'Lab Kom', 'A'], [1, '09:40', '11:20', 'Lab Kom', 'B']]],
        'TI60114' => ['Riset Teknologi Informasi', 3, 5, 'donna', [[2, '08:00', '09:40', 'Lab Jar', 'B'], [2, '09:40', '11:20', 'Lab Jar', 'A']]],
        'TI60115' => ['Data Mining', 3, 5, 'dhefi', [[2, '08:00', '09:40', 'Lab Kom', 'A'], [2, '09:40', '11:20', 'Lab Kom', 'B']]],
        'TI60116' => ['Network Penetration Testing', 3, 5, 'yusuf', [[3, '08:00', '09:40', 'Lab Jar', 'A'], [3, '09:40', '11:20', 'Lab Jar', 'B']]],
        'TI60117' => ['Pengolahan Citra Digital', 3, 5, 'aziz', [[3, '08:00', '09:40', 'Lab Kom', 'B'], [3, '09:40', '11:20', 'Lab Kom', 'A']]],

        'UBY60104' => ['Kuliah Kerja Nyata', 4, 7, 'taufik', [[1, '08:00', '09:40', 'E1']]],
        'TI60119' => ['Seminar Proposal', 2, 7, 'taman', [[2, '13:00', '14:40', 'E1']]],
        'TI60121' => ['Big Data', 3, 7, 'dhefi', [[3, '09:40', '11:20', 'CS']]],
        'TI60216' => ['Hukum dan Kebijakan Teknologi Informasi', 2, 7, 'dwi', [[3, '13:00', '14:40', 'E1']]],
        'TI60120' => ['Digital Forensik', 3, 7, 'aziz', [[4, '09:40', '11:20', 'Lab Jar']]],
        'TI60112' => ['Pemrosesan Bahasa Alami', 3, 7, 'taufik', [[4, '13:00', '14:40', 'Lab Jar']]],
        'TI60124' => ['Ethical Hacking', 3, 7, 'aziz', [[5, '09:40', '11:20', 'Lab Kom']]],
        'TI60123' => ['Game Development', 3, 7, 'sudarno', [[5, '13:00', '14:40', 'Lab Kom']]],
    ];

    public function run(): void
    {
        $program = StudyProgram::where('name', 'Teknik Informatika')->where('degree', 'S1')->firstOrFail();

        DB::transaction(function () use ($program) {
            $accounts = new InitialAccounts('dosen');

            foreach (self::LECTURERS as $key => [$name, $email]) {
                $lecturers[$key] = User::where('role', 'dosen')->where('name', $name)->first()
                    ?? $accounts->create(['name' => $name, 'email' => "{$email}@eduspace.test"]);
            }

            foreach (self::COURSES as $code => [$name, $credits, $semester, $lecturer, $meetings]) {
                $course = Course::firstOrCreate(['code' => $code], [
                    'study_program_id' => $program->id,
                    'lecturer_id' => $lecturers[$lecturer]->id,
                    'name' => $name,
                    'credits' => $credits,
                    'semester' => $semester,
                ]);

                if ($course->schedules()->doesntExist()) {
                    foreach ($meetings as $meeting) {
                        $course->schedules()->create(array_combine(
                            ['day', 'starts_at', 'ends_at', 'room', 'class_group'], array_pad($meeting, 5, null)
                        ));
                    }
                }
            }

            $accounts->save();
        });
    }
}

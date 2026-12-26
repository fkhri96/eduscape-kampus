<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\InitialAccounts;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Mahasiswa semester 1 dari storage/app/impor/mahasiswa-2026.csv (kolom: nim, nama, prodi).
// File itu berisi data pribadi, jadi sengaja tidak ikut ke GitHub. Aman dijalankan ulang.
class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/impor/mahasiswa-2026.csv');

        if (! is_file($path)) {
            $this->command?->warn("File {$path} tidak ada, jadi mahasiswa tidak dimasukkan.");

            return;
        }

        $rows = array_map('str_getcsv', file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        array_shift($rows);
        $programs = StudyProgram::where('degree', 'S1')->pluck('id', 'name');

        DB::transaction(function () use ($rows, $programs) {
            $accounts = new InitialAccounts('mahasiswa');

            foreach ($rows as [$nim, $name, $program]) {
                $programId = $programs[$program] ?? throw new \RuntimeException("Prodi {$program} tidak ada di database.");

                if (User::where('nim', $nim)->doesntExist()) {
                    // Email mahasiswa belum diketahui, jadi NIM dipakai sebagai alamat sementara untuk masuk
                    $accounts->create([
                        'name' => mb_convert_case($name, MB_CASE_TITLE),
                        'nim' => $nim,
                        'email' => strtolower($nim) . '@eduspace.test',
                        'study_program_id' => $programId,
                    ]);
                }
            }

            // Didaftarkan ke mata kuliah semester 1 yang sudah punya jadwal: yang wajib untuk semua prodi, sisanya untuk prodinya sendiri
            $students = User::whereIn('nim', array_column($rows, 0))->get();
            foreach (Course::where('semester', 1)->has('schedules')->get() as $course) {
                $participants = $course->is_general ? $students : $students->where('study_program_id', $course->study_program_id);
                $course->students()->syncWithoutDetaching($participants->modelKeys());
            }

            $accounts->save();
        });
    }
}

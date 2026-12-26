<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    /**
     * Fakultas dan prodi Universitas Boyolali.
     * Sumber: https://pmb.uby.ac.id dan https://uby.ac.id (dibaca 26 Desember 2026).
     * Kode prodi adalah singkatan buatan sendiri, bukan kode resmi PDDikti.
     */
    public function run(): void
    {
        $data = [
            ['FH', 'Fakultas Hukum', [
                ['IH', 'Ilmu Hukum', 'S1'],
                ['MH', 'Hukum', 'S2'],
            ]],
            ['FEB', 'Fakultas Ekonomika dan Bisnis', [
                ['AK', 'Akuntansi', 'S1'],
                ['MN', 'Manajemen', 'S1'],
                ['MM', 'Manajemen', 'S2'],
            ]],
            ['FPP', 'Fakultas Pertanian dan Peternakan', [
                ['AG', 'Agroteknologi', 'S1'],
                ['PT', 'Peternakan', 'S1'],
            ]],
            ['FKTI', 'Fakultas Komunikasi dan Teknik Informatika', [
                ['IK', 'Ilmu Komunikasi', 'S1'],
                ['TI', 'Teknik Informatika', 'S1'],
            ]],
        ];

        // firstOrCreate: aman dijalankan ulang, data yang sudah diedit admin tidak ditimpa
        foreach ($data as [$kode, $nama, $daftarProdi]) {
            $faculty = Faculty::firstOrCreate(['code' => $kode], ['name' => $nama]);

            foreach ($daftarProdi as [$kodeProdi, $namaProdi, $jenjang]) {
                StudyProgram::firstOrCreate(
                    ['code' => $kodeProdi],
                    ['faculty_id' => $faculty->id, 'name' => $namaProdi, 'degree' => $jenjang]
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator EduSpace',
                'email' => 'admin@eduspace.test',
                'role' => 'admin',
                'nim' => null,
                'nidn' => null,
                'password' => Hash::make('Admin12345'),
                'is_active' => true,
            ],
            [
                'name' => 'Dosen EduSpace',
                'email' => 'dosen@eduspace.test',
                'role' => 'dosen',
                'nim' => null,
                'nidn' => '10010001',
                'password' => Hash::make('Dosen12345'),
                'is_active' => true,
            ],
            [
                'name' => 'Mahasiswa EduSpace',
                'email' => 'mahasiswa@eduspace.test',
                'role' => 'mahasiswa',
                'nim' => '23010001',
                'nidn' => null,
                'password' => Hash::make('Mhs12345'),
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}

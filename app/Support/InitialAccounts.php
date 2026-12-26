<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

// Akun yang dibuat sekaligus banyak. Tiap akun mendapat password acak,
// daftarnya ditulis ke storage/app/akun-awal yang tidak ikut ke GitHub.
class InitialAccounts
{
    // Tanpa huruf dan angka yang mirip, supaya mudah disalin dari kertas
    private const LETTERS = 'abcdefghjkmnpqrstuvwxyz23456789';

    private array $rows = [];

    public function __construct(private string $role)
    {
    }

    public function create(array $data): User
    {
        $password = '';
        for ($i = 0; $i < 10; $i++) {
            $password .= self::LETTERS[random_int(0, strlen(self::LETTERS) - 1)];
        }

        $user = User::create($data + ['role' => $this->role, 'is_active' => true, 'password' => $password]);
        $this->rows[] = [$user->name, $user->nim, $user->email, $password];

        return $user;
    }

    public function save(): void
    {
        if (! $this->rows) {
            return;
        }

        $file = fopen('php://temp', 'r+');
        foreach ([['Nama', 'NIM', 'Email', 'Password awal'], ...$this->rows] as $row) {
            fputcsv($file, $row, ';');
        }
        rewind($file);

        // Nama file memakai waktu, supaya daftar yang lama tidak tertimpa
        $path = "akun-awal/{$this->role}-" . now('Asia/Jakarta')->format('Ymd-His') . '.csv';
        if (! Storage::disk('local')->put($path, "\xEF\xBB\xBF" . stream_get_contents($file))) {
            throw new \RuntimeException('Daftar password awal gagal ditulis, jadi akunnya tidak dibuat.');
        }
    }
}

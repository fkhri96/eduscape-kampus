<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel faculties dengan hapus otomatis (cascade)
            $table->foreignId('faculty_id')->constrained('faculties')->onDelete('cascade');
            $table->string('name'); // Nama Prodi (Contoh: Teknik Informatika)
            $table->string('code')->unique(); // Kode Prodi (Contoh: IF)
            $table->string('degree'); // Jenjang (Contoh: S1, D3)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};

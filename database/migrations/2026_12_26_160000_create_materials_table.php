<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Materi pembelajaran yang dibagikan dosen di mata kuliahnya
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('meeting'); // Pertemuan ke berapa
            $table->string('title');
            $table->text('description')->nullable();
            // Satu materi punya file, tautan, atau keduanya
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable(); // Nama asli, dipakai saat diunduh
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('link', 2048)->nullable();
            $table->timestamps();
            $table->index(['course_id', 'meeting']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};

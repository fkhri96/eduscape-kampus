<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day'); // 1 = Senin, 7 = Minggu
            $table->time('starts_at');
            $table->time('ends_at');
            $table->string('room', 50)->nullable();
            $table->string('class_group', 10)->nullable(); // Kelas A atau B kalau satu mata kuliah dibagi
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('study_program_id'));
        Schema::dropIfExists('course_schedules');
    }
};

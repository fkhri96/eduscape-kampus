<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bobot nilai dalam persen, jumlahnya selalu 100
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedTinyInteger('assignment_weight')->default(30);
            $table->unsignedTinyInteger('midterm_weight')->default(30);
            $table->unsignedTinyInteger('final_weight')->default(40);
        });

        // Nilai 0 sampai 100, kosong berarti belum dinilai
        Schema::table('course_user', function (Blueprint $table) {
            $table->decimal('assignment_score', 5, 2)->nullable();
            $table->decimal('midterm_score', 5, 2)->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('course_user', fn (Blueprint $table) => $table->dropColumn(['assignment_score', 'midterm_score', 'final_score']));
        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn(['assignment_weight', 'midterm_weight', 'final_weight']));
    }
};

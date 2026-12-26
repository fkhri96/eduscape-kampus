<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// Siapa yang boleh membuka isi sebuah mata kuliah
class CoursePolicy
{
    // Dosen pengampunya
    public function teach(User $user, Course $course): Response
    {
        return $course->lecturer_id === $user->id
            ? Response::allow()
            : Response::deny('Kamu bukan pengampu mata kuliah ini.');
    }

    // Mahasiswa pesertanya
    public function attend(User $user, Course $course): Response
    {
        return $course->students()->whereKey($user->id)->exists()
            ? Response::allow()
            : Response::deny('Kamu bukan peserta mata kuliah ini.');
    }

    // File materi dibuka lewat alamat yang sama oleh dosen dan mahasiswa
    public function openMaterial(User $user, Course $course): Response
    {
        return $this->teach($user, $course)->allowed() ? Response::allow() : $this->attend($user, $course);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

// Tugas. Dosen membuat dan menilainya, mahasiswa mengumpulkannya. Hak aksesnya diatur di CoursePolicy lewat rute.
class AssignmentController extends Controller
{
    public function create(Course $course)
    {
        return view('assignments.create', ['course' => $course, 'assignment' => new Assignment()]);
    }

    public function store(Request $request, Course $course)
    {
        $assignment = $course->assignments()->make();
        $assignment->saveWithFile($request, $this->validateAssignment($request, $assignment), 'tugas');

        return redirect()->route('dosen.courses.work.index', $course)->with('success', 'Tugas berhasil dibuat.');
    }

    // Isi tugas dan pengumpulan semua peserta
    public function show(Course $course, Assignment $assignment)
    {
        return view('assignments.show', [
            'course' => $course,
            'assignment' => $assignment,
            'students' => $course->students()->orderBy('name')->get(),
            'submissions' => $assignment->submissions->keyBy('user_id'),
        ]);
    }

    public function edit(Course $course, Assignment $assignment)
    {
        return view('assignments.edit', compact('course', 'assignment'));
    }

    public function update(Request $request, Course $course, Assignment $assignment)
    {
        $assignment->saveWithFile($request, $this->validateAssignment($request, $assignment), 'tugas');

        return redirect()->route('dosen.courses.assignments.show', [$course, $assignment])->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Course $course, Assignment $assignment)
    {
        $assignment->delete();

        return redirect()->route('dosen.courses.work.index', $course)->with('success', 'Tugas berhasil dihapus.');
    }

    public function grade(Request $request, Course $course, Assignment $assignment)
    {
        $data = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,100'],
            'feedback' => ['nullable', 'array'],
            'feedback.*' => ['nullable', 'string', 'max:1000'],
        ], [
            'scores.*.*' => 'Isi 0 sampai 100, maksimal 2 angka desimal.',
            'feedback.*.*' => 'Catatan maksimal 1000 karakter.',
        ]);

        // Hanya pengumpulan tugas ini yang disimpan, kiriman lain diabaikan
        foreach ($assignment->submissions as $submission) {
            if (array_key_exists($submission->id, $data['scores'])) {
                $submission->update([
                    'score' => $data['scores'][$submission->id],
                    'feedback' => $data['feedback'][$submission->id] ?? null,
                ]);
            }
        }

        return redirect()->route('dosen.courses.assignments.show', [$course, $assignment])->with('success', 'Nilai tugas berhasil disimpan.');
    }

    // ===== Mahasiswa =====

    public function open(Request $request, Course $course, Assignment $assignment)
    {
        return view('assignments.open', [
            'course' => $course,
            'assignment' => $assignment,
            'submission' => $this->ownSubmission($request, $assignment),
        ]);
    }

    // Mengumpulkan atau mengganti. Setelah dinilai tidak bisa diganti lagi.
    public function submit(Request $request, Course $course, Assignment $assignment)
    {
        $submission = $this->ownSubmission($request, $assignment);
        $back = redirect()->route('mahasiswa.assignments.show', [$course, $assignment]);

        if ($submission->score !== null) {
            return $back->with('error', 'Tugas ini sudah dinilai, jadi tidak bisa diganti lagi.');
        }

        $rules = Submission::attachmentRules();
        array_unshift($rules['file'], Rule::requiredIf(! $request->filled('link') && ! $request->filled('note') && ! $submission->keepsFile($request)));

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:10000'],
            ...$rules,
        ], [
            'file.required' => 'Isi minimal salah satu: tulisan, file, atau tautan.',
            'note.max' => 'Tulisan maksimal 10.000 karakter.',
            'link.max' => 'Tautan maksimal 2048 karakter.',
            ...Submission::attachmentMessages(),
        ]);

        $submission->saveWithFile($request, Arr::only($data, ['note', 'link']) + ['submitted_at' => now()], 'tugas');

        return $back->with('success', 'Tugas berhasil dikumpulkan.');
    }

    // ===== File =====

    public function file(Assignment $assignment)
    {
        $this->authorize('openMaterial', $assignment->course);

        return $assignment->fileResponse();
    }

    // Hanya pemiliknya dan dosen pengampu
    public function submissionFile(Request $request, Submission $submission)
    {
        if ($submission->user_id !== $request->user()->id) {
            $this->authorize('teach', $submission->assignment->course);
        }

        return $submission->fileResponse();
    }

    private function ownSubmission(Request $request, Assignment $assignment): Submission
    {
        return $assignment->submissions()->where('user_id', $request->user()->id)->first()
            ?? $assignment->submissions()->make()->forceFill(['user_id' => $request->user()->id]);
    }

    private function validateAssignment(Request $request, Assignment $assignment): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'due_at' => $assignment->dueRules(),
            ...Assignment::attachmentRules(),
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'due_at.date_format' => 'Isi tanggal dan jamnya.',
            ...Assignment::attachmentMessages(),
        ], ['title' => 'Judul', 'description' => 'Petunjuk', 'due_at' => 'Batas waktu', 'link' => 'Tautan']);

        return ['due_at' => Assignment::parseDue($data['due_at'])] + Arr::only($data, ['title', 'description', 'link']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AssessmentKind;
use App\Enums\LessonKind;
use App\Enums\RegistrationStatus;
use App\Enums\SubmissionStatus;
use App\Models\Assessment;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Lesson;
use App\Models\TrainingBatch;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Services\AssessmentService;
use App\Services\AuditLogger;
use App\Services\PrivateFileService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LearningAdminController extends BaseAdminController
{
    public function lessons(): View
    {
        $lessons = Lesson::query()
            ->with('batch.program')
            ->orderBy('batch_id')
            ->orderBy('sort_order')
            ->paginate(15);

        $batches = TrainingBatch::query()->with('program')->orderByDesc('start_date')->get();

        return $this->renderAdmin('lessons', 'Materi Pembelajaran', [
            'lessons' => $lessons,
            'batches' => $batches,
            'lessonKinds' => LessonKind::cases(),
        ]);
    }

    public function storeLesson(Request $request, PrivateFileService $files): RedirectResponse
    {
        $data = $this->validateLesson($request);
        $stored = ['path' => null, 'name' => null];

        if ($request->hasFile('lesson_file')) {
            try {
                $stored = $files->storeLessonMaterial($request->file('lesson_file'));
            } catch (DomainException $e) {
                return back()->withErrors(['admin' => $e->getMessage()]);
            }
        }

        Lesson::create([
            'batch_id' => $data['batch_id'],
            'module_title' => $data['module_title'],
            'title' => $data['title'],
            'kind' => $data['kind'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published'),
            'body' => $data['body'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'file_path' => $stored['path'],
            'file_name' => $stored['name'],
        ]);

        return back()->with('admin_flash', "Materi {$data['title']} berhasil ditambahkan.");
    }

    public function updateLesson(Request $request, Lesson $lesson, PrivateFileService $files): RedirectResponse
    {
        $data = $this->validateLesson($request);
        $filePath = $lesson->file_path;
        $fileName = $lesson->file_name;

        if ($request->hasFile('lesson_file')) {
            try {
                $stored = $files->storeLessonMaterial($request->file('lesson_file'));
            } catch (DomainException $e) {
                return back()->withErrors(['admin' => $e->getMessage()]);
            }

            if ($lesson->file_path) {
                Storage::disk('local')->delete(basename($lesson->file_path));
            }
            $filePath = $stored['path'];
            $fileName = $stored['name'];
        }

        $lesson->update([
            'batch_id' => $data['batch_id'],
            'module_title' => $data['module_title'],
            'title' => $data['title'],
            'kind' => $data['kind'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published'),
            'body' => $data['body'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);

        return back()->with('admin_flash', "Materi {$lesson->title} berhasil diperbarui.");
    }

    public function destroyLesson(Lesson $lesson): RedirectResponse
    {
        if ($lesson->file_path) {
            Storage::disk('local')->delete(basename($lesson->file_path));
        }
        $lesson->delete();

        return back()->with('admin_flash', 'Materi pembelajaran dihapus.');
    }

    public function assignments(): View
    {
        $assignments = Assignment::query()
            ->with('batch.program')
            ->withCount('submissions')
            ->orderByDesc('due_at')
            ->paginate(15);

        $batches = TrainingBatch::query()->with('program')->orderByDesc('start_date')->get();

        return $this->renderAdmin('assignments', 'Tugas & Praktik', compact('assignments', 'batches'));
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $data = $this->validateAssignment($request);
        $data['is_published'] = $request->boolean('is_published');
        Assignment::create($data);

        return back()->with('admin_flash', "Tugas {$data['title']} berhasil dibuat.");
    }

    public function updateAssignment(Request $request, Assignment $assignment): RedirectResponse
    {
        $data = $this->validateAssignment($request);
        $data['is_published'] = $request->boolean('is_published');
        $assignment->update($data);

        return back()->with('admin_flash', "Tugas {$assignment->title} berhasil diperbarui.");
    }

    public function destroyAssignment(Assignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('admin_flash', 'Tugas dihapus.');
    }

    public function submissions(Request $request): View
    {
        $statusFilter = (string) $request->query('status', '');

        $submissions = AssignmentSubmission::query()
            ->with(['assignment.batch.program', 'user'])
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('submitted_at')
            ->paginate(15)
            ->withQueryString();

        return $this->renderAdmin('submissions', 'Penilaian Tugas', [
            'submissions' => $submissions,
            'statusFilter' => $statusFilter,
            'statuses' => SubmissionStatus::cases(),
        ]);
    }

    public function gradeSubmission(
        Request $request,
        AssignmentSubmission $submission,
        AuditLogger $audit,
    ): RedirectResponse {
        $data = $request->validate([
            'status' => ['required', Rule::in([SubmissionStatus::Passed->value, SubmissionStatus::Revision->value])],
            'feedback' => ['nullable', 'string', 'max:4000'],
        ]);

        $submission->update([
            'status' => SubmissionStatus::from($data['status']),
            'feedback' => $data['feedback'] ?: null,
        ]);

        $submission->user->notify(new PortalNotice(
            'Tugas sudah dinilai',
            'Lihat hasil dan masukan instruktur di Pusat Belajar.',
            'learning',
        ));

        $audit->log('assessment.graded', $request->user(), $submission->id, [
            'submission_status' => $data['status'],
        ]);

        return back()->with('admin_flash', 'Penilaian tugas tersimpan.');
    }

    public function assessments(): View
    {
        $assessments = Assessment::query()
            ->with(['batch.program', 'questions'])
            ->withCount('attempts')
            ->orderByDesc('opens_at')
            ->paginate(12);

        $batches = TrainingBatch::query()->with('program')->orderByDesc('start_date')->get();

        $participantsByBatch = [];
        foreach ($batches as $batch) {
            $participantsByBatch[$batch->id] = User::query()
                ->whereHas('registrations', fn ($q) => $q
                    ->where('batch_id', $batch->id)
                    ->where('status', RegistrationStatus::Approved->value)
                )
                ->orderBy('name')
                ->get(['id', 'name', 'email']);
        }

        return $this->renderAdmin('assessments', 'Evaluasi & Soal', [
            'assessments' => $assessments,
            'batches' => $batches,
            'kinds' => AssessmentKind::cases(),
            'participantsByBatch' => $participantsByBatch,
        ]);
    }

    public function storeAssessment(Request $request): RedirectResponse
    {
        $data = $this->validateAssessment($request);

        DB::transaction(function () use ($data, $request): void {
            $assessment = Assessment::create([
                'batch_id' => $data['batch_id'],
                'title' => $data['title'],
                'kind' => $data['kind'],
                'duration_minutes' => $data['duration_minutes'],
                'opens_at' => $data['opens_at'],
                'closes_at' => $data['closes_at'],
                'pass_score' => $data['pass_score'],
                'reveal_answers' => $request->boolean('reveal_answers'),
                'is_published' => $request->boolean('is_published'),
                'instructions' => $data['instructions'] ?? null,
            ]);

            $this->syncQuestions($assessment, $data['questions'] ?? []);
        });

        return back()->with('admin_flash', "Evaluasi {$data['title']} berhasil dibuat.");
    }

    public function updateAssessment(Request $request, Assessment $assessment): RedirectResponse
    {
        $data = $this->validateAssessment($request);

        DB::transaction(function () use ($assessment, $data, $request): void {
            $assessment->update([
                'batch_id' => $data['batch_id'],
                'title' => $data['title'],
                'kind' => $data['kind'],
                'duration_minutes' => $data['duration_minutes'],
                'opens_at' => $data['opens_at'],
                'closes_at' => $data['closes_at'],
                'pass_score' => $data['pass_score'],
                'reveal_answers' => $request->boolean('reveal_answers'),
                'is_published' => $request->boolean('is_published'),
                'instructions' => $data['instructions'] ?? null,
            ]);

            if (! $assessment->attempts()->exists() && $request->has('sync_questions')) {
                $this->syncQuestions($assessment, $data['questions'] ?? []);
            }
        });

        return back()->with('admin_flash', "Evaluasi {$assessment->title} berhasil diperbarui.");
    }

    public function destroyAssessment(Assessment $assessment): RedirectResponse
    {
        if ($assessment->attempts()->exists()) {
            return back()->withErrors(['admin' => 'Evaluasi yang sudah memiliki percobaan peserta tidak dapat dihapus.']);
        }

        $assessment->delete();

        return back()->with('admin_flash', 'Evaluasi dihapus.');
    }

    public function gradePractical(
        Request $request,
        Assessment $assessment,
        AssessmentService $service,
    ): RedirectResponse {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:4000'],
        ]);

        try {
            $participant = User::findOrFail($data['user_id']);
            $service->gradePractical(
                $request->user(),
                $assessment,
                $participant,
                (float) $data['score'],
                (string) ($data['feedback'] ?? ''),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['admin' => $e->getMessage()]);
        }

        return back()->with('admin_flash', "Nilai praktik {$participant->name} berhasil disimpan.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLesson(Request $request): array
    {
        return $request->validate([
            'batch_id' => ['required', 'integer', 'exists:training_batches,id'],
            'module_title' => ['required', 'string', 'max:180'],
            'title' => ['required', 'string', 'max:200'],
            'kind' => ['required', Rule::enum(LessonKind::class)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'body' => ['nullable', 'string', 'max:20000'],
            'video_url' => ['nullable', 'url:https', 'max:500'],
            'lesson_file' => ['nullable', 'file', 'mimes:pdf,mp4,pptx', 'max:204800'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAssignment(Request $request): array
    {
        return $request->validate([
            'batch_id' => ['required', 'integer', 'exists:training_batches,id'],
            'title' => ['required', 'string', 'max:200'],
            'due_at' => ['nullable', 'date'],
            'instructions' => ['required', 'string', 'max:10000'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAssessment(Request $request): array
    {
        return $request->validate([
            'batch_id' => ['required', 'integer', 'exists:training_batches,id'],
            'title' => ['required', 'string', 'max:200'],
            'kind' => ['required', Rule::enum(AssessmentKind::class)],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'opens_at' => ['required', 'date'],
            'closes_at' => ['required', 'date', 'after:opens_at'],
            'pass_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'instructions' => ['nullable', 'string', 'max:10000'],
            'questions' => ['nullable', 'array'],
            'questions.*.question' => ['required_with:questions', 'string', 'max:2000'],
            'questions.*.options_text' => ['required_with:questions', 'string', 'max:4000'],
            'questions.*.correct_option' => ['required_with:questions', 'integer', 'min:0', 'max:20'],
            'questions.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function syncQuestions(Assessment $assessment, array $rows): void
    {
        $assessment->questions()->delete();

        foreach ($rows as $index => $row) {
            $options = array_values(array_filter(
                array_map('trim', preg_split('/\r?\n/', (string) ($row['options_text'] ?? '')) ?: []),
                fn (string $opt) => $opt !== ''
            ));

            if ($options === []) {
                continue;
            }

            $correctIndex = min((int) ($row['correct_option'] ?? 0), count($options) - 1);

            $assessment->questions()->create([
                'question' => trim((string) $row['question']),
                'options_json' => $options,
                'correct_option' => max(0, $correctIndex),
                'sort_order' => (int) ($row['sort_order'] ?? ($index + 1)),
            ]);
        }
    }
}

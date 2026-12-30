<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BatchStatus;
use App\Enums\DeliveryMethod;
use App\Models\Instructor;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\TrainingSession;
use App\Services\AttendanceService;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogAdminController extends BaseAdminController
{
    public function programs(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $programs = TrainingProgram::query()
            ->with(['detail', 'instructors'])
            ->withCount('batches')
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
            ))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $instructors = Instructor::query()->orderBy('name')->get(['id', 'name']);

        return $this->renderAdmin('programs', 'Program Pelatihan', [
            'programs' => $programs,
            'instructors' => $instructors,
            'methods' => DeliveryMethod::cases(),
            'search' => $search,
        ]);
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);

        DB::transaction(function () use ($data, $request): void {
            $program = TrainingProgram::create([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'subtitle' => $data['subtitle'],
                'category' => $data['category'],
                'sort_order' => $data['sort_order'],
                'image' => $data['image'],
                'description' => $data['description'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncProgramRelations($program, $data);
        });

        return back()->with('admin_flash', "Program {$data['title']} berhasil ditambahkan.");
    }

    public function updateProgram(Request $request, TrainingProgram $program): RedirectResponse
    {
        $data = $this->validateProgram($request, $program);

        DB::transaction(function () use ($program, $data, $request): void {
            $program->update([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'subtitle' => $data['subtitle'],
                'category' => $data['category'],
                'sort_order' => $data['sort_order'],
                'image' => $data['image'],
                'description' => $data['description'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncProgramRelations($program, $data);
        });

        return back()->with('admin_flash', "Program {$program->title} berhasil diperbarui.");
    }

    public function destroyProgram(TrainingProgram $program): RedirectResponse
    {
        if ($program->batches()->exists()) {
            return back()->withErrors([
                'admin' => 'Program yang masih memiliki jadwal batch tidak dapat dihapus.',
            ]);
        }

        $title = $program->title;
        $program->delete();

        return back()->with('admin_flash', "Program {$title} dihapus.");
    }

    public function batches(Request $request): View
    {
        $statusFilter = (string) $request->query('status', '');

        $batches = TrainingBatch::query()
            ->with(['program', 'setting'])
            ->withCount('registrations')
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('start_date')
            ->paginate(15)
            ->withQueryString();

        $programs = TrainingProgram::query()->orderBy('sort_order')->get(['slug', 'title']);

        return $this->renderAdmin('batches', 'Jadwal & Batch', [
            'batches' => $batches,
            'programs' => $programs,
            'statusFilter' => $statusFilter,
            'statuses' => BatchStatus::cases(),
            'methods' => DeliveryMethod::cases(),
        ]);
    }

    public function storeBatch(Request $request): RedirectResponse
    {
        $data = $this->validateBatch($request);

        DB::transaction(function () use ($data): void {
            $batch = TrainingBatch::create([
                'program_slug' => $data['program_slug'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'delivery_format' => $data['delivery_format'],
                'location' => $data['location'] ?? null,
                'status' => $data['status'],
            ]);

            $this->saveBatchSetting($batch, $data);
        });

        return back()->with('admin_flash', 'Batch pelatihan baru berhasil dibuat.');
    }

    public function updateBatch(Request $request, TrainingBatch $batch): RedirectResponse
    {
        $data = $this->validateBatch($request);

        DB::transaction(function () use ($batch, $data): void {
            $batch->update([
                'program_slug' => $data['program_slug'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'delivery_format' => $data['delivery_format'],
                'location' => $data['location'] ?? null,
                'status' => $data['status'],
            ]);

            $this->saveBatchSetting($batch, $data);
        });

        return back()->with('admin_flash', 'Detail batch pelatihan berhasil diperbarui.');
    }

    public function destroyBatch(TrainingBatch $batch): RedirectResponse
    {
        if ($batch->registrations()->exists()) {
            return back()->withErrors([
                'admin' => 'Batch yang sudah memiliki pendaftaran peserta tidak dapat dihapus.',
            ]);
        }

        $batch->delete();

        return back()->with('admin_flash', 'Batch pelatihan dihapus.');
    }

    public function sessions(): View
    {
        $sessions = TrainingSession::query()
            ->with(['batch.program', 'instructor'])
            ->orderByDesc('starts_at')
            ->paginate(15);

        $batches = TrainingBatch::query()->with('program')->orderByDesc('start_date')->get();
        $instructors = Instructor::query()->orderBy('name')->get(['id', 'name']);

        return $this->renderAdmin('sessions', 'Sesi & Presensi', [
            'sessions' => $sessions,
            'batches' => $batches,
            'instructors' => $instructors,
            'methods' => DeliveryMethod::cases(),
        ]);
    }

    public function storeSession(Request $request): RedirectResponse
    {
        $data = $this->validateSession($request);
        TrainingSession::create($data);

        return back()->with('admin_flash', 'Sesi pelatihan berhasil ditambahkan.');
    }

    public function updateSession(Request $request, TrainingSession $session): RedirectResponse
    {
        $data = $this->validateSession($request);
        $session->update($data);

        return back()->with('admin_flash', 'Sesi pelatihan berhasil diperbarui.');
    }

    public function destroySession(TrainingSession $session): RedirectResponse
    {
        $session->delete();

        return back()->with('admin_flash', 'Sesi pelatihan dihapus.');
    }

    public function openAttendance(
        Request $request,
        TrainingSession $session,
        AttendanceService $attendance,
    ): RedirectResponse {
        $data = $request->validate([
            'opens_at' => ['required', 'date'],
            'closes_at' => ['required', 'date', 'after:opens_at'],
        ]);

        try {
            $url = $attendance->openSession(
                $request->user(),
                $session,
                CarbonImmutable::parse($data['opens_at']),
                CarbonImmutable::parse($data['closes_at']),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['admin' => $e->getMessage()]);
        }

        return back()
            ->with('admin_flash', 'Presensi sesi berhasil dibuka.')
            ->with('attendance_link', $url);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request, ?TrainingProgram $program = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('training_programs', 'slug')->ignore($program?->id),
            ],
            'subtitle' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65000'],
            'image' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:5000'],
            'instructor_ids' => ['nullable', 'array'],
            'instructor_ids.*' => ['integer', 'exists:instructors,id'],
            'level' => ['nullable', 'string', 'max:80'],
            'duration' => ['nullable', 'string', 'max:100'],
            'method' => ['nullable', Rule::enum(DeliveryMethod::class)],
            'objectives' => ['nullable', 'string', 'max:5000'],
            'curriculum' => ['nullable', 'string', 'max:10000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'audience' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncProgramRelations(TrainingProgram $program, array $data): void
    {
        $program->instructors()->sync($data['instructor_ids'] ?? []);

        $program->detail()->updateOrCreate(
            ['program_slug' => $program->slug],
            [
                'level' => $data['level'] ?? null,
                'duration' => $data['duration'] ?? null,
                'method' => $data['method'] ?? null,
                'objectives' => $data['objectives'] ?? null,
                'curriculum' => $data['curriculum'] ?? null,
                'requirements' => $data['requirements'] ?? null,
                'audience' => $data['audience'] ?? null,
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBatch(Request $request): array
    {
        return $request->validate([
            'program_slug' => ['required', 'string', 'exists:training_programs,slug'],
            'status' => ['required', Rule::enum(BatchStatus::class)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'delivery_format' => ['required', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:180'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'registration_deadline' => ['nullable', 'date'],
            'method' => ['nullable', Rule::enum(DeliveryMethod::class)],
            'payment_instructions' => ['nullable', 'string', 'max:4000'],
            'equipment' => ['nullable', 'string', 'max:4000'],
            'practical_info' => ['nullable', 'string', 'max:4000'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveBatchSetting(TrainingBatch $batch, array $data): void
    {
        $batch->setting()->updateOrCreate(
            ['batch_id' => $batch->id],
            [
                'capacity' => $data['capacity'] ?? null,
                'price' => $data['price'] ?? null,
                'registration_deadline' => $data['registration_deadline'] ?: null,
                'method' => $data['method'] ?: null,
                'payment_instructions' => $data['payment_instructions'] ?? null,
                'equipment' => $data['equipment'] ?? null,
                'practical_info' => $data['practical_info'] ?? null,
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSession(Request $request): array
    {
        return $request->validate([
            'batch_id' => ['required', 'integer', 'exists:training_batches,id'],
            'instructor_id' => ['nullable', 'integer', 'exists:instructors,id'],
            'title' => ['required', 'string', 'max:200'],
            'method' => ['required', Rule::enum(DeliveryMethod::class)],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'meeting_url' => ['nullable', 'url:https', 'max:500'],
        ]);
    }
}

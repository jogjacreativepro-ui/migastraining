<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Enums\RegistrationStatus;
use App\Enums\SubmissionStatus;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\ParticipantProfile;
use App\Models\Registration;
use App\Models\TrainingBatch;
use App\Models\TrainingSession;
use App\Models\User;
use App\Services\AssessmentService;
use App\Services\AttendanceService;
use App\Services\PrivateFileService;
use App\Services\ProgressService;
use App\Services\RegistrationService;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * @var array<string, array{label: string, icon: string}>
     */
    private const NAVIGATION = [
        'overview' => ['label' => 'Ringkasan', 'icon' => 'house'],
        'training' => ['label' => 'Pelatihan Saya', 'icon' => 'book-open'],
        'registrations' => ['label' => 'Pendaftaran', 'icon' => 'clipboard-list'],
        'learning' => ['label' => 'Pusat Belajar', 'icon' => 'file-text'],
        'schedule' => ['label' => 'Jadwal Saya', 'icon' => 'calendar'],
        'attendance' => ['label' => 'Kehadiran', 'icon' => 'check-square'],
        'assessments' => ['label' => 'Evaluasi', 'icon' => 'shield-check'],
        'certificates' => ['label' => 'Sertifikat', 'icon' => 'award'],
        'notifications' => ['label' => 'Notifikasi', 'icon' => 'bell'],
        'profile' => ['label' => 'Profil Saya', 'icon' => 'user'],
    ];

    public function show(Request $request, ProgressService $progress, AssessmentService $assessmentService, string $view = 'overview'): View
    {
        abort_unless(array_key_exists($view, self::NAVIGATION), 404);

        $user = $request->user();
        $enrollments = Enrollment::query()
            ->with(['registration.batch.program.instructors' => fn ($q) => $q->where('is_published', true)])
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->whereHas('registration', fn ($q) => $q
                ->where('user_id', $user->id)
                ->where('status', RegistrationStatus::Approved->value)
            )
            ->get()
            ->sortByDesc(fn (Enrollment $e) => $e->registration->batch->start_date)
            ->values();

        $notices = $user->notifications()->latest()->limit(5)->get();
        $unreadCount = $user->unreadNotifications()->count();

        $data = [
            'pageTitle' => self::NAVIGATION[$view]['label'].' — Portal Peserta',
            'view' => $view,
            'navigation' => self::NAVIGATION,
            'user' => $user,
            'enrollments' => $enrollments,
            'notices' => $notices,
            'unreadCount' => $unreadCount,
        ];

        $batchIds = $enrollments->pluck('registration.batch_id')->all();

        if ($view === 'overview') {
            $pendingCount = Registration::query()
                ->where('user_id', $user->id)
                ->whereIn('status', [RegistrationStatus::Pending->value, RegistrationStatus::UnderReview->value])
                ->count();

            $active = 0;
            $upcoming = 0;
            $done = 0;
            $total = 0;

            foreach ($enrollments as $en) {
                $batch = $en->registration->batch;
                if ($batch->start_date->gt(today())) {
                    $upcoming++;
                } elseif ($batch->end_date->gte(today()) && $en->status === EnrollmentStatus::Active) {
                    $active++;
                }
                $pr = $progress->forBatch($user, $batch);
                $done += $pr['done'];
                $total += $pr['total'];
            }

            $data += compact('pendingCount', 'active', 'upcoming', 'done', 'total');
        } elseif ($view === 'training') {
            $data['progressByBatch'] = $enrollments->mapWithKeys(
                fn (Enrollment $en) => [$en->registration->batch_id => $progress->forBatch($user, $en->registration->batch)]
            );
        } elseif ($view === 'registrations') {
            $data['registrations'] = Registration::query()
                ->with(['batch.program', 'batch.setting'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } elseif ($view === 'learning') {
            $batchId = $request->integer('batch');
            $data['selectedBatch'] = null;

            if ($batchId > 0) {
                $progress->authorizeBatch($user, $batchId);
                $batch = TrainingBatch::query()->with(['program', 'setting'])->findOrFail($batchId);

                $completedLessonIds = DB::table('lesson_completions')
                    ->where('user_id', $user->id)
                    ->pluck('completed_at', 'lesson_id');

                $lessons = $batch->lessons()->where('is_published', true)->get();
                $assignments = $batch->assignments()
                    ->where('is_published', true)
                    ->with(['submissions' => fn ($q) => $q->where('user_id', $user->id)])
                    ->get();

                $data['selectedBatch'] = $batch;
                $data['batchProgress'] = $progress->forBatch($user, $batch);
                $data['lessons'] = $lessons;
                $data['completedLessonIds'] = $completedLessonIds;
                $data['assignments'] = $assignments;
                $data['openLessonId'] = $request->integer('lesson');
            }
        } elseif ($view === 'schedule') {
            $sessions = TrainingSession::query()
                ->with(['batch.program', 'instructor'])
                ->whereIn('batch_id', $batchIds)
                ->orderBy('starts_at')
                ->get();

            $monthParam = (string) $request->query('month', now()->format('Y-m'));
            if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthParam)) {
                $monthParam = now()->format('Y-m');
            }

            $data['sessions'] = $sessions;
            $data['calendarStart'] = CarbonImmutable::createFromFormat('Y-m-d', $monthParam.'-01');
            $data['calendarEvents'] = $sessions->map(fn (TrainingSession $s) => [
                'date' => $s->starts_at->format('Y-m-d'),
                'title' => $s->title,
                'url' => '#session-'.$s->id,
            ])->all();
        } elseif ($view === 'attendance') {
            $checkinSessionId = $request->integer('session');
            $checkinSession = null;

            if ($checkinSessionId > 0) {
                $checkinSession = TrainingSession::find($checkinSessionId);
                if (! $checkinSession) {
                    abort(403, 'Sesi tidak ditemukan.');
                }
                $progress->authorizeBatch($user, $checkinSession->batch_id);
            }

            $sessions = TrainingSession::query()
                ->with('batch.program')
                ->whereIn('batch_id', $batchIds)
                ->orderByDesc('starts_at')
                ->get();

            $records = DB::table('attendance_records')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('session_id');

            $data['checkinSession'] = $checkinSession;
            $data['checkinToken'] = (string) $request->query('token', '');
            $data['sessions'] = $sessions;
            $data['attendanceRecords'] = $records;
        } elseif ($view === 'assessments') {
            $selectedId = $request->integer('assessment');
            $selectedAssessment = null;
            $selectedAttempt = null;
            $questions = collect();
            $answers = collect();

            if ($selectedId > 0) {
                $selectedAssessment = Assessment::findOrFail($selectedId);
                $assessmentService->authorizeForUser($user, $selectedAssessment);
                $selectedAttempt = AssessmentAttempt::query()
                    ->where('assessment_id', $selectedId)
                    ->where('user_id', $user->id)
                    ->first();

                if ($selectedAttempt && $selectedAttempt->submitted_at === null && $selectedAssessment->kind->value !== 'practical') {
                    $questions = $selectedAssessment->questions()->get();
                } elseif ($selectedAttempt && $selectedAttempt->submitted_at !== null && $selectedAssessment->canRevealAnswers()) {
                    $answers = DB::table('assessment_questions as q')
                        ->join('assessment_answers as a', 'a.question_id', '=', 'q.id')
                        ->where('a.attempt_id', $selectedAttempt->id)
                        ->orderBy('q.sort_order')
                        ->orderBy('q.id')
                        ->select('q.question', 'q.options_json', 'q.correct_option', 'a.selected_option')
                        ->get();
                }
            }

            $assessments = Assessment::query()
                ->with(['batch.program', 'attempts' => fn ($q) => $q->where('user_id', $user->id)])
                ->whereIn('batch_id', $batchIds)
                ->where('is_published', true)
                ->orderByDesc('opens_at')
                ->get();

            $data += compact('selectedAssessment', 'selectedAttempt', 'questions', 'answers', 'assessments');
        } elseif ($view === 'certificates') {
            $data['certificates'] = Certificate::query()
                ->whereNull('revoked_at')
                ->whereHas('enrollment', fn ($q) => $q
                    ->where('status', EnrollmentStatus::Completed->value)
                    ->whereHas('registration', fn ($rq) => $rq
                        ->where('user_id', $user->id)
                        ->where('status', RegistrationStatus::Approved->value)
                    )
                )
                ->latest('issued_at')
                ->get();
        } elseif ($view === 'notifications') {
            $data['notifications'] = $user->notifications()->latest()->paginate(20);
        } elseif ($view === 'profile') {
            $data['profile'] = $user->profile ?? ParticipantProfile::firstOrCreate(['user_id' => $user->id]);
        }

        return view('portal.shell', $data);
    }

    public function cancelRegistration(Request $request, Registration $registration, RegistrationService $registrations): RedirectResponse
    {
        try {
            $registrations->cancel($request->user(), $registration);
        } catch (DomainException $e) {
            return back()->withErrors(['portal' => $e->getMessage()]);
        }

        return redirect()->route('portal.view', 'registrations')->with('portal_flash', 'Pendaftaran berhasil dibatalkan.');
    }

    public function completeLesson(Request $request, Lesson $lesson, ProgressService $progress): RedirectResponse
    {
        abort_unless($lesson->is_published, 404);
        $progress->authorizeBatch($request->user(), $lesson->batch_id);

        if ($request->input('completed') !== '1') {
            return back()->withErrors(['portal' => 'Konfirmasikan bahwa materi sudah dipelajari.']);
        }

        DB::table('lesson_completions')->insertOrIgnore([
            'user_id' => $request->user()->id,
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
        ]);

        return redirect()
            ->route('portal.view', ['view' => 'learning', 'batch' => $lesson->batch_id])
            ->with('portal_flash', 'Materi ditandai selesai.');
    }

    public function submitAssignment(
        Request $request,
        Assignment $assignment,
        ProgressService $progress,
        PrivateFileService $files,
    ): RedirectResponse {
        abort_unless($assignment->is_published, 404);
        $progress->authorizeBatch($request->user(), $assignment->batch_id);

        if ($assignment->due_at && $assignment->due_at->isPast()) {
            return back()->withErrors(['portal' => 'Batas pengumpulan tugas telah berakhir.']);
        }

        $existing = AssignmentSubmission::query()
            ->where('assignment_id', $assignment->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($existing && $existing->status === SubmissionStatus::Passed) {
            return back()->withErrors(['portal' => 'Tugas sudah dinyatakan lulus.']);
        }

        $answer = trim((string) $request->input('answer', ''));
        if (mb_strlen($answer) > 20000) {
            return back()->withErrors(['portal' => 'Jawaban maksimal 20.000 karakter.']);
        }

        $upload = null;
        if ($request->hasFile('document')) {
            try {
                $upload = $files->storeSubmissionPdf($request->file('document'));
            } catch (DomainException $e) {
                return back()->withErrors(['portal' => $e->getMessage()]);
            }
        }

        if ($answer === '' && ! $upload) {
            return back()->withErrors(['portal' => 'Isi jawaban atau unggah tugas PDF.']);
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $request->user()->id],
            [
                'answer' => $answer !== '' ? $answer : null,
                'file_path' => $upload['path'] ?? $existing?->file_path,
                'file_name' => $upload['name'] ?? $existing?->file_name,
                'status' => SubmissionStatus::Submitted,
                'feedback' => null,
                'submitted_at' => now(),
            ]
        );

        return redirect()
            ->route('portal.view', ['view' => 'learning', 'batch' => $assignment->batch_id])
            ->with('portal_flash', 'Tugas berhasil dikirim.');
    }

    public function checkIn(Request $request, TrainingSession $session, AttendanceService $attendance): RedirectResponse
    {
        try {
            $attendance->checkIn($request->user(), $session, (string) $request->input('token', ''));
        } catch (DomainException $e) {
            return back()->withErrors(['portal' => $e->getMessage()]);
        }

        return redirect()
            ->route('portal.view', 'attendance')
            ->with('portal_flash', 'Kehadiran berhasil dicatat.');
    }

    public function startAssessment(Request $request, Assessment $assessment, AssessmentService $service): RedirectResponse
    {
        try {
            $service->start($request->user(), $assessment);
        } catch (DomainException $e) {
            return back()->withErrors(['portal' => $e->getMessage()]);
        }

        return redirect()->route('portal.view', ['view' => 'assessments', 'assessment' => $assessment->id]);
    }

    public function submitAssessment(Request $request, Assessment $assessment, AssessmentService $service): RedirectResponse
    {
        try {
            $answers = is_array($request->input('answers')) ? $request->input('answers') : [];
            $service->submit($request->user(), $assessment, $answers);
        } catch (DomainException $e) {
            return back()->withErrors(['portal' => $e->getMessage()]);
        }

        return redirect()
            ->route('portal.view', ['view' => 'assessments', 'assessment' => $assessment->id])
            ->with('portal_flash', 'Jawaban evaluasi telah dikirim.');
    }

    public function readAllNotifications(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()->route('portal.view', 'notifications')->with('portal_flash', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function updateProfile(Request $request, PrivateFileService $files): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'regex:/^[+0-9 ()-]{6,40}$/'],
            'company' => ['nullable', 'string', 'max:180'],
            'position' => ['nullable', 'string', 'max:140'],
            'address' => ['nullable', 'string', 'max:2000'],
            'identity_info' => ['nullable', 'string', 'max:190'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.email' => 'Email belum valid.',
            'phone.regex' => 'Nomor telepon belum valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        if ($email !== $user->email && ! Hash::check((string) $request->input('current_password', ''), $user->password)) {
            return back()->withErrors(['current_password' => 'Masukkan kata sandi saat ini untuk mengubah email.']);
        }

        if (User::query()->where('email', $email)->whereKeyNot($user->id)->exists()) {
            return back()->withErrors(['email' => 'Email tidak dapat digunakan.']);
        }

        $photo = null;
        if ($request->hasFile('photo')) {
            try {
                $photo = $files->storePhoto($request->file('photo'));
            } catch (DomainException $e) {
                return back()->withErrors(['photo' => $e->getMessage()]);
            }
        }

        DB::transaction(function () use ($user, $validated, $email, $photo) {
            $user->update([
                'name' => trim($validated['full_name']),
                'email' => $email,
            ]);

            $profile = ParticipantProfile::firstOrCreate(['user_id' => $user->id]);
            $profile->update([
                'phone' => $validated['phone'] ?? null,
                'company' => $validated['company'] ?? null,
                'position' => $validated['position'] ?? null,
                'address' => $validated['address'] ?? null,
                'identity_info' => $validated['identity_info'] ?? null,
                'photo_path' => $photo['path'] ?? $profile->photo_path,
            ]);
        });

        return redirect()->route('portal.view', 'profile')->with('portal_flash', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! Hash::check((string) $request->input('current_password', ''), $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi harus sepanjang 12–72 karakter.',
            'password.max' => 'Kata sandi harus sepanjang 12–72 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user->update([
            'password' => $validated['password'],
            'session_version' => $user->session_version + 1,
        ]);

        $request->session()->put('session_version', $user->fresh()->session_version);

        return redirect()->route('portal.view', 'profile')->with('portal_flash', 'Kata sandi berhasil diperbarui.');
    }
}

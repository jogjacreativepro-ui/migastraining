<?php

use App\Enums\AssessmentKind;
use App\Enums\BatchStatus;
use App\Enums\DeliveryMethod;
use App\Enums\EnrollmentStatus;
use App\Enums\LessonKind;
use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\BatchSetting;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\ParticipantProfile;
use App\Models\TrainingBatch;
use App\Models\TrainingSession;
use App\Models\User;
use App\Services\AssessmentService;
use App\Services\AttendanceService;
use App\Services\CertificateService;
use App\Services\ProgressService;
use App\Services\RegistrationService;
use App\Services\ReviewService;
use Database\Seeders\TrainingCatalogSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->seed(TrainingCatalogSeeder::class);
});

function createTestUser(string $email, string $role = 'participant'): User
{
    $user = User::create([
        'name' => 'Peserta Uji',
        'email' => $email,
        'password' => 'Testing-Portal-2026!',
        'role' => $role,
        'session_version' => 1,
        'is_active' => true,
    ]);
    ParticipantProfile::create(['user_id' => $user->id]);

    return $user;
}

it('enforces authentication, registration, and session version invalidation', function () {
    $this->get('/portal/overview')->assertRedirect('/login');

    $this->post('/register', [
        'full_name' => 'Peserta Baru',
        'email' => 'baru@example.test',
        'password' => 'Testing-Portal-2026!',
        'password_confirmation' => 'Testing-Portal-2026!',
        'consent' => '1',
    ])->assertRedirect('/portal/overview');

    $this->get('/portal/overview')->assertOk()->assertSee('Peserta Baru');

    $this->post('/logout')->assertRedirect('/login');
    $this->get('/portal/overview')->assertRedirect('/login');

    $user = User::where('email', 'baru@example.test')->firstOrFail();
    $this->actingAs($user)
        ->withSession(['session_version' => 1])
        ->post('/portal/password', [
            'current_password' => 'Testing-Portal-2026!',
            'password' => 'New-Testing-Portal-2026!',
            'password_confirmation' => 'New-Testing-Portal-2026!',
        ])
        ->assertRedirect('/portal/profile');

    expect($user->fresh()->session_version)->toBe(2);
});

it('enforces enrollment quota, approval authorization, private files, assessment grading, certificates, and reminders', function () {
    $admin = createTestUser('admin@example.test', 'admin');
    $alice = createTestUser('alice@example.test');
    $bob = createTestUser('bob@example.test');

    $proposed = TrainingBatch::where('status', BatchStatus::Proposed->value)->firstOrFail();
    $registrations = app(RegistrationService::class);
    $reviews = app(ReviewService::class);
    $progress = app(ProgressService::class);
    $attendance = app(AttendanceService::class);
    $assessments = app(AssessmentService::class);
    $certificates = app(CertificateService::class);

    expect(fn () => $registrations->register($alice, $proposed->id))
        ->toThrow(DomainException::class);

    $batch = TrainingBatch::create([
        'program_slug' => 'rcm',
        'start_date' => now()->addDays(10)->format('Y-m-d'),
        'end_date' => now()->addDays(12)->format('Y-m-d'),
        'delivery_format' => 'Daring',
        'status' => BatchStatus::Confirmed,
    ]);
    BatchSetting::create([
        'batch_id' => $batch->id,
        'capacity' => 1,
        'registration_deadline' => now()->addDays(5),
        'price' => 0,
        'method' => DeliveryMethod::Online,
    ]);

    // Consent required via HTTP
    $this->actingAs($alice)->post("/enroll/{$batch->id}", [])->assertSessionHasErrors('consent');

    // Valid enrollment
    $this->actingAs($alice)->post("/enroll/{$batch->id}", ['consent' => '1'])
        ->assertRedirect();

    $reg = $alice->registrations()->firstOrFail();

    // Duplicate and capacity checks
    expect(fn () => $registrations->register($alice, $batch->id))->toThrow(DomainException::class);
    expect(fn () => $registrations->register($bob, $batch->id))->toThrow(DomainException::class);

    // Non-admin cannot approve
    expect(fn () => $reviews->review($bob, $reg, RegistrationStatus::Approved))
        ->toThrow(DomainException::class);

    // Admin approves Alice
    $reviews->review($admin, $reg, RegistrationStatus::Approved, 'Disetujui', PaymentStatus::NotRequired);
    expect($progress->authorizeBatch($alice, $batch->id)->status)->toBe(EnrollmentStatus::Active);

    // Bob cannot access Alice's batch
    $this->actingAs($bob)->get("/portal/learning?batch={$batch->id}")->assertForbidden();

    // Admin access check for Filament
    $this->actingAs($bob)->get('/admin')->assertForbidden();
    $this->actingAs($admin)->get('/admin')->assertOk();

    // Lesson & Private PDF
    Storage::disk('local')->put('private-lesson.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");
    $lesson = Lesson::create([
        'batch_id' => $batch->id,
        'module_title' => 'Modul 1',
        'title' => 'Materi Privat',
        'body' => 'Isi materi.',
        'kind' => LessonKind::Pdf,
        'file_path' => 'private-lesson.pdf',
        'file_name' => 'materi.pdf',
        'is_published' => true,
    ]);

    $this->actingAs($bob)->get("/files/lesson/{$lesson->id}")->assertForbidden();
    $this->actingAs($alice)->get("/files/lesson/{$lesson->id}")->assertOk();

    // Opening lesson does not complete progress; explicit action does
    expect($progress->forBatch($alice, $batch)['done'])->toBe(0);
    $this->actingAs($alice)->post("/portal/lessons/{$lesson->id}/complete", ['completed' => '1'])
        ->assertRedirect();
    expect($progress->forBatch($alice, $batch)['done'])->toBe(1);

    // Forged PDF upload rejected, valid PDF accepted, IDOR blocked
    $assignment = Assignment::create([
        'batch_id' => $batch->id,
        'title' => 'Tugas Analisis',
        'instructions' => 'Kirim PDF laporan.',
        'due_at' => now()->addDays(2),
        'is_published' => true,
    ]);

    $forged = UploadedFile::fake()->createWithContent('payload.pdf', '<?php echo "bad";');
    $this->actingAs($alice)->post("/portal/assignments/{$assignment->id}/submit", [
        'answer' => 'Test',
        'document' => $forged,
    ])->assertSessionHasErrors('portal');

    $validPdf = UploadedFile::fake()->createWithContent('report.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");
    $this->actingAs($alice)->post("/portal/assignments/{$assignment->id}/submit", [
        'answer' => 'Laporan resmi',
        'document' => $validPdf,
    ])->assertRedirect();

    $submission = AssignmentSubmission::where('assignment_id', $assignment->id)->where('user_id', $alice->id)->firstOrFail();
    $this->actingAs($bob)->get("/files/submission/{$submission->id}")->assertNotFound();
    $this->actingAs($alice)->get("/files/submission/{$submission->id}")->assertOk();

    // Mark submission passed for certificate eligibility
    $submission->update(['status' => 'passed']);

    // Profile photo upload & private access
    $png = UploadedFile::fake()->createWithContent(
        'avatar.png',
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jSuoAAAAASUVORK5CYII=')
    );
    $this->actingAs($alice)->post('/portal/profile', [
        'full_name' => 'Alice Updated',
        'email' => 'alice@example.test',
        'phone' => '+628123456789',
        'photo' => $png,
    ])->assertRedirect('/portal/profile');
    $this->actingAs($alice)->get('/files/photo')->assertOk();

    // Session & QR Attendance & Reminders
    $session = TrainingSession::create([
        'batch_id' => $batch->id,
        'title' => 'Sesi Daring 1',
        'starts_at' => now()->addHours(2),
        'ends_at' => now()->addHours(4),
        'method' => DeliveryMethod::Online,
        'meeting_url' => 'https://example.test/private-meeting',
    ]);

    $this->actingAs($bob)->get('/portal/schedule')->assertDontSee('private-meeting');

    $checkinUrl = $attendance->openSession($admin, $session, now()->subMinutes(5), now()->addMinutes(15));
    parse_str((string) parse_url($checkinUrl, PHP_URL_QUERY), $checkinParams);
    $attendance->checkIn($alice, $session->fresh(), $checkinParams['token']);

    $this->artisan('reminders:send')->assertSuccessful();
    $this->artisan('reminders:send')->assertSuccessful(); // Idempotent second run

    // Online assessment: single attempt + answer key hidden before closes_at
    $assessment = Assessment::create([
        'batch_id' => $batch->id,
        'title' => 'Evaluasi Akhir',
        'kind' => AssessmentKind::Quiz,
        'opens_at' => now()->subHour(),
        'closes_at' => now()->addHour(),
        'duration_minutes' => 30,
        'pass_score' => 70,
        'reveal_answers' => true,
        'is_published' => true,
    ]);
    $question = AssessmentQuestion::create([
        'assessment_id' => $assessment->id,
        'question' => 'Pilih jawaban benar',
        'options_json' => ['Pilihan A', 'Pilihan B'],
        'correct_option' => 1,
    ]);

    $assessments->start($alice, $assessment);
    $attempt = $assessments->submit($alice, $assessment, [$question->id => 1]);
    expect((float) $attempt->score)->toBe(100.0)->and($attempt->passed)->toBeTrue();

    // Answer key hidden before closes_at
    $this->actingAs($alice)->get("/portal/assessments?assessment={$assessment->id}")
        ->assertOk()
        ->assertDontSee('Jawaban benar:');

    // Revealed after closes_at
    $assessment->update(['closes_at' => now()->subMinute()]);
    $this->actingAs($alice)->get("/portal/assessments?assessment={$assessment->id}")
        ->assertOk()
        ->assertSee('Jawaban benar:');

    // Certificate blocked before batch ends
    $enrollment = Enrollment::where('registration_id', $reg->id)->firstOrFail();
    $certFile = UploadedFile::fake()->createWithContent('cert.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");
    expect(fn () => $certificates->issue($admin, $enrollment, 'TEST-2026-001', $certFile))
        ->toThrow(DomainException::class);

    // Move batch end_date into the past, then issue certificate
    $batch->update([
        'start_date' => now()->subDays(3)->format('Y-m-d'),
        'end_date' => now()->subDay()->format('Y-m-d'),
    ]);

    $certFile2 = UploadedFile::fake()->createWithContent('cert.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");
    $certificate = $certificates->issue($admin, $enrollment, 'TEST-2026-001', $certFile2);

    $this->get("/verify/{$certificate->verification_token}")->assertOk()->assertSee('TEST-2026-001');
    $this->get("/verify/{$certificate->verification_token}/qr")
        ->assertOk()
        ->assertSee('<svg', false);

    $this->actingAs($bob)->get("/files/certificate/{$certificate->id}")->assertNotFound();
    $this->actingAs($alice)->get("/files/certificate/{$certificate->id}")->assertOk();

    // Revoking immediately locks verify & download
    $certificates->revoke($admin, $certificate);
    $this->get("/verify/{$certificate->verification_token}")->assertNotFound();
    $this->actingAs($alice)->get("/files/certificate/{$certificate->id}")->assertNotFound();
});

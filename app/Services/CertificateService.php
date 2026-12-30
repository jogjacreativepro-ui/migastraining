<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\User;
use App\Notifications\PortalNotice;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    public function __construct(
        private readonly ProgressService $progress,
        private readonly PrivateFileService $files,
        private readonly AuditLogger $audit,
    ) {}

    public function issue(
        User $actor,
        Enrollment $enrollment,
        string $certificateNumber,
        UploadedFile|string $pdfSource,
    ): Certificate {
        if (! $actor->isAdmin()) {
            throw new DomainException('Akun administrator aktif diperlukan.');
        }

        if (! preg_match('/^[A-Za-z0-9\/._-]{3,100}$/', $certificateNumber)) {
            throw new DomainException('Nomor sertifikat tidak valid.');
        }

        $storedPath = $this->files->storeCertificatePdf($pdfSource);

        try {
            return DB::transaction(function () use ($actor, $enrollment, $certificateNumber, $storedPath) {
                $locked = Enrollment::query()
                    ->whereKey($enrollment->id)
                    ->with(['registration.user', 'registration.batch.program'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $registration = $locked->registration;
                $batch = $registration?->batch;
                $participant = $registration?->user;
                $program = $batch?->program;

                if (
                    ! $registration
                    || ! $batch
                    || ! $participant
                    || ! $program
                    || $locked->status === EnrollmentStatus::Revoked
                    || $registration->status !== RegistrationStatus::Approved
                    || $batch->end_date->gte(today())
                ) {
                    throw new DomainException('Kelas belum berakhir atau peserta tidak memiliki akses aktif.');
                }

                if ((float) $registration->price > 0 && $registration->payment_status !== PaymentStatus::Paid) {
                    throw new DomainException('Pembayaran belum dikonfirmasi.');
                }

                $progress = $this->progress->forBatch($participant, $batch);
                if ($progress['total'] === 0 || $progress['done'] !== $progress['total']) {
                    throw new DomainException('Materi, tugas, dan kehadiran belum seluruhnya terpenuhi.');
                }

                $publishedAssessmentIds = Assessment::query()
                    ->where('batch_id', $batch->id)
                    ->where('is_published', true)
                    ->pluck('id');

                $passedAssessments = AssessmentAttempt::query()
                    ->whereIn('assessment_id', $publishedAssessmentIds)
                    ->where('user_id', $participant->id)
                    ->whereNotNull('submitted_at')
                    ->where('passed', true)
                    ->count();

                if ($publishedAssessmentIds->isEmpty() || $passedAssessments !== $publishedAssessmentIds->count()) {
                    throw new DomainException('Seluruh evaluasi wajib sudah dinyatakan lulus.');
                }

                $certificate = Certificate::create([
                    'enrollment_id' => $locked->id,
                    'certificate_number' => $certificateNumber,
                    'participant_name' => $participant->name,
                    'program_name' => $program->title,
                    'verification_token' => bin2hex(random_bytes(32)),
                    'file_path' => $storedPath,
                    'approved_by' => $actor->id,
                    'issued_at' => now(),
                ]);

                $locked->update(['status' => EnrollmentStatus::Completed]);

                $participant->notify(new PortalNotice(
                    'Sertifikat telah diterbitkan',
                    'Sertifikat '.$certificateNumber.' tersedia untuk diunduh.',
                    'certificates',
                ));

                $this->audit->log('certificate.issued', $actor, $certificate->id);

                return $certificate;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($storedPath);
            throw $e;
        }
    }

    public function revoke(User $actor, Certificate $certificate): void
    {
        if (! $actor->isAdmin()) {
            throw new DomainException('Akun administrator aktif diperlukan.');
        }

        $certificate->update(['revoked_at' => now()]);
        $this->audit->log('certificate.revoked', $actor, $certificate->id);
    }

    public function qrSvg(string $url, int $size = 240): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size),
            new SvgImageBackEnd
        );

        return (new Writer($renderer))->writeString($url);
    }
}

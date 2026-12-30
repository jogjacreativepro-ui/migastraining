<?php

namespace App\Services;

use App\Enums\BatchStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\TrainingBatch;
use App\Models\User;
use App\Notifications\PortalNotice;
use DomainException;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function review(
        User $actor,
        Registration $registration,
        RegistrationStatus $status,
        string $remarks = '',
        ?PaymentStatus $paymentStatus = null,
    ): void {
        if (! $actor->isAdmin()) {
            throw new DomainException('Akun administrator aktif diperlukan.');
        }

        if (! in_array($status, [
            RegistrationStatus::UnderReview,
            RegistrationStatus::Approved,
            RegistrationStatus::Rejected,
            RegistrationStatus::Cancelled,
        ], true)) {
            throw new DomainException('Status tinjauan tidak valid.');
        }

        DB::transaction(function () use ($actor, $registration, $status, $remarks, $paymentStatus) {
            $locked = Registration::query()->whereKey($registration->id)->lockForUpdate()->firstOrFail();

            if (
                in_array($locked->status, [RegistrationStatus::Rejected, RegistrationStatus::Cancelled], true)
                && $status === RegistrationStatus::Approved
            ) {
                throw new DomainException('Pendaftaran yang ditutup tidak dapat disetujui kembali.');
            }

            $batch = TrainingBatch::query()
                ->whereKey($locked->batch_id)
                ->with('setting')
                ->lockForUpdate()
                ->firstOrFail();

            if ($status === RegistrationStatus::Approved) {
                if ($batch->status !== BatchStatus::Confirmed) {
                    throw new DomainException('Hanya batch resmi yang dapat disetujui.');
                }

                $approvedOthers = Registration::query()
                    ->where('batch_id', $batch->id)
                    ->where('status', RegistrationStatus::Approved->value)
                    ->where('id', '<>', $locked->id)
                    ->count();

                $capacity = $batch->setting?->capacity;
                if (! $capacity || $approvedOthers >= $capacity) {
                    throw new DomainException('Kuota penuh atau belum ditetapkan.');
                }
            }

            $resolvedPayment = $paymentStatus ?? $locked->payment_status;
            if ((float) $locked->price > 0 && $resolvedPayment === PaymentStatus::NotRequired) {
                throw new DomainException('Batch berbayar tidak boleh ditandai tanpa pembayaran.');
            }

            $locked->update([
                'status' => $status,
                'payment_status' => $resolvedPayment,
                'admin_remarks' => $remarks !== '' ? $remarks : $locked->admin_remarks,
            ]);

            if ($status === RegistrationStatus::Approved) {
                $enrollment = Enrollment::query()->where('registration_id', $locked->id)->first();
                if ($enrollment) {
                    if ($enrollment->status !== EnrollmentStatus::Completed) {
                        $enrollment->update(['status' => EnrollmentStatus::Active]);
                    }
                } else {
                    Enrollment::create([
                        'registration_id' => $locked->id,
                        'status' => EnrollmentStatus::Active,
                    ]);
                }
            } else {
                Enrollment::query()
                    ->where('registration_id', $locked->id)
                    ->update(['status' => EnrollmentStatus::Revoked->value]);
            }

            $locked->user->notify(new PortalNotice(
                'Pendaftaran '.$status->getLabel(),
                $remarks !== '' ? $remarks : 'Status pendaftaran Anda telah diperbarui.',
                'registrations',
            ));

            $this->audit->log('registration.review', $actor, $locked->id, [
                'status' => $status->value,
                'payment' => $resolvedPayment->value,
                'remarks' => $remarks,
            ]);
        });
    }
}

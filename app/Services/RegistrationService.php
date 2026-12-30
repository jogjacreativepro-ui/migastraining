<?php

namespace App\Services;

use App\Enums\BatchStatus;
use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\TrainingBatch;
use App\Models\User;
use App\Notifications\PortalNotice;
use DomainException;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function register(User $user, int $batchId): Registration
    {
        return DB::transaction(function () use ($user, $batchId) {
            $batch = TrainingBatch::query()
                ->whereKey($batchId)
                ->with(['program', 'setting'])
                ->lockForUpdate()
                ->first();

            $setting = $batch?->setting;

            if (
                ! $batch
                || ! $batch->program?->is_active
                || $batch->status !== BatchStatus::Confirmed
                || ! $setting?->capacity
                || $setting->price === null
                || ! $setting->registration_deadline
                || $setting->registration_deadline->isPast()
                || $batch->start_date->lt(today())
            ) {
                throw new DomainException('Batch ini belum membuka pendaftaran atau masa pendaftarannya sudah berakhir.');
            }

            $existing = Registration::query()
                ->where('user_id', $user->id)
                ->where('batch_id', $batch->id)
                ->exists();

            if ($existing) {
                throw new DomainException('Anda sudah memiliki pendaftaran pada batch ini. Periksa menu Pendaftaran.');
            }

            $reserved = Registration::query()
                ->where('batch_id', $batch->id)
                ->whereIn('status', [
                    RegistrationStatus::Pending->value,
                    RegistrationStatus::UnderReview->value,
                    RegistrationStatus::Approved->value,
                ])
                ->count();

            if ($reserved >= $setting->capacity) {
                throw new DomainException('Kuota batch telah terisi. Silakan pilih jadwal lain.');
            }

            $registration = Registration::create([
                'user_id' => $user->id,
                'batch_id' => $batch->id,
                'status' => RegistrationStatus::Pending,
                'price' => $setting->price,
                'payment_status' => (float) $setting->price === 0.0
                    ? PaymentStatus::NotRequired
                    : PaymentStatus::Unpaid,
            ]);

            $user->notify(new PortalNotice(
                'Pendaftaran diterima',
                'Pendaftaran '.$registration->code.' menunggu verifikasi admin.',
                'registrations',
            ));

            $this->audit->log('registration.created', $user, $registration->id);

            return $registration;
        });
    }

    public function cancel(User $user, Registration $registration): void
    {
        DB::transaction(function () use ($user, $registration) {
            $locked = Registration::query()
                ->whereKey($registration->id)
                ->where('user_id', $user->id)
                ->whereIn('status', [
                    RegistrationStatus::Pending->value,
                    RegistrationStatus::UnderReview->value,
                ])
                ->lockForUpdate()
                ->first();

            if (! $locked) {
                throw new DomainException('Pendaftaran ini tidak dapat dibatalkan. Hubungi admin untuk pendaftaran yang telah disetujui.');
            }

            $locked->update(['status' => RegistrationStatus::Cancelled]);

            $user->notify(new PortalNotice(
                'Pendaftaran dibatalkan',
                'Pendaftaran '.$locked->code.' telah dibatalkan.',
                'registrations',
            ));

            $this->audit->log('registration.cancelled', $user, $locked->id);
        });
    }
}

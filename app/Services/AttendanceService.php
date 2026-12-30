<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\TrainingSession;
use App\Models\User;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function __construct(
        private readonly ProgressService $progress,
        private readonly AuditLogger $audit,
    ) {}

    public function openSession(
        User $actor,
        TrainingSession $session,
        CarbonInterface $opensAt,
        CarbonInterface $closesAt,
    ): string {
        if (! $actor->isAdmin()) {
            throw new DomainException('Akun administrator aktif diperlukan.');
        }

        if ($closesAt->lte($opensAt)) {
            throw new DomainException('Waktu tutup presensi harus setelah waktu buka.');
        }

        $plainToken = bin2hex(random_bytes(24));

        $session->update([
            'attendance_token_hash' => hash('sha256', $plainToken),
            'attendance_open_at' => $opensAt,
            'attendance_close_at' => $closesAt,
        ]);

        $this->audit->log('attendance.opened', $actor, $session->id);

        return route('portal.view', [
            'view' => 'attendance',
            'session' => $session->id,
            'token' => $plainToken,
        ]);
    }

    public function checkIn(User $user, TrainingSession $session, string $plainToken): void
    {
        $this->progress->authorizeBatch($user, $session->batch_id);

        if (
            ! $session->isAttendanceWindowOpen()
            || ! hash_equals((string) $session->attendance_token_hash, hash('sha256', trim($plainToken)))
        ) {
            throw new DomainException('Kode kehadiran tidak valid atau waktu presensi belum dibuka/sudah ditutup.');
        }

        $exists = DB::table('attendance_records')
            ->where('user_id', $user->id)
            ->where('session_id', $session->id)
            ->exists();

        if (! $exists) {
            DB::table('attendance_records')->insert([
                'user_id' => $user->id,
                'session_id' => $session->id,
                'status' => AttendanceStatus::Present->value,
                'checked_in_at' => now(),
            ]);
        }
    }

    public function markByAdmin(User $actor, TrainingSession $session, User $participant, AttendanceStatus $status): void
    {
        if (! $actor->isAdmin()) {
            throw new DomainException('Akun administrator aktif diperlukan.');
        }

        $this->progress->authorizeBatch($participant, $session->batch_id);

        DB::table('attendance_records')->updateOrInsert(
            ['user_id' => $participant->id, 'session_id' => $session->id],
            ['status' => $status->value, 'checked_in_at' => now()]
        );

        $this->audit->log('attendance.recorded', $actor, $session->id, [
            'user_id' => $participant->id,
            'status' => $status->value,
        ]);
    }
}

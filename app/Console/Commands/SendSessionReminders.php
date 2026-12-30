<?php

namespace App\Console\Commands;

use App\Enums\EnrollmentStatus;
use App\Enums\RegistrationStatus;
use App\Models\User;
use App\Notifications\PortalNotice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendSessionReminders extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Kirim pengingat sesi pelatihan dalam 24 jam mendatang secara idempoten';

    public function handle(): int
    {
        $now = now();
        $until = now()->addHours(24);

        $sessions = DB::table('training_sessions as s')
            ->join('registrations as r', 'r.batch_id', '=', 's.batch_id')
            ->join('enrollments as en', 'en.registration_id', '=', 'r.id')
            ->select('s.id', 's.title', 's.starts_at', 'r.user_id')
            ->where('r.status', RegistrationStatus::Approved->value)
            ->where('en.status', EnrollmentStatus::Active->value)
            ->whereBetween('s.starts_at', [$now, $until])
            ->get();

        $sent = 0;

        foreach ($sessions as $row) {
            $eventKey = 'session:'.$row->id.':'.$row->user_id.':'.$row->starts_at;

            $inserted = DB::transaction(function () use ($row, $eventKey) {
                $exists = DB::table('notification_dispatches')
                    ->where('event_key', $eventKey)
                    ->exists();

                if ($exists) {
                    return false;
                }

                DB::table('notification_dispatches')->insert([
                    'event_key' => $eventKey,
                    'created_at' => now(),
                ]);

                $user = User::find($row->user_id);
                $user?->notify(new PortalNotice(
                    'Pengingat sesi pelatihan',
                    $row->title.' dimulai '.$row->starts_at.' WIB. Lihat lokasi atau tautan kelas pada Jadwal Saya.',
                    'schedule',
                ));

                return true;
            });

            if ($inserted) {
                $sent++;
            }
        }

        $this->info("Pengingat dibuat: {$sent}");

        return self::SUCCESS;
    }
}

<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\RegistrationStatus;
use App\Enums\SubmissionStatus;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    public function authorizeBatch(User $user, int $batchId): Enrollment
    {
        $enrollment = Enrollment::query()
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->whereHas('registration', fn ($q) => $q
                ->where('user_id', $user->id)
                ->where('batch_id', $batchId)
                ->where('status', RegistrationStatus::Approved->value)
            )
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda belum memiliki akses ke pelatihan ini.');
        }

        return $enrollment;
    }

    /**
     * @return array{
     *   lessons: array{total: int, done: int},
     *   assignments: array{total: int, done: int},
     *   attendance: array{total: int, done: int},
     *   total: int,
     *   done: int,
     *   percent: int
     * }
     */
    public function forBatch(User $user, TrainingBatch $batch): array
    {
        $lessonTotal = $batch->lessons()->where('is_published', true)->count();
        $lessonDone = DB::table('lesson_completions as lc')
            ->join('lessons as l', 'l.id', '=', 'lc.lesson_id')
            ->where('lc.user_id', $user->id)
            ->where('l.batch_id', $batch->id)
            ->where('l.is_published', true)
            ->count();

        $assignmentTotal = $batch->assignments()->where('is_published', true)->count();
        $assignmentDone = DB::table('assignment_submissions as s')
            ->join('assignments as a', 'a.id', '=', 's.assignment_id')
            ->where('s.user_id', $user->id)
            ->where('a.batch_id', $batch->id)
            ->where('a.is_published', true)
            ->where('s.status', SubmissionStatus::Passed->value)
            ->count();

        $attendanceTotal = $batch->sessions()->count();
        $attendanceDone = DB::table('attendance_records as ar')
            ->join('training_sessions as ts', 'ts.id', '=', 'ar.session_id')
            ->where('ar.user_id', $user->id)
            ->where('ts.batch_id', $batch->id)
            ->whereIn('ar.status', [AttendanceStatus::Present->value, AttendanceStatus::Late->value])
            ->count();

        $total = $lessonTotal + $assignmentTotal + $attendanceTotal;
        $done = $lessonDone + $assignmentDone + $attendanceDone;

        return [
            'lessons' => ['total' => $lessonTotal, 'done' => $lessonDone],
            'assignments' => ['total' => $assignmentTotal, 'done' => $assignmentDone],
            'attendance' => ['total' => $attendanceTotal, 'done' => $attendanceDone],
            'total' => $total,
            'done' => $done,
            'percent' => $total > 0 ? (int) floor($done * 100 / $total) : 0,
        ];
    }
}

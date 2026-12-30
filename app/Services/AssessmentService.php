<?php

namespace App\Services;

use App\Enums\AssessmentKind;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\User;
use App\Notifications\PortalNotice;
use DomainException;
use Illuminate\Support\Facades\DB;

class AssessmentService
{
    public function __construct(
        private readonly ProgressService $progress,
        private readonly AuditLogger $audit,
    ) {}

    public function authorizeForUser(User $user, Assessment $assessment): void
    {
        if (! $assessment->is_published) {
            throw new DomainException('Evaluasi tidak tersedia.');
        }

        $this->progress->authorizeBatch($user, $assessment->batch_id);
    }

    public function start(User $user, Assessment $assessment): AssessmentAttempt
    {
        $this->authorizeForUser($user, $assessment);

        if (
            $assessment->kind === AssessmentKind::Practical
            || $assessment->opens_at->isFuture()
            || $assessment->closes_at->isPast()
        ) {
            throw new DomainException('Evaluasi belum dibuka atau sudah ditutup.');
        }

        if (! $assessment->questions()->exists()) {
            throw new DomainException('Soal belum dipublikasikan.');
        }

        $existing = AssessmentAttempt::query()
            ->where('assessment_id', $assessment->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $durationEnds = now()->addMinutes($assessment->duration_minutes);
        $expiresAt = $durationEnds->lt($assessment->closes_at) ? $durationEnds : $assessment->closes_at;

        return AssessmentAttempt::create([
            'assessment_id' => $assessment->id,
            'user_id' => $user->id,
            'started_at' => now(),
            'expires_at' => $expiresAt,
        ]);
    }

    /**
     * @param  array<int|string, mixed>  $answers
     */
    public function submit(User $user, Assessment $assessment, array $answers): AssessmentAttempt
    {
        $this->authorizeForUser($user, $assessment);

        if ($assessment->kind === AssessmentKind::Practical) {
            throw new DomainException('Penilaian praktik dilakukan instruktur.');
        }

        return DB::transaction(function () use ($user, $assessment, $answers) {
            $attempt = AssessmentAttempt::query()
                ->where('assessment_id', $assessment->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $attempt || $attempt->submitted_at !== null) {
                throw new DomainException('Evaluasi belum dimulai atau sudah dikirim.');
            }

            $questions = $assessment->questions()->get();
            $deadline = $attempt->expires_at->lt($assessment->closes_at)
                ? $attempt->expires_at
                : $assessment->closes_at;
            $onTime = now()->lte($deadline);

            $correct = 0;

            foreach ($questions as $question) {
                $rawSelected = $onTime ? ($answers[$question->id] ?? null) : null;
                $options = $question->options_json ?? [];
                $isValidOption = is_scalar($rawSelected)
                    && ctype_digit((string) $rawSelected)
                    && array_key_exists((int) $rawSelected, $options);

                $selected = $isValidOption ? (int) $rawSelected : null;

                if ($selected !== null && $selected === (int) $question->correct_option) {
                    $correct++;
                }

                DB::table('assessment_answers')->updateOrInsert(
                    ['attempt_id' => $attempt->id, 'question_id' => $question->id],
                    ['selected_option' => $selected]
                );
            }

            $score = $questions->isNotEmpty()
                ? round($correct / $questions->count() * 100, 2)
                : 0.0;

            $attempt->update([
                'score' => $score,
                'passed' => $score >= (float) $assessment->pass_score,
                'submitted_at' => now(),
            ]);

            $user->notify(new PortalNotice(
                'Hasil evaluasi tersedia',
                'Hasil '.$assessment->title.' dapat dilihat di menu Evaluasi.',
                'assessments',
            ));

            return $attempt->fresh();
        });
    }

    public function gradePractical(
        User $actor,
        Assessment $assessment,
        User $participant,
        float $score,
        string $feedback = '',
    ): AssessmentAttempt {
        if (! $actor->isAdmin()) {
            throw new DomainException('Akun administrator aktif diperlukan.');
        }

        if ($assessment->kind !== AssessmentKind::Practical || $score < 0 || $score > 100) {
            throw new DomainException('Penilaian ini khusus praktik dengan skor 0–100.');
        }

        $this->authorizeForUser($participant, $assessment);

        $attempt = AssessmentAttempt::updateOrCreate(
            ['assessment_id' => $assessment->id, 'user_id' => $participant->id],
            [
                'started_at' => now(),
                'expires_at' => now(),
                'submitted_at' => now(),
                'score' => $score,
                'passed' => $score >= (float) $assessment->pass_score,
                'feedback' => $feedback !== '' ? $feedback : null,
            ]
        );

        $participant->notify(new PortalNotice(
            'Hasil praktik tersedia',
            'Lihat hasil praktik pada menu Evaluasi.',
            'assessments',
        ));

        $this->audit->log('assessment.graded', $actor, $assessment->id, [
            'user_id' => $participant->id,
            'score' => $score,
        ]);

        return $attempt;
    }
}

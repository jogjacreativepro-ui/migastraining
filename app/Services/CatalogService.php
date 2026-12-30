<?php

namespace App\Services;

use App\Enums\BatchStatus;
use App\Enums\RegistrationStatus;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use Illuminate\Support\Collection;

class CatalogService
{
    public function activeProgramsWithStats(): Collection
    {
        return TrainingProgram::query()
            ->active()
            ->with('detail')
            ->withCount([
                'batches as approved_registrations_count' => fn ($q) => $q
                    ->join('registrations', 'registrations.batch_id', '=', 'training_batches.id')
                    ->where('registrations.status', RegistrationStatus::Approved->value),
            ])
            ->with(['batches' => fn ($q) => $q
                ->where('status', BatchStatus::Confirmed->value)
                ->whereDate('start_date', '>=', today())
                ->with('setting')
                ->orderBy('start_date'),
            ])
            ->get()
            ->map(function (TrainingProgram $program) {
                $nearestBatch = $program->batches->first();
                $minPrice = $program->batches
                    ->map(fn (TrainingBatch $b) => $b->setting?->price)
                    ->filter(fn ($p) => $p !== null)
                    ->min();

                $program->setAttribute('nearest_date', $nearestBatch?->start_date);
                $program->setAttribute('starting_price', $minPrice);

                return $program;
            });
    }

    public function availableBatches(?string $programSlug = null): Collection
    {
        return TrainingBatch::query()
            ->with(['program', 'setting'])
            ->withCount([
                'registrations as reserved_count' => fn ($q) => $q->whereIn('status', [
                    RegistrationStatus::Pending->value,
                    RegistrationStatus::UnderReview->value,
                    RegistrationStatus::Approved->value,
                ]),
            ])
            ->whereDate('end_date', '>=', today())
            ->whereIn('status', [BatchStatus::Proposed->value, BatchStatus::Confirmed->value])
            ->whereHas('program', fn ($q) => $q->where('is_active', true))
            ->when($programSlug, fn ($q) => $q->where('program_slug', $programSlug))
            ->orderBy('start_date')
            ->get();
    }
}

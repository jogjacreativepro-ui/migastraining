<?php

namespace App\Models;

use App\Enums\BatchStatus;
use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingBatch extends Model
{
    protected $fillable = [
        'program_slug',
        'start_date',
        'end_date',
        'delivery_format',
        'location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => BatchStatus::class,
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'program_slug', 'slug');
    }

    public function setting(): HasOne
    {
        return $this->hasOne(BatchSetting::class, 'batch_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'batch_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class, 'batch_id')->orderBy('starts_at');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'batch_id')->orderBy('sort_order')->orderBy('id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'batch_id')->orderBy('due_at')->orderBy('id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'batch_id')->orderByDesc('opens_at');
    }

    public function reservedCount(): int
    {
        if (isset($this->attributes['reserved_count'])) {
            return (int) $this->attributes['reserved_count'];
        }

        return $this->registrations()
            ->whereIn('status', [
                RegistrationStatus::Pending->value,
                RegistrationStatus::UnderReview->value,
                RegistrationStatus::Approved->value,
            ])
            ->count();
    }

    public function isOpenForEnrollment(): bool
    {
        $setting = $this->setting;

        if ($this->status !== BatchStatus::Confirmed || ! $setting) {
            return false;
        }

        if (! $setting->capacity || $setting->price === null || ! $setting->registration_deadline) {
            return false;
        }

        if ($setting->registration_deadline->isPast() || $this->start_date->lt(today())) {
            return false;
        }

        return $this->reservedCount() < $setting->capacity;
    }

    public function remainingSeats(): ?int
    {
        if ($this->status !== BatchStatus::Confirmed || ! $this->setting?->capacity) {
            return null;
        }

        return max(0, $this->setting->capacity - $this->reservedCount());
    }

    public function durationDays(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function dateRangeLabel(): string
    {
        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $startMonth = $months[$this->start_date->month];
        $endMonth = $months[$this->end_date->month];

        if ($this->start_date->format('Y-m') === $this->end_date->format('Y-m')) {
            return $this->start_date->day.'–'.$this->end_date->day.' '.$startMonth.' '.$this->start_date->year;
        }

        return $this->start_date->day.' '.$startMonth.' – '.$this->end_date->day.' '.$endMonth.' '.$this->end_date->year;
    }
}

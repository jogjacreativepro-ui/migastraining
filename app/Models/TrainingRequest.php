<?php

namespace App\Models;

use App\Enums\TrainingRequestStatus;
use App\Enums\TrainingRequestType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingRequest extends Model
{
    protected $fillable = [
        'request_type',
        'full_name',
        'organization',
        'contact',
        'program_slug',
        'schedule_location',
        'sector_program',
        'participants',
        'preferences',
        'learning_goal',
        'session_topic',
        'privacy_consent',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'request_type' => TrainingRequestType::class,
            'status' => TrainingRequestStatus::class,
            'participants' => 'integer',
            'privacy_consent' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'program_slug', 'slug');
    }
}

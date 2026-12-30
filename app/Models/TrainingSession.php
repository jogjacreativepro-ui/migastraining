<?php

namespace App\Models;

use App\Enums\DeliveryMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingSession extends Model
{
    protected $fillable = [
        'batch_id',
        'title',
        'starts_at',
        'ends_at',
        'method',
        'location',
        'meeting_url',
        'instructor_id',
        'attendance_token_hash',
        'attendance_open_at',
        'attendance_close_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'method' => DeliveryMethod::class,
            'attendance_open_at' => 'datetime',
            'attendance_close_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class, 'batch_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function isAttendanceWindowOpen(): bool
    {
        return filled($this->attendance_token_hash)
            && $this->attendance_open_at !== null
            && $this->attendance_close_at !== null
            && now()->between($this->attendance_open_at, $this->attendance_close_at);
    }
}

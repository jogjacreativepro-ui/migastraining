<?php

namespace App\Models;

use App\Enums\AssessmentKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    protected $fillable = [
        'batch_id',
        'title',
        'instructions',
        'kind',
        'opens_at',
        'closes_at',
        'duration_minutes',
        'pass_score',
        'reveal_answers',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'kind' => AssessmentKind::class,
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'duration_minutes' => 'integer',
            'pass_score' => 'decimal:2',
            'reveal_answers' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class, 'batch_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class)->orderBy('sort_order')->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class);
    }

    public function canRevealAnswers(): bool
    {
        return $this->reveal_answers && $this->closes_at->isPast();
    }
}

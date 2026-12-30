<?php

namespace App\Models;

use App\Enums\DeliveryMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramDetail extends Model
{
    protected $primaryKey = 'program_slug';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'program_slug',
        'level',
        'duration',
        'method',
        'objectives',
        'curriculum',
        'requirements',
        'audience',
    ];

    protected function casts(): array
    {
        return [
            'method' => DeliveryMethod::class,
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'program_slug', 'slug');
    }
}

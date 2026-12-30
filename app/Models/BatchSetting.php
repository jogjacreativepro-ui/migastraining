<?php

namespace App\Models;

use App\Enums\DeliveryMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchSetting extends Model
{
    protected $primaryKey = 'batch_id';

    public $incrementing = false;

    protected $fillable = [
        'batch_id',
        'capacity',
        'registration_deadline',
        'price',
        'method',
        'payment_instructions',
        'equipment',
        'practical_info',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'registration_deadline' => 'datetime',
            'price' => 'decimal:2',
            'method' => DeliveryMethod::class,
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class, 'batch_id');
    }
}

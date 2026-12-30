<?php

namespace App\Models;

use App\Enums\LessonKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    protected $fillable = [
        'batch_id',
        'module_title',
        'title',
        'body',
        'kind',
        'file_path',
        'file_name',
        'video_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'kind' => LessonKind::class,
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class, 'batch_id');
    }
}

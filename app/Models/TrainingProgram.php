<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingProgram extends Model
{
    protected $fillable = [
        'slug',
        'sort_order',
        'title',
        'subtitle',
        'category',
        'description',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getNumberAttribute(): string
    {
        return str_pad((string) $this->sort_order, 2, '0', STR_PAD_LEFT);
    }

    public function detail(): HasOne
    {
        return $this->hasOne(ProgramDetail::class, 'program_slug', 'slug');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(TrainingBatch::class, 'program_slug', 'slug');
    }

    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(
            Instructor::class,
            'program_instructors',
            'program_slug',
            'instructor_id',
            'slug',
            'id'
        );
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('title');
    }
}

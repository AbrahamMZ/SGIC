<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluationCategory extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'name',
        'weight',
        'description',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'weight' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'display_name',
    ];

    /**
     * Scope active categories.
     *
     * @param  Builder<EvaluationCategory>  $query
     * @return Builder<EvaluationCategory>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Categories available for a parish.
     * Prefer parish-specific rows when present; otherwise fall back to global templates.
     *
     * @param  Builder<EvaluationCategory>  $query
     * @return Builder<EvaluationCategory>
     */
    public function scopeForParish(Builder $query, ?int $parishId): Builder
    {
        if ($parishId === null) {
            return $query->whereNull('parish_id');
        }

        $hasParishCategories = static::query()
            ->where('parish_id', $parishId)
            ->where('is_active', true)
            ->exists();

        if ($hasParishCategories) {
            return $query->where('parish_id', $parishId);
        }

        return $query->whereNull('parish_id');
    }

    /**
     * Human label including global marker.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->parish_id === null) {
            return $this->name.' (global)';
        }

        return $this->name;
    }

    /**
     * @return BelongsTo<Parish, EvaluationCategory>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return HasMany<EvaluationScore>
     */
    public function scores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class AcademicLevel extends Model
{
    /** @use HasFactory<\Database\Factories\AcademicLevelFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'level_name',
        'level_code',
        'description',
        'duration_years',
        'min_age',
        'max_age',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'duration_years' => 'integer',
        'min_age' => 'integer',
        'max_age' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Scope a query to only include active academic levels.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Scope a query to only include academic levels for a specific parish.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $parishId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeParish(Builder $query, int $parishId): Builder
    {
        return $query->where('parish_id', $parishId);
    }

    /**
     * Get the parish associated with the academic level.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Parish, AcademicLevel>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * Get the enrollments associated with the academic level.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Enrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}

<?php

namespace App\Models;

use Database\Factories\SchoolYearFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolYear extends Model
{
    /** @use HasFactory<SchoolYearFactory> */
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'name',
        'starts_on',
        'ends_on',
        'enrollment_opens_at',
        'enrollment_closes_at',
        'is_current',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
        'enrollment_opens_at' => 'datetime',
        'enrollment_closes_at' => 'datetime',
        'is_current' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'is_enrollment_open',
    ];

    /**
     * Whether enrollment is currently within the configured window.
     */
    public function getIsEnrollmentOpenAttribute(): bool
    {
        if ($this->enrollment_opens_at === null || $this->enrollment_closes_at === null) {
            return true;
        }

        $now = now();

        return $now->greaterThanOrEqualTo($this->enrollment_opens_at)
            && $now->lessThanOrEqualTo($this->enrollment_closes_at);
    }

    /**
     * @param  Builder<SchoolYear>  $query
     * @return Builder<SchoolYear>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<SchoolYear>  $query
     * @return Builder<SchoolYear>
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return HasMany<Enrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}

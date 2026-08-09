<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    use HasFactory;

    public const PERIODS = ['parcial_1', 'parcial_2', 'final'];

    public const STATUSES = ['draft', 'closed'];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'student_id',
        'academic_level_id',
        'school_year',
        'period',
        'status',
        'notes',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'draft',
        'is_active' => true,
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'period_label',
        'status_label',
        'weighted_average',
    ];

    /**
     * @param  Builder<Evaluation>  $query
     * @return Builder<Evaluation>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Spanish label for period.
     */
    public function getPeriodLabelAttribute(): string
    {
        return match ($this->period) {
            'parcial_1' => 'Parcial 1',
            'parcial_2' => 'Parcial 2',
            'final' => 'Final',
            default => (string) $this->period,
        };
    }

    /**
     * Spanish label for status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Borrador',
            'closed' => 'Cerrada',
            default => (string) $this->status,
        };
    }

    /**
     * Weighted average of scores for this evaluation.
     */
    public function getWeightedAverageAttribute(): ?float
    {
        $scores = $this->relationLoaded('scores')
            ? $this->scores
            : $this->scores()->with('category')->get();

        if ($scores->isEmpty()) {
            return null;
        }

        $totalWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($scores as $score) {
            $weight = (float) ($score->category?->weight ?? 0);
            $totalWeight += $weight;
            $weightedSum += ((float) $score->score) * $weight;
        }

        if ($totalWeight <= 0) {
            return null;
        }

        return round($weightedSum / $totalWeight, 2);
    }

    /**
     * @return BelongsTo<Parish, Evaluation>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return BelongsTo<Student, Evaluation>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<AcademicLevel, Evaluation>
     */
    public function academicLevel(): BelongsTo
    {
        return $this->belongsTo(AcademicLevel::class);
    }

    /**
     * @return HasMany<EvaluationScore>
     */
    public function scores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class);
    }
}

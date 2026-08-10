<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SacramentEligibility extends Model
{
    use HasFactory;

    public const SACRAMENT_TYPES = ['primera_comunion', 'confirmacion'];

    public const THRESHOLD_STATUSES = [
        'no_aprobado',
        'recuperacion',
        'revision_especial',
        'aprobado_automatico',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'parish_id',
        'sacrament_type',
        'attendance_pct',
        'evaluation_pct',
        'overall_pct',
        'threshold_status',
        'computed_at',
        'reviewed_by',
        'review_notes',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'attendance_pct' => 'decimal:2',
        'evaluation_pct' => 'decimal:2',
        'overall_pct' => 'decimal:2',
        'computed_at' => 'datetime',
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
        'sacrament_type_label',
        'threshold_status_label',
        'threshold_color',
    ];

    /**
     * @param  Builder<SacramentEligibility>  $query
     * @return Builder<SacramentEligibility>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Spanish label for sacrament type.
     */
    public function getSacramentTypeLabelAttribute(): string
    {
        return match ($this->sacrament_type) {
            'primera_comunion' => 'Primera Comunión',
            'confirmacion' => 'Confirmación',
            default => (string) $this->sacrament_type,
        };
    }

    /**
     * Spanish label for threshold status.
     */
    public function getThresholdStatusLabelAttribute(): string
    {
        return match ($this->threshold_status) {
            'no_aprobado' => 'No aprobado',
            'recuperacion' => 'Recuperación',
            'revision_especial' => 'Revisión especial',
            'aprobado_automatico' => 'Aprobado automático',
            default => (string) $this->threshold_status,
        };
    }

    /**
     * Chip color hint for UI.
     */
    public function getThresholdColorAttribute(): string
    {
        return match ($this->threshold_status) {
            'no_aprobado' => 'error',
            'recuperacion' => 'warning',
            'revision_especial' => 'info',
            'aprobado_automatico' => 'success',
            default => 'secondary',
        };
    }

    /**
     * @return BelongsTo<Student, SacramentEligibility>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Parish, SacramentEligibility>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return BelongsTo<User, SacramentEligibility>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @return HasMany<RecoveryProcess, $this>
     */
    public function recoveryProcesses(): HasMany
    {
        return $this->hasMany(RecoveryProcess::class, 'sacrament_eligibility_id');
    }

    /**
     * @return HasMany<SpecialReviewProcess, $this>
     */
    public function specialReviewProcesses(): HasMany
    {
        return $this->hasMany(SpecialReviewProcess::class, 'sacrament_eligibility_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecoveryProcess extends Model
{
    use HasFactory;

    public const TYPES = [
        'extraordinary_exam',
        'makeup_activities',
        'retreat_makeup',
        'service_project',
    ];

    public const STATUSES = [
        'pending',
        'in_progress',
        'completed',
        'failed',
        'approved',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'sacrament_eligibility_id',
        'student_id',
        'parish_id',
        'recovery_type',
        'recovery_description',
        'scheduled_date',
        'assigned_to',
        'recovery_score',
        'status',
        'evaluated_by',
        'evaluation_comments',
        'evaluated_at',
        'final_compliance_percentage',
        'final_sacrament_eligible',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'scheduled_date' => 'date',
        'recovery_score' => 'decimal:2',
        'evaluated_at' => 'datetime',
        'final_compliance_percentage' => 'decimal:2',
        'final_sacrament_eligible' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'recovery_type_label',
        'status_label',
    ];

    /**
     * @param  Builder<RecoveryProcess>  $query
     * @return Builder<RecoveryProcess>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRecoveryTypeLabelAttribute(): string
    {
        return match ($this->recovery_type) {
            'extraordinary_exam' => 'Examen extraordinario',
            'makeup_activities' => 'Actividades de recuperación',
            'retreat_makeup' => 'Retiro de recuperación',
            'service_project' => 'Proyecto de servicio',
            default => (string) $this->recovery_type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pendiente',
            'in_progress' => 'En progreso',
            'completed' => 'Completado',
            'failed' => 'Fallido',
            'approved' => 'Aprobado',
            default => (string) $this->status,
        };
    }

    /**
     * @return BelongsTo<SacramentEligibility, $this>
     */
    public function eligibility(): BelongsTo
    {
        return $this->belongsTo(SacramentEligibility::class, 'sacrament_eligibility_id');
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }
}

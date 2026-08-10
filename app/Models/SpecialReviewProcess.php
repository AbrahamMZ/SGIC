<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecialReviewProcess extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending',
        'completed',
    ];

    public const RECOMMENDATIONS = [
        'approve',
        'deny',
        'defer',
    ];

    public const DECISIONS = [
        'approved_for_sacrament',
        'not_approved',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'sacrament_eligibility_id',
        'student_id',
        'parish_id',
        'reviewing_priest',
        'doctrinal_knowledge_score',
        'spiritual_maturity_score',
        'community_participation_score',
        'family_involvement_score',
        'review_recommendation',
        'review_comments',
        'review_date',
        'status',
        'final_decision',
        'final_decision_by',
        'final_decision_at',
        'final_sacrament_eligible',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'doctrinal_knowledge_score' => 'decimal:2',
        'spiritual_maturity_score' => 'decimal:2',
        'community_participation_score' => 'decimal:2',
        'family_involvement_score' => 'decimal:2',
        'review_date' => 'date',
        'final_decision_at' => 'datetime',
        'final_sacrament_eligible' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'status_label',
        'recommendation_label',
        'decision_label',
    ];

    /**
     * @param  Builder<SpecialReviewProcess>  $query
     * @return Builder<SpecialReviewProcess>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pendiente',
            'completed' => 'Completado',
            default => (string) $this->status,
        };
    }

    public function getRecommendationLabelAttribute(): string
    {
        return match ($this->review_recommendation) {
            'approve' => 'Aprobar',
            'deny' => 'Denegar',
            'defer' => 'Diferir',
            default => (string) ($this->review_recommendation ?? ''),
        };
    }

    public function getDecisionLabelAttribute(): string
    {
        return match ($this->final_decision) {
            'approved_for_sacrament' => 'Aprobado para sacramento',
            'not_approved' => 'No aprobado',
            default => (string) ($this->final_decision ?? 'Pendiente'),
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
    public function priest(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewing_priest');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function decisionMaker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'final_decision_by');
    }
}

<?php

namespace App\Services;

use App\Models\Evaluation;
use App\Models\SacramentEligibility;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ComputeEligibility
{
    /**
     * Hardcoded MVP thresholds (configurable later).
     *
     * < 50           → no_aprobado
     * 50 – 69.99     → recuperacion
     * 70 – 89.99     → revision_especial
     * ≥ 90           → aprobado_automatico
     */
    public const THRESHOLD_NO_APROBADO = 50.0;

    public const THRESHOLD_RECUPERACION = 70.0;

    public const THRESHOLD_REVISION_ESPECIAL = 90.0;

    /**
     * Placeholder until attendance/QR module lands.
     * overall_pct currently mirrors evaluation_pct.
     */
    public const ATTENDANCE_PLACEHOLDER = 100.0;

    /**
     * Compute (or refresh) sacrament eligibility for a student.
     *
     * evaluation_pct = weighted average of scores by category weight
     * across active evaluations for the given academic level (and optional school year).
     *
     * @param  array{academic_level_id?: int|null, school_year?: string|null, reviewed_by?: int|null, review_notes?: string|null}  $options
     */
    public function handle(Student $student, string $sacramentType, array $options = []): SacramentEligibility
    {
        $academicLevelId = $options['academic_level_id'] ?? null;
        $schoolYear = $options['school_year'] ?? null;

        $evaluations = Evaluation::query()
            ->with(['scores.category'])
            ->where('student_id', $student->id)
            ->where('parish_id', $student->parish_id)
            ->where('is_active', true)
            ->when($academicLevelId, fn ($q) => $q->where('academic_level_id', $academicLevelId))
            ->when($schoolYear, fn ($q) => $q->where('school_year', $schoolYear))
            ->get();

        $evaluationPct = $this->weightedAverageFromEvaluations($evaluations);
        $attendancePct = self::ATTENDANCE_PLACEHOLDER;
        $overallPct = $evaluationPct;
        $thresholdStatus = $this->resolveThresholdStatus($overallPct);

        return SacramentEligibility::query()->updateOrCreate(
            [
                'student_id' => $student->id,
                'sacrament_type' => $sacramentType,
            ],
            [
                'parish_id' => $student->parish_id,
                'attendance_pct' => $attendancePct,
                'evaluation_pct' => $evaluationPct,
                'overall_pct' => $overallPct,
                'threshold_status' => $thresholdStatus,
                'computed_at' => Carbon::now(),
                'reviewed_by' => $options['reviewed_by'] ?? null,
                'review_notes' => $options['review_notes'] ?? null,
                'is_active' => true,
            ]
        );
    }

    /**
     * Resolve threshold status from overall percentage.
     */
    public function resolveThresholdStatus(float $overallPct): string
    {
        if ($overallPct < self::THRESHOLD_NO_APROBADO) {
            return 'no_aprobado';
        }

        if ($overallPct < self::THRESHOLD_RECUPERACION) {
            return 'recuperacion';
        }

        if ($overallPct < self::THRESHOLD_REVISION_ESPECIAL) {
            return 'revision_especial';
        }

        return 'aprobado_automatico';
    }

    /**
     * Weighted average across evaluations/scores.
     * Formula: sum(score * weight) / sum(weight) for all scored categories.
     *
     * @param  Collection<int, Evaluation>  $evaluations
     */
    public function weightedAverageFromEvaluations(Collection $evaluations): float
    {
        $totalWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($evaluations as $evaluation) {
            foreach ($evaluation->scores as $score) {
                $weight = (float) ($score->category?->weight ?? 0);
                if ($weight <= 0) {
                    continue;
                }

                $totalWeight += $weight;
                $weightedSum += ((float) $score->score) * $weight;
            }
        }

        if ($totalWeight <= 0) {
            return 0.0;
        }

        return round($weightedSum / $totalWeight, 2);
    }

    /**
     * Validate that category weights for a score set sum to 100.
     *
     * @param  array<int, array{evaluation_category_id: int, score: float|int|string}>  $scores
     * @param  Collection<int, \App\Models\EvaluationCategory>  $categories
     */
    public function categoryWeightsSumToHundred(array $scores, Collection $categories): bool
    {
        $ids = collect($scores)->pluck('evaluation_category_id')->unique()->filter();
        $sum = $categories->whereIn('id', $ids)->sum(fn ($category) => (float) $category->weight);

        return abs($sum - 100.0) < 0.01;
    }
}

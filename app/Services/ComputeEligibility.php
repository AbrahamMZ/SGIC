<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\LiturgicalCalendar;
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
     * Fixed mix for overall_pct (documented MVP).
     * overall_pct = ATTENDANCE_WEIGHT * attendance_pct + EVALUATION_WEIGHT * evaluation_pct
     */
    public const ATTENDANCE_WEIGHT = 0.5;

    public const EVALUATION_WEIGHT = 0.5;

    /**
     * Attendance category weights (must sum to 100).
     *
     * @var array<string, float>
     */
    public const ATTENDANCE_CATEGORY_WEIGHTS = [
        'class' => 30.0,
        'mass_ordinary' => 15.0,
        'mass_precept' => 20.0,
        'mass_festivity' => 10.0,
        'holy_hour' => 10.0,
        'retreat' => 15.0,
    ];

    /**
     * Map legacy liturgical event_type values onto compliance categories.
     *
     * @var array<string, string>
     */
    public const EVENT_TYPE_ALIASES = [
        'mass' => 'mass_ordinary',
        'meeting' => 'class',
        'celebration' => 'mass_festivity',
        'sacrament' => 'class',
    ];

    /**
     * Statuses that count as attended for percentage calculation.
     *
     * @var list<string>
     */
    public const ATTENDED_STATUSES = [
        'present',
        'late',
        'excused',
        'justified',
    ];

    /**
     * Compute (or refresh) sacrament eligibility for a student.
     *
     * evaluation_pct = weighted average of scores by category weight
     * across active evaluations for the given academic level (and optional school year).
     *
     * attendance_pct = weighted average by event type (class 30%, mass_ordinary 15%,
     * mass_precept 20%, mass_festivity 10%, holy_hour 10%, retreat 15%).
     * Categories without scheduled events are excluded and remaining weights renormalized.
     *
     * overall_pct = 50% attendance_pct + 50% evaluation_pct (ATTENDANCE_WEIGHT / EVALUATION_WEIGHT).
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
        $attendanceBreakdown = $this->attendancePercentageForStudent($student, $schoolYear);
        $attendancePct = $attendanceBreakdown['attendance_pct'];
        $overallPct = round(
            (self::ATTENDANCE_WEIGHT * $attendancePct) + (self::EVALUATION_WEIGHT * $evaluationPct),
            2
        );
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
     * Weighted attendance percentage for a student in an optional school year window.
     *
     * @return array{attendance_pct: float, categories: array<string, array{weight: float, events: int, attended: int, pct: float|null}>}
     */
    public function attendancePercentageForStudent(Student $student, ?string $schoolYear = null): array
    {
        [$from, $to] = $this->schoolYearBounds($schoolYear);

        $events = LiturgicalCalendar::query()
            ->where('parish_id', $student->parish_id)
            ->where('is_active', true)
            ->when($from, fn ($q) => $q->whereDate('event_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('event_date', '<=', $to))
            ->get(['id', 'event_type', 'max_attendance_points']);

        $attendances = Attendance::query()
            ->where('student_id', $student->id)
            ->where('parish_id', $student->parish_id)
            ->where('is_active', true)
            ->whereIn('event_id', $events->pluck('id'))
            ->get()
            ->keyBy('event_id');

        $categories = [];
        foreach (array_keys(self::ATTENDANCE_CATEGORY_WEIGHTS) as $category) {
            $categories[$category] = [
                'weight' => self::ATTENDANCE_CATEGORY_WEIGHTS[$category],
                'events' => 0,
                'attended' => 0,
                'pct' => null,
            ];
        }

        foreach ($events as $event) {
            $category = $this->normalizeEventType((string) $event->event_type);
            if ($category === null || ! array_key_exists($category, $categories)) {
                continue;
            }

            $categories[$category]['events']++;

            $attendance = $attendances->get($event->id);
            if ($attendance && in_array($attendance->attendance_status, self::ATTENDED_STATUSES, true)) {
                $categories[$category]['attended']++;
            }
        }

        $activeWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($categories as $category => $row) {
            if ($row['events'] <= 0) {
                continue;
            }

            $pct = round(($row['attended'] / $row['events']) * 100, 2);
            $categories[$category]['pct'] = $pct;
            $weight = (float) $row['weight'];
            $activeWeight += $weight;
            $weightedSum += $pct * $weight;
        }

        $attendancePct = $activeWeight > 0
            ? round($weightedSum / $activeWeight, 2)
            : 0.0;

        return [
            'attendance_pct' => $attendancePct,
            'categories' => $categories,
        ];
    }

    /**
     * Normalize liturgical event_type to a compliance category key.
     */
    public function normalizeEventType(string $eventType): ?string
    {
        $type = strtolower(trim($eventType));

        if (isset(self::EVENT_TYPE_ALIASES[$type])) {
            $type = self::EVENT_TYPE_ALIASES[$type];
        }

        if ($type === 'other' || $type === '') {
            return null;
        }

        return array_key_exists($type, self::ATTENDANCE_CATEGORY_WEIGHTS) ? $type : null;
    }

    /**
     * @return array{0: Carbon|null, 1: Carbon|null}
     */
    public function schoolYearBounds(?string $schoolYear): array
    {
        if ($schoolYear === null || ! preg_match('/^(\d{4})-(\d{4})$/', $schoolYear, $matches)) {
            return [null, null];
        }

        $startYear = (int) $matches[1];

        return [
            Carbon::create($startYear, 8, 1)->startOfDay(),
            Carbon::create($startYear + 1, 7, 31)->endOfDay(),
        ];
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

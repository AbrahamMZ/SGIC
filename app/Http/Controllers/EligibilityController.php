<?php

namespace App\Http\Controllers;

use App\Http\Requests\Eligibility\RecomputeEligibilityRequest;
use App\Models\AcademicLevel;
use App\Models\Evaluation;
use App\Models\Parish;
use App\Models\SacramentEligibility;
use App\Models\Student;
use App\Services\ComputeEligibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EligibilityController extends Controller
{
    public function __construct(private ComputeEligibility $computeEligibility) {}

    /**
     * List sacrament eligibility records.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = SacramentEligibility::query()
            ->with([
                'student:id,first_name,last_name,second_last_name,parish_id',
                'parish:id,name',
                'reviewer:id,name,last_name',
            ])
            ->latest('computed_at');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->parish_id);
        }

        if ($request->filled('sacrament_type')) {
            $query->where('sacrament_type', $request->sacrament_type);
        }

        if ($request->filled('threshold_status')) {
            $query->where('threshold_status', $request->threshold_status);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $eligibilities = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($eligibilities);
        }

        return Inertia::render('Eligibility/Index', [
            'eligibilities' => $eligibilities,
            'filters' => [
                'search' => $request->input('search'),
                'parish_id' => $request->input('parish_id'),
                'sacrament_type' => $request->input('sacrament_type'),
                'threshold_status' => $request->input('threshold_status'),
            ],
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
            'sacramentTypes' => SacramentEligibility::SACRAMENT_TYPES,
            'thresholdStatuses' => SacramentEligibility::THRESHOLD_STATUSES,
            'students' => $this->studentsForUser($user),
            'academicLevels' => $this->levelsForUser($user),
            'currentSchoolYear' => $this->currentSchoolYear(),
        ]);
    }

    /**
     * Show eligibility with evaluation score breakdown.
     */
    public function show(Request $request, SacramentEligibility $eligibility): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $eligibility);

        $eligibility->load([
            'student',
            'parish:id,name',
            'reviewer:id,name,last_name',
        ]);

        $evaluations = Evaluation::query()
            ->with(['scores.category', 'academicLevel:id,level_name,level_code'])
            ->where('student_id', $eligibility->student_id)
            ->where('parish_id', $eligibility->parish_id)
            ->where('is_active', true)
            ->latest()
            ->get();

        $breakdown = $evaluations->map(function (Evaluation $evaluation) {
            return [
                'id' => $evaluation->id,
                'period' => $evaluation->period,
                'period_label' => $evaluation->period_label,
                'school_year' => $evaluation->school_year,
                'status' => $evaluation->status,
                'academic_level' => $evaluation->academicLevel?->level_name,
                'weighted_average' => $evaluation->weighted_average,
                'scores' => $evaluation->scores->map(fn ($score) => [
                    'category' => $score->category?->name,
                    'weight' => $score->category?->weight,
                    'score' => $score->score,
                    'observation' => $score->observation,
                ]),
            ];
        });

        $attendanceBreakdown = $this->computeEligibility->attendancePercentageForStudent(
            $eligibility->student,
            $request->input('school_year')
        );

        $recovery = $eligibility->recoveryProcesses()->latest()->first();
        $specialReview = $eligibility->specialReviewProcesses()->latest()->first();

        if ($request->wantsJson()) {
            return response()->json([
                'eligibility' => $eligibility,
                'breakdown' => $breakdown,
                'attendance_breakdown' => $attendanceBreakdown,
                'recovery' => $recovery,
                'special_review' => $specialReview,
            ]);
        }

        return Inertia::render('Eligibility/Show', [
            'eligibility' => $eligibility,
            'breakdown' => $breakdown,
            'attendanceBreakdown' => $attendanceBreakdown,
            'attendanceNote' => 'overall_pct = 50% asistencia + 50% evaluación. Pesos asistencia: clase 30%, misa ordinaria 15%, precepto 20%, festividad 10%, hora santa 10%, retiro 15%.',
            'mix' => [
                'attendance_weight' => ComputeEligibility::ATTENDANCE_WEIGHT,
                'evaluation_weight' => ComputeEligibility::EVALUATION_WEIGHT,
            ],
            'recovery' => $recovery,
            'specialReview' => $specialReview,
        ]);
    }

    /**
     * Recompute eligibility for a student/sacrament.
     */
    public function recompute(RecomputeEligibilityRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $student = Student::query()->findOrFail($data['student_id']);

        if ($user->role !== 'admin' && $user->parish_id !== $student->parish_id) {
            abort(403, 'No autorizado para recalcular elegibilidad de este estudiante.');
        }

        $eligibility = $this->computeEligibility->handle($student, $data['sacrament_type'], [
            'academic_level_id' => $data['academic_level_id'] ?? null,
            'school_year' => $data['school_year'] ?? null,
            'reviewed_by' => $user->id,
            'review_notes' => $data['review_notes'] ?? null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Elegibilidad recalculada correctamente.',
                'eligibility' => $eligibility->load(['student', 'parish']),
            ]);
        }

        return redirect()
            ->route('eligibility.show', $eligibility)
            ->with('success', 'Elegibilidad recalculada correctamente.');
    }

    private function ensureParishAccess(Request $request, SacramentEligibility $eligibility): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $eligibility->parish_id) {
            abort(403, 'No autorizado para ver esta elegibilidad.');
        }
    }

    /**
     * @return \Illuminate\Support\Collection<int, Student>
     */
    private function studentsForUser(mixed $user)
    {
        $query = Student::query()->active()->orderBy('last_name')->orderBy('first_name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        return $query->limit(200)->get(['id', 'first_name', 'last_name', 'second_last_name', 'parish_id']);
    }

    /**
     * @return \Illuminate\Support\Collection<int, AcademicLevel>
     */
    private function levelsForUser(mixed $user)
    {
        $query = AcademicLevel::query()->active()->orderBy('level_code');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        return $query->get(['id', 'level_name', 'level_code', 'parish_id']);
    }

    private function currentSchoolYear(): string
    {
        $currentYear = (int) date('Y');
        $month = (int) date('n');

        if ($month >= 8) {
            return "{$currentYear}-".($currentYear + 1);
        }

        return ($currentYear - 1)."-{$currentYear}";
    }
}

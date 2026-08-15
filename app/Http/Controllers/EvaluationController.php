<?php

namespace App\Http\Controllers;

use App\Events\StudentPerformanceAlert;
use App\Http\Requests\Evaluation\StoreEvaluationRequest;
use App\Http\Requests\Evaluation\UpdateEvaluationRequest;
use App\Models\AcademicLevel;
use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\EvaluationScore;
use App\Models\Parish;
use App\Models\Student;
use App\Support\CurrentSchoolYear;
use App\Support\QualitativeScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class EvaluationController extends Controller
{
    /**
     * List evaluations with parish isolation.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Evaluation::query()
            ->with([
                'student:id,first_name,last_name,second_last_name,parish_id',
                'academicLevel:id,level_name,level_code',
                'parish:id,name',
                'scores.category:id,name,weight',
            ])
            ->latest();

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->parish_id);
        }

        if ($request->filled('school_year')) {
            $query->where('school_year', $request->school_year);
        }

        if ($request->filled('period')) {
            $query->where('period', $request->period);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $evaluations = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($evaluations);
        }

        return Inertia::render('Evaluations/Index', [
            'evaluations' => $evaluations,
            'filters' => [
                'search' => $request->input('search'),
                'parish_id' => $request->input('parish_id'),
                'school_year' => $request->input('school_year'),
                'period' => $request->input('period'),
                'status' => $request->input('status'),
            ],
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
            'periods' => Evaluation::PERIODS,
            'statuses' => Evaluation::STATUSES,
        ]);
    }

    /**
     * Create form.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('Evaluations/Create', $this->formOptions($request));
    }

    /**
     * Store evaluation + scores.
     */
    public function store(StoreEvaluationRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $scores = $data['scores'];
        unset($data['scores']);

        if ($user->role !== 'admin' && $user->parish_id) {
            $data['parish_id'] = $user->parish_id;
        }

        $evaluation = DB::transaction(function () use ($data, $scores) {
            $evaluation = Evaluation::create($data);

            foreach ($scores as $scoreData) {
                EvaluationScore::create([
                    'evaluation_id' => $evaluation->id,
                    'evaluation_category_id' => $scoreData['evaluation_category_id'],
                    'score' => $scoreData['score'],
                    'qualitative_label' => $scoreData['qualitative_label']
                        ?? QualitativeScore::codeFor((float) $scoreData['score']),
                    'observation' => $scoreData['observation'] ?? null,
                ]);
            }

            return $evaluation->load(['scores.category', 'student', 'academicLevel']);
        });

        $this->maybeDispatchPerformanceAlert($evaluation);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Evaluación registrada correctamente.',
                'evaluation' => $evaluation,
            ], 201);
        }

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', 'Evaluación registrada correctamente.');
    }

    /**
     * Show evaluation detail.
     */
    public function show(Request $request, Evaluation $evaluation): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $evaluation);

        $evaluation->load([
            'student',
            'academicLevel',
            'parish:id,name',
            'scores.category',
        ]);

        if ($request->wantsJson()) {
            return response()->json($evaluation);
        }

        return Inertia::render('Evaluations/Show', [
            'evaluation' => $evaluation,
            'weightedAverage' => $evaluation->weighted_average,
        ]);
    }

    /**
     * Edit form.
     */
    public function edit(Request $request, Evaluation $evaluation): Response
    {
        $this->ensureParishAccess($request, $evaluation);

        $evaluation->load(['scores', 'student', 'academicLevel']);

        return Inertia::render('Evaluations/Edit', [
            ...$this->formOptions($request, $evaluation->parish_id),
            'evaluation' => $evaluation,
        ]);
    }

    /**
     * Update evaluation + replace scores.
     */
    public function update(UpdateEvaluationRequest $request, Evaluation $evaluation): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $evaluation);

        $data = $request->validated();
        $scores = $data['scores'];
        unset($data['scores']);

        DB::transaction(function () use ($evaluation, $data, $scores) {
            $evaluation->update($data);
            $evaluation->scores()->delete();

            foreach ($scores as $scoreData) {
                EvaluationScore::create([
                    'evaluation_id' => $evaluation->id,
                    'evaluation_category_id' => $scoreData['evaluation_category_id'],
                    'score' => $scoreData['score'],
                    'qualitative_label' => $scoreData['qualitative_label']
                        ?? QualitativeScore::codeFor((float) $scoreData['score']),
                    'observation' => $scoreData['observation'] ?? null,
                ]);
            }
        });

        $evaluation = $evaluation->fresh(['scores.category', 'student', 'academicLevel']);
        $this->maybeDispatchPerformanceAlert($evaluation);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Evaluación actualizada correctamente.',
                'evaluation' => $evaluation->fresh(['scores.category', 'student', 'academicLevel']),
            ]);
        }

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', 'Evaluación actualizada correctamente.');
    }

    /**
     * Soft-deactivate evaluation.
     */
    public function destroy(Request $request, Evaluation $evaluation): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $evaluation);

        $evaluation->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Evaluación desactivada correctamente.',
            ]);
        }

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'Evaluación desactivada correctamente.');
    }

    /**
     * Shared form option payloads.
     *
     * @return array<string, mixed>
     */
    private function formOptions(Request $request, ?int $parishId = null): array
    {
        $user = $request->user();
        $effectiveParishId = $parishId
            ?? ($user->role === 'admin' ? $request->integer('parish_id') ?: null : $user->parish_id);

        $studentsQuery = Student::query()->active()->orderBy('last_name')->orderBy('first_name');
        $levelsQuery = AcademicLevel::query()->active()->orderBy('level_code');
        $categoriesQuery = EvaluationCategory::query()->active()->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $studentsQuery->where('parish_id', $user->parish_id);
            $levelsQuery->where('parish_id', $user->parish_id);
            $categoriesQuery->forParish($user->parish_id);
            $effectiveParishId = $user->parish_id;
        } elseif ($effectiveParishId) {
            $studentsQuery->where('parish_id', $effectiveParishId);
            $levelsQuery->where('parish_id', $effectiveParishId);
            $categoriesQuery->forParish($effectiveParishId);
        }

        $categories = $categoriesQuery->get(['id', 'name', 'weight', 'parish_id', 'description']);
        $weightSum = round((float) $categories->sum('weight'), 2);

        return [
            'students' => $studentsQuery->get(['id', 'first_name', 'last_name', 'second_last_name', 'parish_id']),
            'academicLevels' => $levelsQuery->get(['id', 'level_name', 'level_code', 'parish_id']),
            'categories' => $categories,
            'weightSum' => $weightSum,
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : Parish::query()->where('id', $user->parish_id)->get(['id', 'name']),
            'periods' => Evaluation::PERIODS,
            'statuses' => Evaluation::STATUSES,
            'defaultParishId' => $effectiveParishId,
            'currentSchoolYear' => CurrentSchoolYear::name($effectiveParishId),
            'qualitativeOptions' => QualitativeScore::options(),
        ];
    }

    private function ensureParishAccess(Request $request, Evaluation $evaluation): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $evaluation->parish_id) {
            abort(403, 'No autorizado para acceder a esta evaluación.');
        }
    }

    private function maybeDispatchPerformanceAlert(Evaluation $evaluation): void
    {
        $evaluation->loadMissing(['scores.category', 'student']);
        $average = $evaluation->weighted_average;

        if ($average !== null && $average <= 50) {
            StudentPerformanceAlert::dispatch($evaluation);
        }
    }
}

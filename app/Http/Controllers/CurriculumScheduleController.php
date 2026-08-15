<?php

namespace App\Http\Controllers;

use App\Actions\MaterializeCurriculumScheduleAction;
use App\Http\Requests\CurriculumSchedule\StoreCurriculumScheduleRequest;
use App\Models\AcademicLevel;
use App\Models\CurriculumSchedule;
use App\Models\Parish;
use App\Models\SchoolYear;
use App\Support\CurrentSchoolYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CurriculumScheduleController extends Controller
{
    public function __construct(private MaterializeCurriculumScheduleAction $materializeSchedule) {}

    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = CurriculumSchedule::query()
            ->with(['parish:id,name', 'schoolYear:id,name', 'academicLevel:id,level_name,level_code'])
            ->withCount('items')
            ->latest();

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        $schedules = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($schedules);
        }

        return Inertia::render('CurriculumSchedules/Index', [
            'schedules' => $schedules,
            'canManage' => $user->hasPermission('curriculum.manage'),
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();
        $parishId = $user->role === 'admin' ? $request->integer('parish_id') ?: null : $user->parish_id;

        return Inertia::render('CurriculumSchedules/Create', [
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : Parish::query()->where('id', $user->parish_id)->get(['id', 'name']),
            'schoolYears' => SchoolYear::query()
                ->active()
                ->when($parishId, fn ($q) => $q->where('parish_id', $parishId))
                ->orderByDesc('is_current')
                ->get(['id', 'name', 'parish_id']),
            'academicLevels' => AcademicLevel::query()
                ->where('is_active', true)
                ->when($parishId, fn ($q) => $q->where('parish_id', $parishId))
                ->orderBy('level_code')
                ->get(['id', 'level_name', 'level_code']),
            'defaultParishId' => $parishId,
            'currentSchoolYearId' => $parishId ? CurrentSchoolYear::recordForParish($parishId)?->id : null,
            'eventTypes' => $this->eventTypes(),
        ]);
    }

    public function store(StoreCurriculumScheduleRequest $request): RedirectResponse|JsonResponse
    {
        $this->ensureCanManage($request);

        $data = $request->validated();
        $items = $data['items'] ?? [];
        unset($data['items']);

        $user = $request->user();
        if ($user->role !== 'admin' && $user->parish_id) {
            $data['parish_id'] = $user->parish_id;
        }

        $schedule = CurriculumSchedule::query()->create($data);

        foreach ($items as $item) {
            $schedule->items()->create($item);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Retícula creada exitosamente.',
                'schedule' => $schedule->load('items'),
            ], 201);
        }

        return redirect()
            ->route('curriculum-schedules.show', $schedule)
            ->with('success', 'Retícula creada exitosamente.');
    }

    public function show(Request $request, CurriculumSchedule $curriculum_schedule): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $curriculum_schedule);
        $curriculum_schedule->load(['items.liturgicalCalendar', 'parish:id,name', 'schoolYear:id,name', 'academicLevel']);

        if ($request->wantsJson()) {
            return response()->json($curriculum_schedule);
        }

        return Inertia::render('CurriculumSchedules/Show', [
            'schedule' => $curriculum_schedule,
            'canManage' => $request->user()->hasPermission('curriculum.manage'),
        ]);
    }

    public function destroy(Request $request, CurriculumSchedule $curriculum_schedule): RedirectResponse|JsonResponse
    {
        $this->ensureCanManage($request);
        $this->ensureParishAccess($request, $curriculum_schedule);
        $curriculum_schedule->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Retícula desactivada.']);
        }

        return redirect()->route('curriculum-schedules.index')->with('success', 'Retícula desactivada.');
    }

    public function materialize(Request $request, CurriculumSchedule $curriculum_schedule): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $curriculum_schedule);
        $schedule = $this->materializeSchedule->handle($request->user(), $curriculum_schedule);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Retícula materializada en el calendario.',
                'schedule' => $schedule,
            ]);
        }

        return redirect()
            ->route('curriculum-schedules.show', $schedule)
            ->with('success', 'Retícula materializada en el calendario.');
    }

    private function ensureParishAccess(Request $request, CurriculumSchedule $schedule): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $schedule->parish_id) {
            abort(403, 'No autorizado para esta retícula.');
        }
    }

    private function ensureCanManage(Request $request): void
    {
        if (! $request->user()->hasPermission('curriculum.manage')) {
            abort(403, 'No autorizado para administrar la retícula.');
        }
    }

    /**
     * @return list<array{title: string, value: string}>
     */
    private function eventTypes(): array
    {
        return [
            ['title' => 'Clase', 'value' => 'class'],
            ['title' => 'Misa ordinaria', 'value' => 'mass_ordinary'],
            ['title' => 'Misa de precepto', 'value' => 'mass_precept'],
            ['title' => 'Misa de festividad', 'value' => 'mass_festivity'],
            ['title' => 'Hora santa', 'value' => 'holy_hour'],
            ['title' => 'Retiro', 'value' => 'retreat'],
            ['title' => 'Otro', 'value' => 'other'],
        ];
    }
}

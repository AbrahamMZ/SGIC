<?php

namespace App\Http\Controllers;

use App\Actions\ActivateSchoolYearAction;
use App\Http\Requests\SchoolYear\StoreSchoolYearRequest;
use App\Http\Requests\SchoolYear\UpdateSchoolYearRequest;
use App\Models\Parish;
use App\Models\SchoolYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class SchoolYearController extends Controller
{
    public function __construct(private ActivateSchoolYearAction $activateSchoolYear) {}

    /**
     * Display a listing of school years.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = SchoolYear::query()
            ->with('parish:id,name')
            ->orderByDesc('is_current')
            ->orderByDesc('starts_on');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->integer('parish_id'));
        }

        if ($request->has('is_active') && $request->input('is_active') !== '' && $request->input('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $schoolYears = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($schoolYears);
        }

        return Inertia::render('SchoolYears/Index', [
            'schoolYears' => $schoolYears,
            'filters' => [
                'parish_id' => $request->input('parish_id', ''),
                'is_active' => $request->input('is_active', ''),
            ],
            'parishes' => $this->parishesForUser($request),
        ]);
    }

    /**
     * Show the form for creating a new school year.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('SchoolYears/Create', [
            'parishes' => $this->parishesForUser($request),
            'defaultParishId' => $request->user()->role === 'admin'
                ? null
                : $request->user()->parish_id,
        ]);
    }

    /**
     * Store a newly created school year.
     */
    public function store(StoreSchoolYearRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id) {
            $data['parish_id'] = $user->parish_id;
        }

        $makeCurrent = (bool) ($data['is_current'] ?? false);
        $data['is_current'] = false;
        $data['is_active'] = $data['is_active'] ?? true;

        $schoolYear = SchoolYear::query()->create($data);

        if ($makeCurrent) {
            $schoolYear = $this->activateSchoolYear->handle($schoolYear);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Año lectivo creado exitosamente.',
                'school_year' => $schoolYear->load('parish:id,name'),
            ], 201);
        }

        return redirect()
            ->route('school-years.show', $schoolYear)
            ->with('success', 'Año lectivo creado exitosamente.');
    }

    /**
     * Display the specified school year.
     */
    public function show(Request $request, SchoolYear $schoolYear): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $schoolYear);
        $schoolYear->load('parish:id,name');

        if ($request->wantsJson()) {
            return response()->json($schoolYear);
        }

        return Inertia::render('SchoolYears/Show', [
            'schoolYear' => $schoolYear,
        ]);
    }

    /**
     * Show the form for editing the specified school year.
     */
    public function edit(Request $request, SchoolYear $schoolYear): Response
    {
        $this->ensureParishAccess($request, $schoolYear);

        return Inertia::render('SchoolYears/Edit', [
            'schoolYear' => $schoolYear->load('parish:id,name'),
            'parishes' => $this->parishesForUser($request),
        ]);
    }

    /**
     * Update the specified school year.
     */
    public function update(UpdateSchoolYearRequest $request, SchoolYear $schoolYear): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $schoolYear);

        $data = $request->validated();
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id) {
            $data['parish_id'] = $user->parish_id;
        }

        $makeCurrent = array_key_exists('is_current', $data) ? (bool) $data['is_current'] : null;
        unset($data['is_current']);

        $schoolYear->update($data);

        if ($makeCurrent === true) {
            $schoolYear = $this->activateSchoolYear->handle($schoolYear);
        } elseif ($makeCurrent === false) {
            $schoolYear->update(['is_current' => false]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Año lectivo actualizado exitosamente.',
                'school_year' => $schoolYear->fresh('parish:id,name'),
            ]);
        }

        return redirect()
            ->route('school-years.show', $schoolYear)
            ->with('success', 'Año lectivo actualizado exitosamente.');
    }

    /**
     * Mark the school year as the current year for its parish.
     */
    public function activate(Request $request, SchoolYear $schoolYear): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $schoolYear);

        $schoolYear = $this->activateSchoolYear->handle($schoolYear);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Año lectivo marcado como actual.',
                'school_year' => $schoolYear->load('parish:id,name'),
            ]);
        }

        return redirect()
            ->route('school-years.show', $schoolYear)
            ->with('success', 'Año lectivo marcado como actual.');
    }

    /**
     * Deactivate the specified school year.
     */
    public function destroy(Request $request, SchoolYear $schoolYear): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $schoolYear);

        $schoolYear->update([
            'is_active' => false,
            'is_current' => false,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Año lectivo desactivado exitosamente.',
            ]);
        }

        return redirect()
            ->route('school-years.index')
            ->with('success', 'Año lectivo desactivado exitosamente.');
    }

    private function ensureParishAccess(Request $request, SchoolYear $schoolYear): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $schoolYear->parish_id) {
            abort(403, 'No autorizado para acceder a este año lectivo.');
        }
    }

    /**
     * @return Collection<int, Parish>
     */
    private function parishesForUser(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return $user->parish_id
            ? Parish::query()->where('id', $user->parish_id)->where('is_active', true)->get(['id', 'name'])
            : collect();
    }
}

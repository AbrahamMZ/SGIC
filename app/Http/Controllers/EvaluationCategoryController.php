<?php

namespace App\Http\Controllers;

use App\Http\Requests\EvaluationCategory\StoreEvaluationCategoryRequest;
use App\Http\Requests\EvaluationCategory\UpdateEvaluationCategoryRequest;
use App\Models\EvaluationCategory;
use App\Models\Parish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EvaluationCategoryController extends Controller
{
    /**
     * List evaluation categories.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = EvaluationCategory::query()
            ->with('parish:id,name')
            ->orderByRaw('parish_id is null desc')
            ->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            // Listado de gestión: muestra parroquia + globales (no solo el set activo de captura).
            $query->where(function ($builder) use ($user) {
                $builder->whereNull('parish_id')
                    ->orWhere('parish_id', $user->parish_id);
            });
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $parishId = (int) $request->parish_id;
            $query->where(function ($builder) use ($parishId) {
                $builder->whereNull('parish_id')
                    ->orWhere('parish_id', $parishId);
            });
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->boolean('active_only', true)) {
            $query->active();
        }

        $categories = $query->paginate(20)->withQueryString();

        $weightSum = EvaluationCategory::query()
            ->active()
            ->when(
                $user->role !== 'admin' && $user->parish_id,
                fn ($q) => $q->forParish($user->parish_id),
                fn ($q) => $request->filled('parish_id')
                    ? $q->forParish((int) $request->parish_id)
                    : $q->whereNull('parish_id')
            )
            ->sum('weight');

        if ($request->wantsJson()) {
            return response()->json([
                'categories' => $categories,
                'weight_sum' => (float) $weightSum,
            ]);
        }

        return Inertia::render('EvaluationCategories/Index', [
            'categories' => $categories,
            'weightSum' => (float) $weightSum,
            'filters' => [
                'search' => $request->input('search'),
                'parish_id' => $request->input('parish_id'),
                'active_only' => $request->boolean('active_only', true),
            ],
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
        ]);
    }

    /**
     * Create form.
     */
    public function create(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('EvaluationCategories/Create', [
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : Parish::query()->where('id', $user->parish_id)->get(['id', 'name']),
            'canCreateGlobal' => $user->role === 'admin',
            'defaultParishId' => $user->role === 'admin' ? null : $user->parish_id,
        ]);
    }

    /**
     * Store a category.
     */
    public function store(StoreEvaluationCategoryRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        unset($data['is_global']);

        $category = EvaluationCategory::create([
            ...$data,
            'is_active' => $data['is_active'] ?? true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Categoría creada correctamente.',
                'category' => $category,
            ], 201);
        }

        return redirect()
            ->route('evaluation-categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    /**
     * Edit form.
     */
    public function edit(Request $request, EvaluationCategory $evaluationCategory): Response|RedirectResponse
    {
        if ($response = $this->authorizeParishAccess($request, $evaluationCategory)) {
            return $response;
        }

        return Inertia::render('EvaluationCategories/Edit', [
            'category' => $evaluationCategory->load('parish:id,name'),
        ]);
    }

    /**
     * Update a category.
     */
    public function update(
        UpdateEvaluationCategoryRequest $request,
        EvaluationCategory $evaluationCategory
    ): RedirectResponse|JsonResponse {
        if ($response = $this->authorizeParishAccess($request, $evaluationCategory)) {
            return $response;
        }

        $evaluationCategory->update($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Categoría actualizada correctamente.',
                'category' => $evaluationCategory->fresh(),
            ]);
        }

        return redirect()
            ->route('evaluation-categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Soft-deactivate a category.
     */
    public function destroy(Request $request, EvaluationCategory $evaluationCategory): RedirectResponse|JsonResponse
    {
        if ($response = $this->authorizeParishAccess($request, $evaluationCategory)) {
            return $response;
        }

        $evaluationCategory->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Categoría desactivada correctamente.',
            ]);
        }

        return redirect()
            ->route('evaluation-categories.index')
            ->with('success', 'Categoría desactivada correctamente.');
    }

    private function authorizeParishAccess(Request $request, EvaluationCategory $category): ?RedirectResponse
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return null;
        }

        if ($category->parish_id === null || $category->parish_id !== $user->parish_id) {
            abort(403, 'No autorizado para gestionar esta categoría.');
        }

        return null;
    }
}

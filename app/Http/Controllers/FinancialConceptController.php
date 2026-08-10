<?php

namespace App\Http\Controllers;

use App\Http\Requests\FinancialConcept\StoreFinancialConceptRequest;
use App\Http\Requests\FinancialConcept\UpdateFinancialConceptRequest;
use App\Models\FinancialConcept;
use App\Models\Parish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FinancialConceptController extends Controller
{
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = FinancialConcept::query()
            ->with('parish:id,name')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->forParish($user->parish_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('active_only', true)) {
            $query->active();
        }

        $concepts = $query->paginate(20)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($concepts);
        }

        return Inertia::render('Finance/Concepts/Index', [
            'concepts' => $concepts,
            'filters' => [
                'search' => $request->input('search'),
                'type' => $request->input('type'),
                'active_only' => $request->boolean('active_only', true),
            ],
            'types' => FinancialConcept::TYPES,
            'categories' => FinancialConcept::CATEGORIES,
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Finance/Concepts/Create', [
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : Parish::query()->where('id', $user->parish_id)->get(['id', 'name']),
            'types' => FinancialConcept::TYPES,
            'categories' => FinancialConcept::CATEGORIES,
            'defaultParishId' => $user->role === 'admin' ? null : $user->parish_id,
        ]);
    }

    public function store(StoreFinancialConceptRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $concept = FinancialConcept::query()->create([
            ...$data,
            'is_active' => $data['is_active'] ?? true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Concepto creado correctamente.',
                'concept' => $concept,
            ], 201);
        }

        return redirect()
            ->route('finance.concepts.index')
            ->with('success', 'Concepto creado correctamente.');
    }

    public function edit(Request $request, FinancialConcept $concept): Response
    {
        $this->ensureParishAccess($request, $concept->parish_id);

        return Inertia::render('Finance/Concepts/Edit', [
            'concept' => $concept->load('parish:id,name'),
            'types' => FinancialConcept::TYPES,
            'categories' => FinancialConcept::CATEGORIES,
        ]);
    }

    public function update(
        UpdateFinancialConceptRequest $request,
        FinancialConcept $concept
    ): RedirectResponse|JsonResponse {
        $this->ensureParishAccess($request, $concept->parish_id);
        $concept->update($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Concepto actualizado correctamente.',
                'concept' => $concept->fresh(),
            ]);
        }

        return redirect()
            ->route('finance.concepts.index')
            ->with('success', 'Concepto actualizado correctamente.');
    }

    public function destroy(Request $request, FinancialConcept $concept): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $concept->parish_id);
        $concept->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Concepto desactivado correctamente.']);
        }

        return redirect()
            ->route('finance.concepts.index')
            ->with('success', 'Concepto desactivado correctamente.');
    }

    private function ensureParishAccess(Request $request, ?int $parishId): void
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            return;
        }

        if ($parishId !== null && $parishId !== $user->parish_id) {
            abort(403, 'No autorizado para gestionar este concepto.');
        }
    }
}

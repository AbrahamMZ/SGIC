<?php

namespace App\Http\Controllers;

use App\Http\Requests\Parish\StoreParishRequest;
use App\Http\Requests\Parish\UpdateParishRequest;
use App\Models\Parish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ParishController extends Controller
{
    /**
     * Display a listing of parishes.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $query = Parish::query()
            ->withCount(['users', 'students'])
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active') && $request->input('is_active') !== '' && $request->input('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $parishes = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($parishes);
        }

        return Inertia::render('Parishes/Index', [
            'parishes' => $parishes,
            'filters' => [
                'search' => $request->input('search', ''),
                'is_active' => $request->input('is_active', ''),
            ],
        ]);
    }

    /**
     * Show the form for creating a new parish.
     */
    public function create(): Response
    {
        return Inertia::render('Parishes/Create');
    }

    /**
     * Store a newly created parish.
     */
    public function store(StoreParishRequest $request): RedirectResponse|JsonResponse
    {
        $parish = Parish::query()->create($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Parroquia creada exitosamente.',
                'parish' => $parish,
            ], 201);
        }

        return redirect()
            ->route('parishes.show', $parish)
            ->with('success', 'Parroquia creada exitosamente.');
    }

    /**
     * Display the specified parish.
     */
    public function show(Request $request, Parish $parish): Response|JsonResponse
    {
        $parish->loadCount(['users', 'students']);

        if ($request->wantsJson()) {
            return response()->json($parish);
        }

        return Inertia::render('Parishes/Show', [
            'parish' => $parish,
        ]);
    }

    /**
     * Show the form for editing the specified parish.
     */
    public function edit(Parish $parish): Response
    {
        return Inertia::render('Parishes/Edit', [
            'parish' => $parish,
        ]);
    }

    /**
     * Update the specified parish.
     */
    public function update(UpdateParishRequest $request, Parish $parish): RedirectResponse|JsonResponse
    {
        $parish->update($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Parroquia actualizada exitosamente.',
                'parish' => $parish->fresh(),
            ]);
        }

        return redirect()
            ->route('parishes.show', $parish)
            ->with('success', 'Parroquia actualizada exitosamente.');
    }

    /**
     * Deactivate the specified parish.
     */
    public function destroy(Request $request, Parish $parish): RedirectResponse|JsonResponse
    {
        $parish->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Parroquia {$parish->name} desactivada exitosamente.",
            ]);
        }

        return redirect()
            ->route('parishes.index')
            ->with('success', "Parroquia {$parish->name} desactivada exitosamente.");
    }

    /**
     * Permanently delete the specified parish (admin only).
     */
    public function forceDelete(Request $request, Parish $parish): RedirectResponse|JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Solo los administradores pueden eliminar permanentemente.');
        }

        $name = $parish->name;
        $parish->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Parroquia {$name} eliminada permanentemente.",
            ]);
        }

        return redirect()
            ->route('parishes.index')
            ->with('success', "Parroquia {$name} eliminada permanentemente.");
    }
}

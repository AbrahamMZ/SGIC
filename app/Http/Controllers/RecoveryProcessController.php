<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecoveryProcess\CompleteRecoveryProcessRequest;
use App\Http\Requests\RecoveryProcess\StoreRecoveryProcessRequest;
use App\Models\RecoveryProcess;
use App\Models\SacramentEligibility;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RecoveryProcessController extends Controller
{
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = RecoveryProcess::query()
            ->with([
                'student:id,first_name,last_name,second_last_name,parish_id',
                'parish:id,name',
                'eligibility:id,sacrament_type,overall_pct,threshold_status',
                'assignee:id,name,last_name',
            ])
            ->latest();

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $processes = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($processes);
        }

        return Inertia::render('Recovery/Index', [
            'processes' => $processes,
            'filters' => [
                'status' => $request->input('status'),
            ],
            'statuses' => RecoveryProcess::STATUSES,
            'types' => RecoveryProcess::TYPES,
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        $eligibilities = SacramentEligibility::query()
            ->with('student:id,first_name,last_name,second_last_name')
            ->where('threshold_status', 'recuperacion')
            ->where('is_active', true)
            ->when($user->role !== 'admin' && $user->parish_id, fn ($q) => $q->where('parish_id', $user->parish_id))
            ->latest('computed_at')
            ->limit(100)
            ->get();

        $catequistas = User::query()
            ->where('is_active', true)
            ->whereIn('role', ['admin', 'secretario', 'catequista'])
            ->when($user->role !== 'admin' && $user->parish_id, fn ($q) => $q->where('parish_id', $user->parish_id))
            ->orderBy('name')
            ->get(['id', 'name', 'last_name', 'role']);

        return Inertia::render('Recovery/Create', [
            'eligibilities' => $eligibilities,
            'types' => RecoveryProcess::TYPES,
            'catequistas' => $catequistas,
            'preselectedEligibilityId' => $request->integer('eligibility_id') ?: null,
        ]);
    }

    public function store(StoreRecoveryProcessRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $eligibility = SacramentEligibility::query()->findOrFail($data['sacrament_eligibility_id']);

        if ($user->role !== 'admin' && $user->parish_id !== $eligibility->parish_id) {
            abort(403, 'No autorizado para crear recuperación en esta parroquia.');
        }

        if ($eligibility->threshold_status !== 'recuperacion') {
            return $this->errorResponse($request, 'Solo se puede crear recuperación para estado "recuperacion" (50–70%).', 422);
        }

        $process = RecoveryProcess::query()->create([
            'sacrament_eligibility_id' => $eligibility->id,
            'student_id' => $eligibility->student_id,
            'parish_id' => $eligibility->parish_id,
            'recovery_type' => $data['recovery_type'],
            'recovery_description' => $data['recovery_description'] ?? null,
            'scheduled_date' => $data['scheduled_date'] ?? null,
            'assigned_to' => $data['assigned_to'] ?? $user->id,
            'status' => 'pending',
            'is_active' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Proceso de recuperación creado.',
                'process' => $process->load(['student', 'eligibility']),
            ], 201);
        }

        return redirect()
            ->route('recovery.show', $process)
            ->with('success', 'Proceso de recuperación creado.');
    }

    public function show(Request $request, RecoveryProcess $recovery): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $recovery);

        $recovery->load([
            'student',
            'parish:id,name',
            'eligibility',
            'assignee:id,name,last_name',
            'evaluator:id,name,last_name',
        ]);

        if ($request->wantsJson()) {
            return response()->json($recovery);
        }

        return Inertia::render('Recovery/Show', [
            'process' => $recovery,
        ]);
    }

    public function complete(
        CompleteRecoveryProcessRequest $request,
        RecoveryProcess $recovery
    ): RedirectResponse|JsonResponse {
        $this->ensureParishAccess($request, $recovery);
        $user = $request->user();
        $data = $request->validated();

        if (in_array($recovery->status, ['completed', 'approved', 'failed'], true)) {
            return $this->errorResponse($request, 'Este proceso de recuperación ya fue cerrado.', 422);
        }

        $approved = (bool) $data['approved'];
        $score = (float) $data['recovery_score'];
        $eligibility = $recovery->eligibility;

        $finalPct = round(
            max((float) $eligibility->overall_pct, ($score + (float) $eligibility->overall_pct) / 2),
            2
        );

        $recovery->update([
            'recovery_score' => $score,
            'evaluation_comments' => $data['evaluation_comments'] ?? null,
            'evaluated_by' => $user->id,
            'evaluated_at' => now(),
            'status' => $approved ? 'approved' : 'failed',
            'final_compliance_percentage' => $finalPct,
            'final_sacrament_eligible' => $approved && $finalPct >= 70,
        ]);

        if ($approved && $finalPct >= 90) {
            $eligibility->update([
                'overall_pct' => $finalPct,
                'threshold_status' => 'aprobado_automatico',
                'reviewed_by' => $user->id,
                'review_notes' => 'Actualizado tras recuperación aprobada.',
            ]);
        } elseif ($approved && $finalPct >= 70) {
            $eligibility->update([
                'overall_pct' => $finalPct,
                'threshold_status' => 'revision_especial',
                'reviewed_by' => $user->id,
                'review_notes' => 'Recuperación aprobada; pasa a revisión especial.',
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $approved ? 'Recuperación aprobada.' : 'Recuperación marcada como fallida.',
                'process' => $recovery->fresh(['eligibility', 'student']),
            ]);
        }

        return redirect()
            ->route('recovery.show', $recovery)
            ->with('success', $approved ? 'Recuperación aprobada.' : 'Recuperación marcada como fallida.');
    }

    private function ensureParishAccess(Request $request, RecoveryProcess $recovery): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $recovery->parish_id) {
            abort(403, 'No autorizado para este proceso de recuperación.');
        }
    }

    private function errorResponse(Request $request, string $message, int $status): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()->back()->with('error', $message);
    }
}

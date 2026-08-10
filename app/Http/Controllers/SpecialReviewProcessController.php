<?php

namespace App\Http\Controllers;

use App\Http\Requests\SpecialReviewProcess\DecideSpecialReviewProcessRequest;
use App\Http\Requests\SpecialReviewProcess\StoreSpecialReviewProcessRequest;
use App\Models\SacramentEligibility;
use App\Models\SpecialReviewProcess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SpecialReviewProcessController extends Controller
{
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = SpecialReviewProcess::query()
            ->with([
                'student:id,first_name,last_name,second_last_name,parish_id',
                'parish:id,name',
                'eligibility:id,sacrament_type,overall_pct,threshold_status',
                'priest:id,name,last_name',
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

        return Inertia::render('SpecialReview/Index', [
            'processes' => $processes,
            'filters' => [
                'status' => $request->input('status'),
            ],
            'statuses' => SpecialReviewProcess::STATUSES,
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        $eligibilities = SacramentEligibility::query()
            ->with('student:id,first_name,last_name,second_last_name')
            ->where('threshold_status', 'revision_especial')
            ->where('is_active', true)
            ->when($user->role !== 'admin' && $user->parish_id, fn ($q) => $q->where('parish_id', $user->parish_id))
            ->latest('computed_at')
            ->limit(100)
            ->get();

        return Inertia::render('SpecialReview/Create', [
            'eligibilities' => $eligibilities,
            'preselectedEligibilityId' => $request->integer('eligibility_id') ?: null,
        ]);
    }

    public function store(StoreSpecialReviewProcessRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $eligibility = SacramentEligibility::query()->findOrFail($data['sacrament_eligibility_id']);

        if ($user->role !== 'admin' && $user->parish_id !== $eligibility->parish_id) {
            abort(403, 'No autorizado para crear revisión especial en esta parroquia.');
        }

        if ($eligibility->threshold_status !== 'revision_especial') {
            return $this->errorResponse($request, 'Solo se puede crear revisión especial para estado "revision_especial" (70–90%).', 422);
        }

        $process = SpecialReviewProcess::query()->create([
            'sacrament_eligibility_id' => $eligibility->id,
            'student_id' => $eligibility->student_id,
            'parish_id' => $eligibility->parish_id,
            'reviewing_priest' => $user->role === 'admin' ? $user->id : null,
            'review_date' => $data['review_date'] ?? now()->toDateString(),
            'review_comments' => $data['review_comments'] ?? null,
            'status' => 'pending',
            'is_active' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Proceso de revisión especial creado.',
                'process' => $process->load(['student', 'eligibility']),
            ], 201);
        }

        return redirect()
            ->route('special-review.show', $process)
            ->with('success', 'Proceso de revisión especial creado.');
    }

    public function show(Request $request, SpecialReviewProcess $specialReview): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $specialReview);

        $specialReview->load([
            'student',
            'parish:id,name',
            'eligibility',
            'priest:id,name,last_name',
            'decisionMaker:id,name,last_name',
        ]);

        if ($request->wantsJson()) {
            return response()->json($specialReview);
        }

        return Inertia::render('SpecialReview/Show', [
            'process' => $specialReview,
            'canDecide' => $request->user()->role === 'admin',
            'decisions' => SpecialReviewProcess::DECISIONS,
            'recommendations' => SpecialReviewProcess::RECOMMENDATIONS,
        ]);
    }

    public function approve(
        DecideSpecialReviewProcessRequest $request,
        SpecialReviewProcess $specialReview
    ): RedirectResponse|JsonResponse {
        return $this->decide($request, $specialReview, forceDecision: 'approved_for_sacrament');
    }

    public function deny(
        DecideSpecialReviewProcessRequest $request,
        SpecialReviewProcess $specialReview
    ): RedirectResponse|JsonResponse {
        return $this->decide($request, $specialReview, forceDecision: 'not_approved');
    }

    public function decide(
        DecideSpecialReviewProcessRequest $request,
        SpecialReviewProcess $specialReview,
        ?string $forceDecision = null
    ): RedirectResponse|JsonResponse {
        $user = $request->user();

        if ($user->role !== 'admin') {
            abort(403, 'Solo el párroco (admin) puede decidir la revisión especial.');
        }

        $this->ensureParishAccess($request, $specialReview);

        if ($specialReview->status === 'completed') {
            return $this->errorResponse($request, 'Esta revisión especial ya fue decidida.', 422);
        }

        $data = $request->validated();
        $decision = $forceDecision ?? ($data['final_decision'] ?? null);

        if (! in_array($decision, SpecialReviewProcess::DECISIONS, true)) {
            return $this->errorResponse($request, 'La decisión final es obligatoria.', 422);
        }

        $approved = $decision === 'approved_for_sacrament';

        $specialReview->update([
            'doctrinal_knowledge_score' => $data['doctrinal_knowledge_score'] ?? null,
            'spiritual_maturity_score' => $data['spiritual_maturity_score'] ?? null,
            'community_participation_score' => $data['community_participation_score'] ?? null,
            'family_involvement_score' => $data['family_involvement_score'] ?? null,
            'review_recommendation' => $data['review_recommendation'] ?? ($approved ? 'approve' : 'deny'),
            'review_comments' => $data['review_comments'] ?? $specialReview->review_comments,
            'reviewing_priest' => $user->id,
            'status' => 'completed',
            'final_decision' => $decision,
            'final_decision_by' => $user->id,
            'final_decision_at' => now(),
            'final_sacrament_eligible' => $approved,
        ]);

        $specialReview->eligibility->update([
            'reviewed_by' => $user->id,
            'review_notes' => $approved
                ? 'Revisión especial aprobada por párroco.'
                : 'Revisión especial denegada por párroco.',
        ]);

        $message = $approved
            ? 'Revisión especial aprobada para sacramento.'
            : 'Revisión especial denegada.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'process' => $specialReview->fresh(['eligibility', 'student']),
            ]);
        }

        return redirect()
            ->route('special-review.show', $specialReview)
            ->with('success', $message);
    }

    private function ensureParishAccess(Request $request, SpecialReviewProcess $process): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $process->parish_id) {
            abort(403, 'No autorizado para este proceso de revisión especial.');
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

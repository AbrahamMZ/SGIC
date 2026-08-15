<?php

namespace App\Http\Controllers;

use App\Actions\AuthorizeLateEnrollmentAction;
use App\Actions\EnrollStudentAction;
use App\Actions\PayEnrollmentCashAction;
use App\Http\Requests\Enrollment\AuthorizeLateEnrollmentRequest;
use App\Http\Requests\Enrollment\PayEnrollmentCashRequest;
use App\Http\Requests\Enrollment\StoreEnrollmentRequest;
use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\Parish;
use App\Models\Student;
use App\Support\CurrentSchoolYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class EnrollmentController extends Controller
{
    public function __construct(
        private EnrollStudentAction $enrollStudent,
        private AuthorizeLateEnrollmentAction $authorizeLateEnrollment,
        private PayEnrollmentCashAction $payEnrollmentCash,
    ) {}

    /**
     * Display a listing of enrollments.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Enrollment::with(['student', 'academicLevel', 'parish'])
            ->orderBy('enrollment_date', 'desc');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('academic_level_id')) {
            $query->where('academic_level_id', $request->academic_level_id);
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->parish_id);
        }

        if ($request->filled('school_year')) {
            $query->where('school_year', $request->school_year);
        } else {
            $query->where('school_year', CurrentSchoolYear::name($user->parish_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('is_active') && $request->input('is_active') !== '' && $request->input('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $enrollments = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($enrollments);
        }

        return Inertia::render('Enrollments/Index', [
            'enrollments' => $enrollments,
            'students' => $this->studentsForUser($request),
            'academicLevels' => AcademicLevel::where('is_active', true)
                ->orderBy('level_name')
                ->orderBy('level_code')
                ->get(['id', 'level_name', 'level_code']),
            'parishes' => $this->parishesForUser($request),
            'currentSchoolYear' => CurrentSchoolYear::name($user->parish_id),
            'filters' => [
                'student_id' => $request->input('student_id', ''),
                'academic_level_id' => $request->input('academic_level_id', ''),
                'parish_id' => $request->input('parish_id', ''),
                'school_year' => $request->input('school_year', CurrentSchoolYear::name($user->parish_id)),
                'status' => $request->input('status', ''),
                'is_active' => $request->input('is_active', ''),
            ],
        ]);
    }

    /**
     * Show the form for creating a new enrollment.
     */
    public function create(Request $request): Response
    {
        $user = $request->user();
        $parishId = $user->role === 'admin' ? $request->integer('parish_id') ?: $user->parish_id : $user->parish_id;
        $currentYear = $parishId ? CurrentSchoolYear::recordForParish($parishId) : null;

        return Inertia::render('Enrollments/Create', [
            'students' => $this->studentsForUser($request),
            'academicLevels' => AcademicLevel::where('is_active', true)
                ->orderBy('level_name')
                ->orderBy('level_code')
                ->get(['id', 'level_name', 'level_code']),
            'parishes' => $this->parishesForUser($request),
            'defaultParishId' => $user->role === 'admin' ? null : $user->parish_id,
            'currentSchoolYear' => $currentYear?->name ?? CurrentSchoolYear::name($parishId),
            'currentSchoolYearId' => $currentYear?->id,
            'enrollmentWindowOpen' => $currentYear?->is_enrollment_open ?? true,
            'canLateAuthorize' => $user->hasPermission('enrollments.late_authorize'),
            'statuses' => Enrollment::STATUSES,
        ]);
    }

    /**
     * Store a newly created enrollment in storage.
     */
    public function store(StoreEnrollmentRequest $request): RedirectResponse|JsonResponse
    {
        $enrollment = $this->enrollStudent->handle($request->user(), $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $this->storeMessage($enrollment),
                'enrollment' => $enrollment->load(['student', 'academicLevel', 'parish']),
            ], 201);
        }

        return redirect()
            ->route('enrollments.show', $enrollment)
            ->with('success', $this->storeMessage($enrollment));
    }

    /**
     * Display the specified enrollment.
     */
    public function show(Request $request, Enrollment $enrollment): Response|JsonResponse
    {
        $enrollment->load(['student', 'academicLevel', 'parish', 'paymentTransaction', 'lateAuthorizer', 'schoolYearRecord']);

        if ($request->wantsJson()) {
            return response()->json($enrollment);
        }

        $user = $request->user();

        return Inertia::render('Enrollments/Show', [
            'enrollment' => $enrollment,
            'canPayCash' => $user->hasPermission('payments.record'),
            'canAuthorizeLate' => $user->hasPermission('enrollments.late_authorize'),
        ]);
    }

    /**
     * Show the form for editing the specified enrollment.
     */
    public function edit(Request $request, Enrollment $enrollment): Response
    {
        $enrollment->load(['student', 'academicLevel', 'parish']);

        return Inertia::render('Enrollments/Edit', [
            'enrollment' => $enrollment,
            'students' => $this->studentsForUser($request),
            'academicLevels' => AcademicLevel::where('is_active', true)
                ->orderBy('level_name')
                ->orderBy('level_code')
                ->get(['id', 'level_name', 'level_code']),
            'parishes' => $this->parishesForUser($request),
            'statuses' => Enrollment::STATUSES,
        ]);
    }

    /**
     * Update the specified enrollment in storage.
     */
    public function update(StoreEnrollmentRequest $request, Enrollment $enrollment): RedirectResponse|JsonResponse
    {
        try {
            $enrollment->update($request->only([
                'observation',
                'enrollment_date',
            ]));

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Inscripción actualizada exitosamente.',
                    'enrollment' => $enrollment->fresh(['student', 'academicLevel', 'parish']),
                ]);
            }

            return redirect()
                ->route('enrollments.show', $enrollment)
                ->with('success', 'Inscripción actualizada exitosamente.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al actualizar la inscripción.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al actualizar la inscripción: '.$e->getMessage());
        }
    }

    /**
     * Authorize a late enrollment so it can be paid.
     */
    public function authorizeLate(AuthorizeLateEnrollmentRequest $request, Enrollment $enrollment): RedirectResponse|JsonResponse
    {
        $enrollment = $this->authorizeLateEnrollment->handle($request->user(), $enrollment);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Inscripción extemporánea autorizada.',
                'enrollment' => $enrollment->load(['student', 'academicLevel', 'parish']),
            ]);
        }

        return redirect()
            ->route('enrollments.show', $enrollment)
            ->with('success', 'Inscripción extemporánea autorizada.');
    }

    /**
     * Register a cash inscription payment and activate the enrollment.
     */
    public function payCash(PayEnrollmentCashRequest $request, Enrollment $enrollment): RedirectResponse|JsonResponse
    {
        $enrollment = $this->payEnrollmentCash->handle($request->user(), $enrollment, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Pago de inscripción registrado. La inscripción está activa.',
                'enrollment' => $enrollment->load(['student', 'academicLevel', 'parish', 'paymentTransaction']),
            ]);
        }

        return redirect()
            ->route('enrollments.show', $enrollment)
            ->with('success', 'Pago de inscripción registrado. La inscripción está activa.');
    }

    /**
     * Deactivate the specified enrollment.
     */
    public function destroy(Request $request, Enrollment $enrollment): RedirectResponse|JsonResponse
    {
        try {
            $enrollment->update(['is_active' => false]);

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Inscripción desactivada exitosamente.',
                ]);
            }

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Inscripción desactivada exitosamente.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al desactivar la inscripción.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al desactivar la inscripción: '.$e->getMessage());
        }
    }

    /**
     * Get current active school year (calendar fallback).
     */
    public function getCurrentSchoolYear(): string
    {
        return CurrentSchoolYear::inferredName();
    }

    private function storeMessage(Enrollment $enrollment): string
    {
        if ($enrollment->status === Enrollment::STATUS_LATE_PENDING) {
            return 'Inscripción extemporánea registrada. Requiere autorización.';
        }

        return 'Inscripción registrada. Pendiente de pago.';
    }

    /**
     * @return Collection<int, Student>
     */
    private function studentsForUser(Request $request)
    {
        $user = $request->user();
        $query = Student::where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('first_name');

        if ($user->role !== 'admin') {
            $query->where('parish_id', $user->parish_id ?? 0);
        }

        return $query->get(['id', 'first_name', 'last_name', 'second_last_name', 'parish_id']);
    }

    /**
     * @return Collection<int, Parish>
     */
    private function parishesForUser(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return Parish::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return $user->parish_id
            ? Parish::where('id', $user->parish_id)->where('is_active', true)->get(['id', 'name'])
            : collect();
    }
}

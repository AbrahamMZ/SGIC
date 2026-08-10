<?php

namespace App\Http\Controllers;

use App\Http\Requests\Enrollment\StoreEnrollmentRequest;
use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\Parish;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EnrollmentController extends Controller
{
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
            $query->where('school_year', $this->getCurrentSchoolYear());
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
            'currentSchoolYear' => $this->getCurrentSchoolYear(),
            'filters' => [
                'student_id' => $request->input('student_id', ''),
                'academic_level_id' => $request->input('academic_level_id', ''),
                'parish_id' => $request->input('parish_id', ''),
                'school_year' => $request->input('school_year', $this->getCurrentSchoolYear()),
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
        return Inertia::render('Enrollments/Create', [
            'students' => $this->studentsForUser($request),
            'academicLevels' => AcademicLevel::where('is_active', true)
                ->orderBy('level_name')
                ->orderBy('level_code')
                ->get(['id', 'level_name', 'level_code']),
            'parishes' => $this->parishesForUser($request),
            'defaultParishId' => $request->user()->role === 'admin'
                ? null
                : $request->user()->parish_id,
            'currentSchoolYear' => $this->getCurrentSchoolYear(),
            'statuses' => ['active', 'inactive', 'completed', 'cancelled'],
        ]);
    }

    /**
     * Store a newly created enrollment in storage.
     */
    public function store(StoreEnrollmentRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $existingEnrollment = Enrollment::where('student_id', $request->student_id)
                ->where('academic_level_id', $request->academic_level_id)
                ->where('school_year', $request->school_year)
                ->where('is_active', true)
                ->first();

            if ($existingEnrollment) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => 'El estudiante ya está inscrito en este nivel académico para el año lectivo especificado.',
                        'enrollment' => $existingEnrollment,
                    ], 409);
                }

                return back()
                    ->withInput()
                    ->with('error', 'El estudiante ya está inscrito en este nivel académico para el año lectivo especificado.');
            }

            $enrollment = Enrollment::create($request->only([
                'student_id',
                'academic_level_id',
                'parish_id',
                'enrollment_date',
                'school_year',
                'status',
                'observation',
                'is_active',
            ]));

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Inscripción registrada exitosamente.',
                    'enrollment' => $enrollment->load(['student', 'academicLevel', 'parish']),
                ], 201);
            }

            return redirect()
                ->route('enrollments.show', $enrollment)
                ->with('success', 'Inscripción registrada exitosamente.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al registrar la inscripción.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al registrar la inscripción: '.$e->getMessage());
        }
    }

    /**
     * Display the specified enrollment.
     */
    public function show(Request $request, Enrollment $enrollment): Response|JsonResponse
    {
        $enrollment->load(['student', 'academicLevel', 'parish']);

        if ($request->wantsJson()) {
            return response()->json($enrollment);
        }

        return Inertia::render('Enrollments/Show', [
            'enrollment' => $enrollment,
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
            'statuses' => ['active', 'inactive', 'completed', 'cancelled'],
        ]);
    }

    /**
     * Update the specified enrollment in storage.
     */
    public function update(StoreEnrollmentRequest $request, Enrollment $enrollment): RedirectResponse|JsonResponse
    {
        try {
            $enrollment->update($request->only([
                'student_id',
                'academic_level_id',
                'parish_id',
                'enrollment_date',
                'school_year',
                'status',
                'observation',
                'is_active',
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
     * Get current active school year.
     */
    public function getCurrentSchoolYear(): string
    {
        $currentYear = (int) date('Y');
        $month = (int) date('n');

        if ($month >= 8) {
            return "{$currentYear}-".($currentYear + 1);
        }

        return ($currentYear - 1)."-{$currentYear}";
    }

    /**
     * @return \Illuminate\Support\Collection<int, Student>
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
     * @return \Illuminate\Support\Collection<int, Parish>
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

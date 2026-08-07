<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\AcademicLevel;
use App\Models\Parish;
use App\Http\Requests\Enrollment\StoreEnrollmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of enrollments.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = Enrollment::with(['student', 'academicLevel', 'parish'])
            ->orderBy('enrollment_date', 'desc');

        // Filtrar por parroquia según el rol del usuario
        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        // Filtros opcionales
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
            // Por defecto, mostrar inscripciones del año lectivo actual
            $query->where('school_year', $this->getCurrentSchoolYear());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $enrollments = $query->paginate(15);

        // Datos para los filtros
        if ($user->role === 'admin') {
            $students = Student::where('is_active', true)
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
            $parishes = Parish::where('is_active', true)
                ->orderBy('name')
                ->get();
        } else {
            $students = Student::where('is_active', true)
                ->where('parish_id', $user->parish_id ?? 0)
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }
        
        $academicLevels = AcademicLevel::where('is_active', true)
            ->orderBy('level_name')
            ->orderBy('level_code')
            ->get();

        if ($request->wantsJson()) {
            return response()->json($enrollments);
        }

        return view('enrollments.index', compact('enrollments', 'students', 'academicLevels', 'parishes'));
    }

    /**
     * Show the form for creating a new enrollment.
     *
     * @param Request $request
     * @return View
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        
        // Obtener estudiantes activos, filtrados por parroquia si no es admin
        if ($user->role === 'admin') {
            $students = Student::where('is_active', true)
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
        } else {
            $students = Student::where('is_active', true)
                ->where('parish_id', $user->parish_id ?? 0)
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
        }
        
        // Niveles académicos activos
        $academicLevels = AcademicLevel::where('is_active', true)
            ->orderBy('level_name')
            ->orderBy('level_code')
            ->get();
        
        // Parroquias (solo admin ve todas, otros solo la suya)
        if ($user->role === 'admin') {
            $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        } else {
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }
        
        return view('enrollments.create', compact('students', 'academicLevels', 'parishes'));
    }

    /**
     * Store a newly created enrollment in storage.
     *
     * @param StoreEnrollmentRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(StoreEnrollmentRequest $request)
    {
        try {
            // Verificar si ya existe una inscripción activa para el mismo estudiante en el mismo nivel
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
                    ], 409); // Conflict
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
                ->with('error', 'Error al registrar la inscripción: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified enrollment.
     *
     * @param Enrollment $enrollment
     * @return View|JsonResponse
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'academicLevel', 'parish']);

        if (request()->wantsJson()) {
            return response()->json($enrollment);
        }

        // Cargar datos adicionales para la vista
        $students = Student::where('is_active', true)->orderBy('last_name')->orderBy('first_name')->get();
        $academicLevels = AcademicLevel::where('is_active', true)->orderBy('level_name')->orderBy('level_code')->get();
        $parishes = Parish::where('is_active', true)->orderBy('name')->get();

        return view('enrollments.show', compact('enrollment', 'students', 'academicLevels', 'parishes'));
    }

    /**
     * Update the specified enrollment in storage.
     *
     * @param StoreEnrollmentRequest $request
     * @param Enrollment $enrollment
     * @return RedirectResponse|JsonResponse
     */
    public function update(StoreEnrollmentRequest $request, Enrollment $enrollment)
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
                ->with('error', 'Error al actualizar la inscripción: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified enrollment from storage.
     *
     * @param Enrollment $enrollment
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(Enrollment $enrollment)
    {
        try {
            // Soft delete: desactivar en lugar de eliminar
            $enrollment->update(['is_active' => false]);

            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Inscripción desactivada exitosamente.',
                ]);
            }

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Inscripción desactivada exitosamente.');

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Error al desactivar la inscripción.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al desactivar la inscripción: ' . $e->getMessage());
        }
    }

    /**
     * Get current active school year.
     *
     * @return string
     */
    public function getCurrentSchoolYear(): string
    {
        $currentYear = date('Y');
        $month = (int)date('n');
        
        // Si estamos entre agosto y diciembre, el año lectivo es currentYear-(currentYear+1)
        // Si estamos entre enero y julio, el año lectivo es (currentYear-1)-currentYear
        if ($month >= 8) {
            return "{$currentYear}-" . ($currentYear + 1);
        } else {
            return ($currentYear - 1) . "-{$currentYear}";
        }
    }
}

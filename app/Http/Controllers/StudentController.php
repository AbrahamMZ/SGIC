<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Parish;
use App\Models\FamilyContact;
use App\Models\Document;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of students.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = Student::with(['parish', 'familyContacts', 'documents'])
            ->orderBy('last_name', 'asc')
            ->orderBy('first_name', 'asc');

        // Filtrar por parroquia según el rol del usuario
        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        // Filtros opcionales
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->parish_id);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->boolean('is_active')) {
            $query->where('is_active', true);
        } elseif ($request->has('is_active')) {
            $query->where('is_active', false);
        }

        $students = $query->paginate(15);

        if ($request->wantsJson()) {
            return response()->json($students);
        }

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     *
     * @param Request $request
     * @return View
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        
        // Si es admin, muestra todas las parroquias activas
        // Si es secretario o catequista, muestra solo su parroquia asignada
        if ($user->role === 'admin') {
            $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        } else {
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }
        
        return view('students.create', compact('parishes'));
    }

    /**
     * Store a newly created student with family contacts and documents in a transaction.
     *
     * @param StoreStudentRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(StoreStudentRequest $request)
    {
        try {
            DB::beginTransaction();

            // Crear estudiante
            $studentData = $request->only([
                'parish_id',
                'first_name',
                'last_name',
                'second_last_name',
                'date_of_birth',
                'gender',
                'address',
                'phone',
                'email',
                'baptism_certificate_number',
                'baptism_date',
                'baptism_parish',
                'first_communion_date',
                'confirmation_date',
                'is_baptized',
                'is_active',
            ]);

            $student = Student::create($studentData);

            // Crear contactos familiares
            if ($request->has('family_contacts')) {
                foreach ($request->family_contacts as $contactData) {
                    $contactData['student_id'] = $student->id;
                    FamilyContact::create($contactData);
                }
            }

            // Crear documentos (si existen)
            if ($request->has('documents')) {
                foreach ($request->documents as $documentData) {
                    $documentData['student_id'] = $student->id;
                    Document::create($documentData);
                }
            }

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Estudiante registrado exitosamente.',
                    'student' => $student->load(['familyContacts', 'documents']),
                ], 201);
            }

            return redirect()
                ->route('students.show', $student)
                ->with('success', 'Estudiante registrado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al registrar el estudiante.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al registrar el estudiante: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified student.
     *
     * @param Student $student
     * @return View|JsonResponse
     */
    public function show(Student $student)
    {
        $student->load(['parish', 'familyContacts', 'documents', 'enrollments']);

        if (request()->wantsJson()) {
            return response()->json($student);
        }

        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     *
     * @param Request $request
     * @param Student $student
     * @return View
     */
    public function edit(Request $request, Student $student): View
    {
        $user = $request->user();
        
        // Si es admin, muestra todas las parroquias activas
        // Si es secretario o catequista, muestra solo su parroquia asignada
        if ($user->role === 'admin') {
            $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        } else {
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }
        
        return view('students.edit', compact('student', 'parishes'));
    }

    /**
     * Update the specified student in storage.
     *
     * @param UpdateStudentRequest $request
     * @param Student $student
     * @return RedirectResponse|JsonResponse
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        try {
            DB::beginTransaction();

            // Actualizar datos del estudiante
            if ($request->hasAny([
                'parish_id', 'first_name', 'last_name', 'second_last_name',
                'date_of_birth', 'gender', 'address', 'phone', 'email',
                'baptism_certificate_number', 'baptism_date', 'baptism_parish',
                'first_communion_date', 'confirmation_date', 'is_baptized', 'is_active'
            ])) {
                $studentData = $request->only([
                    'parish_id',
                    'first_name',
                    'last_name',
                    'second_last_name',
                    'date_of_birth',
                    'gender',
                    'address',
                    'phone',
                    'email',
                    'baptism_certificate_number',
                    'baptism_date',
                    'baptism_parish',
                    'first_communion_date',
                    'confirmation_date',
                    'is_baptized',
                    'is_active',
                ]);

                $student->update($studentData);
            }

            // Actualizar contactos familiares
            if ($request->has('family_contacts')) {
                foreach ($request->family_contacts as $contactData) {
                    if (isset($contactData['id'])) {
                        // Actualizar contacto existente
                        $contact = FamilyContact::findOrFail($contactData['id']);
                        $contact->update($contactData);
                    } else {
                        // Crear nuevo contacto
                        $contactData['student_id'] = $student->id;
                        FamilyContact::create($contactData);
                    }
                }
            }

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Estudiante actualizado exitosamente.',
                    'student' => $student->fresh(['familyContacts', 'documents']),
                ]);
            }

            return redirect()
                ->route('students.show', $student)
                ->with('success', 'Estudiante actualizado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al actualizar el estudiante.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el estudiante: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified student from storage.
     *
     * @param Student $student
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(Student $student)
    {
        try {
            $studentName = $student->full_name;
            
            // Soft delete: desactivar en lugar de eliminar
            $student->update(['is_active' => false]);

            if (request()->wantsJson()) {
                return response()->json([
                    'message' => "Estudiante {$studentName} desactivado exitosamente.",
                ]);
            }

            return redirect()
                ->route('students.index')
                ->with('success', "Estudiante {$studentName} desactivado exitosamente.");

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Error al desactivar el estudiante.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al desactivar el estudiante: ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete a student (only for admins).
     *
     * @param Student $student
     * @return RedirectResponse|JsonResponse
     */
    public function forceDelete(Student $student)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Solo los administradores pueden eliminar permanentemente.');
        }

        try {
            $studentName = $student->full_name;
            $student->delete();

            if (request()->wantsJson()) {
                return response()->json([
                    'message' => "Estudiante {$studentName} eliminado permanentemente.",
                ]);
            }

            return redirect()
                ->route('students.index')
                ->with('success', "Estudiante {$studentName} eliminado permanentemente.");

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Error al eliminar permanentemente el estudiante.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al eliminar permanentemente: ' . $e->getMessage());
        }
    }
}

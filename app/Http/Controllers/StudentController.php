<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Document;
use App\Models\FamilyContact;
use App\Models\Parish;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    /**
     * Display a listing of students.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Student::with(['parish', 'familyContacts', 'documents'])
            ->orderBy('last_name', 'asc')
            ->orderBy('first_name', 'asc');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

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

        if ($request->has('is_active') && $request->input('is_active') !== '' && $request->input('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $students = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($students);
        }

        $parishes = $user->role === 'admin'
            ? Parish::where('is_active', true)->orderBy('name')->get(['id', 'name'])
            : collect();

        return Inertia::render('Students/Index', [
            'students' => $students,
            'parishes' => $parishes,
            'filters' => [
                'search' => $request->input('search', ''),
                'parish_id' => $request->input('parish_id', ''),
                'gender' => $request->input('gender', ''),
                'is_active' => $request->input('is_active', ''),
            ],
        ]);
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('Students/Create', [
            'parishes' => $this->parishesForUser($request),
            'defaultParishId' => $request->user()->role === 'admin'
                ? null
                : $request->user()->parish_id,
        ]);
    }

    /**
     * Store a newly created student with family contacts and documents in a transaction.
     */
    public function store(StoreStudentRequest $request): RedirectResponse|JsonResponse
    {
        try {
            DB::beginTransaction();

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

            if ($request->has('family_contacts')) {
                foreach ($request->family_contacts as $contactData) {
                    $contactData['student_id'] = $student->id;
                    FamilyContact::create($contactData);
                }
            }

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
                ->with('error', 'Error al registrar el estudiante: '.$e->getMessage());
        }
    }

    /**
     * Display the specified student.
     */
    public function show(Request $request, Student $student): Response|JsonResponse
    {
        $student->load(['parish', 'familyContacts', 'documents', 'enrollments.academicLevel']);

        if ($request->wantsJson()) {
            return response()->json($student);
        }

        return Inertia::render('Students/Show', [
            'student' => $student,
        ]);
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Request $request, Student $student): Response
    {
        $student->load(['familyContacts', 'documents']);

        return Inertia::render('Students/Edit', [
            'student' => $student,
            'parishes' => $this->parishesForUser($request),
        ]);
    }

    /**
     * Update the specified student in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse|JsonResponse
    {
        try {
            DB::beginTransaction();

            if ($request->hasAny([
                'parish_id', 'first_name', 'last_name', 'second_last_name',
                'date_of_birth', 'gender', 'address', 'phone', 'email',
                'baptism_certificate_number', 'baptism_date', 'baptism_parish',
                'first_communion_date', 'confirmation_date', 'is_baptized', 'is_active',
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

            if ($request->has('family_contacts')) {
                foreach ($request->family_contacts as $contactData) {
                    if (isset($contactData['id'])) {
                        $contact = FamilyContact::findOrFail($contactData['id']);
                        $contact->update($contactData);
                    } else {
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
                ->with('error', 'Error al actualizar el estudiante: '.$e->getMessage());
        }
    }

    /**
     * Deactivate the specified student.
     */
    public function destroy(Request $request, Student $student): RedirectResponse|JsonResponse
    {
        try {
            $studentName = $student->full_name;

            $student->update(['is_active' => false]);

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => "Estudiante {$studentName} desactivado exitosamente.",
                ]);
            }

            return redirect()
                ->route('students.index')
                ->with('success', "Estudiante {$studentName} desactivado exitosamente.");
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al desactivar el estudiante.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al desactivar el estudiante: '.$e->getMessage());
        }
    }

    /**
     * Permanently delete a student (only for admins).
     */
    public function forceDelete(Request $request, Student $student): RedirectResponse|JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Solo los administradores pueden eliminar permanentemente.');
        }

        try {
            $studentName = $student->full_name;
            $student->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => "Estudiante {$studentName} eliminado permanentemente.",
                ]);
            }

            return redirect()
                ->route('students.index')
                ->with('success', "Estudiante {$studentName} eliminado permanentemente.");
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al eliminar permanentemente el estudiante.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al eliminar permanentemente: '.$e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Support\Collection<int, Parish>
     */
    private function parishesForUser(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return Parish::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']);
        }

        return $user->parish_id
            ? Parish::where('id', $user->parish_id)->where('is_active', true)->get(['id', 'name', 'code'])
            : collect();
    }
}

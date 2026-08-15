<?php

namespace App\Actions;

use App\Models\Enrollment;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\User;
use App\Support\CurrentSchoolYear;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnrollStudentAction
{
    /**
     * Create an enrollment for the parish current school year. Never activates without payment.
     *
     * @param  array{
     *     student_id: int,
     *     academic_level_id: int,
     *     parish_id?: int|null,
     *     enrollment_date?: string|null,
     *     observation?: string|null,
     *     school_year_id?: int|null,
     * }  $data
     */
    public function handle(User $actor, array $data): Enrollment
    {
        if (! $actor->hasPermission('enrollments.create')) {
            throw new HttpException(403, 'No autorizado para crear inscripciones.');
        }

        return DB::transaction(function () use ($actor, $data): Enrollment {
            $student = Student::query()->lockForUpdate()->findOrFail($data['student_id']);
            $parishId = (int) ($data['parish_id'] ?? $student->parish_id);

            if ($actor->role !== 'admin' && $actor->parish_id && $actor->parish_id !== $parishId) {
                throw new HttpException(403, 'No autorizado para inscribir en esta parroquia.');
            }

            $schoolYear = $this->resolveCurrentSchoolYear($parishId, $data['school_year_id'] ?? null);

            $activeExists = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('status', Enrollment::STATUS_ACTIVE)
                ->where('is_active', true)
                ->lockForUpdate()
                ->exists();

            if ($activeExists) {
                throw ValidationException::withMessages([
                    'student_id' => 'El estudiante ya tiene una inscripción activa.',
                ]);
            }

            $duplicate = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('academic_level_id', $data['academic_level_id'])
                ->where('school_year_id', $schoolYear->id)
                ->where('is_active', true)
                ->whereNotIn('status', [Enrollment::STATUS_CANCELLED, Enrollment::STATUS_REJECTED])
                ->lockForUpdate()
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'academic_level_id' => 'El estudiante ya está inscrito en este nivel para el año lectivo actual.',
                ]);
            }

            $windowOpen = $schoolYear->is_enrollment_open;
            $status = Enrollment::STATUS_PENDING_PAYMENT;

            if (! $windowOpen) {
                if (! $actor->hasPermission('enrollments.late_authorize')) {
                    throw new HttpException(403, 'La ventana de inscripción está cerrada.');
                }

                $status = Enrollment::STATUS_LATE_PENDING;
            }

            return Enrollment::query()->create([
                'student_id' => $student->id,
                'academic_level_id' => $data['academic_level_id'],
                'parish_id' => $parishId,
                'school_year_id' => $schoolYear->id,
                'enrollment_date' => $data['enrollment_date'] ?? now()->toDateString(),
                'school_year' => $schoolYear->name,
                'status' => $status,
                'observation' => $data['observation'] ?? null,
                'is_active' => true,
            ]);
        });
    }

    private function resolveCurrentSchoolYear(int $parishId, mixed $requestedId): SchoolYear
    {
        $current = CurrentSchoolYear::recordForParish($parishId);

        if (! $current) {
            throw ValidationException::withMessages([
                'school_year_id' => 'No hay un año lectivo actual para esta parroquia.',
            ]);
        }

        if ($requestedId && (int) $requestedId !== $current->id) {
            throw ValidationException::withMessages([
                'school_year_id' => 'Las inscripciones solo se pueden crear en el año lectivo actual.',
            ]);
        }

        return SchoolYear::query()->lockForUpdate()->findOrFail($current->id);
    }
}

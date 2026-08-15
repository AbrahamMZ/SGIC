<?php

namespace App\Actions;

use App\Models\Enrollment;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AssignStudentToGroupAction
{
    /**
     * Assign an active enrollment to a group, enforcing capacity and one-group-per-enrollment.
     */
    public function handle(User $actor, Group $group, Enrollment $enrollment): Enrollment
    {
        if (! $actor->hasPermission('groups.assign')) {
            throw new HttpException(403, 'No autorizado para asignar estudiantes a grupos.');
        }

        if ($actor->role !== 'admin' && $actor->parish_id !== $group->parish_id) {
            throw new HttpException(403, 'No autorizado para esta parroquia.');
        }

        return DB::transaction(function () use ($group, $enrollment): Enrollment {
            $lockedGroup = Group::query()->lockForUpdate()->findOrFail($group->id);
            $lockedEnrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if ($lockedEnrollment->status !== Enrollment::STATUS_ACTIVE || ! $lockedEnrollment->is_active) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'Solo se pueden asignar inscripciones activas.',
                ]);
            }

            if ((int) $lockedEnrollment->parish_id !== (int) $lockedGroup->parish_id
                || (int) $lockedEnrollment->academic_level_id !== (int) $lockedGroup->academic_level_id
                || (int) $lockedEnrollment->school_year_id !== (int) $lockedGroup->school_year_id) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'La inscripción no corresponde al nivel, año o parroquia del grupo.',
                ]);
            }

            if ($lockedEnrollment->group_id && (int) $lockedEnrollment->group_id !== (int) $lockedGroup->id) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'El estudiante ya pertenece a otro grupo.',
                ]);
            }

            $assigned = Enrollment::query()
                ->where('group_id', $lockedGroup->id)
                ->where('is_active', true)
                ->lockForUpdate()
                ->count();

            if ((int) $lockedEnrollment->group_id !== (int) $lockedGroup->id && $assigned >= $lockedGroup->max_capacity) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'El grupo ya alcanzó su cupo máximo.',
                ]);
            }

            $lockedEnrollment->update(['group_id' => $lockedGroup->id]);

            return $lockedEnrollment->fresh() ?? $lockedEnrollment;
        });
    }
}

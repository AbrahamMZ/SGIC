<?php

namespace App\Actions;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthorizeLateEnrollmentAction
{
    /**
     * Authorize a late enrollment so it can proceed to payment.
     */
    public function handle(User $actor, Enrollment $enrollment): Enrollment
    {
        if (! $actor->hasPermission('enrollments.late_authorize')) {
            throw new HttpException(403, 'No autorizado para autorizar inscripciones extemporáneas.');
        }

        if ($actor->role !== 'admin' && $actor->parish_id !== $enrollment->parish_id) {
            throw new HttpException(403, 'No autorizado para esta parroquia.');
        }

        return DB::transaction(function () use ($actor, $enrollment): Enrollment {
            $locked = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if ($locked->status !== Enrollment::STATUS_LATE_PENDING) {
                throw ValidationException::withMessages([
                    'enrollment' => 'Solo se pueden autorizar inscripciones en espera extemporánea.',
                ]);
            }

            $locked->update([
                'status' => Enrollment::STATUS_PENDING_PAYMENT,
                'late_authorized_by' => $actor->id,
                'late_authorized_at' => now(),
            ]);

            return $locked->fresh() ?? $locked;
        });
    }
}

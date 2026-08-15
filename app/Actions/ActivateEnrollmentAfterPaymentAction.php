<?php

namespace App\Actions;

use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivateEnrollmentAfterPaymentAction
{
    /**
     * Activate an enrollment after a paid inscription transaction.
     */
    public function handle(Enrollment $enrollment, Transaction $transaction): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $transaction): Enrollment {
            $lockedEnrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);
            $lockedTransaction = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            $this->assertPaidInscription($lockedEnrollment, $lockedTransaction);

            $otherActive = Enrollment::query()
                ->where('student_id', $lockedEnrollment->student_id)
                ->where('id', '!=', $lockedEnrollment->id)
                ->where('status', Enrollment::STATUS_ACTIVE)
                ->where('is_active', true)
                ->lockForUpdate()
                ->exists();

            if ($otherActive) {
                throw ValidationException::withMessages([
                    'student_id' => 'El estudiante ya tiene una inscripción activa.',
                ]);
            }

            $lockedEnrollment->update([
                'status' => Enrollment::STATUS_ACTIVE,
                'payment_transaction_id' => $lockedTransaction->id,
            ]);

            if ($lockedTransaction->enrollment_id !== $lockedEnrollment->id) {
                $lockedTransaction->update(['enrollment_id' => $lockedEnrollment->id]);
            }

            return $lockedEnrollment->fresh() ?? $lockedEnrollment;
        });
    }

    private function assertPaidInscription(Enrollment $enrollment, Transaction $transaction): void
    {
        if ($transaction->status !== 'paid' || ! $transaction->is_active) {
            throw ValidationException::withMessages([
                'transaction' => 'La transacción de inscripción no está pagada.',
            ]);
        }

        if ((int) $transaction->student_id !== (int) $enrollment->student_id) {
            throw ValidationException::withMessages([
                'transaction' => 'La transacción no corresponde al estudiante de la inscripción.',
            ]);
        }

        if ((int) $transaction->parish_id !== (int) $enrollment->parish_id) {
            throw ValidationException::withMessages([
                'transaction' => 'La transacción no corresponde a la parroquia de la inscripción.',
            ]);
        }

        $concept = $transaction->relationLoaded('concept')
            ? $transaction->concept
            : FinancialConcept::query()->find($transaction->concept_id);

        if (! $concept || ! $this->isInscriptionConcept($concept, $enrollment->parish_id)) {
            throw ValidationException::withMessages([
                'transaction' => 'La transacción no corresponde al concepto de inscripción.',
            ]);
        }
    }

    public function isInscriptionConcept(FinancialConcept $concept, int $parishId): bool
    {
        if ($concept->code === 'INS001' && ($concept->parish_id === null || (int) $concept->parish_id === $parishId)) {
            return true;
        }

        return $concept->category === 'inscription'
            && ($concept->parish_id === null || (int) $concept->parish_id === $parishId);
    }
}

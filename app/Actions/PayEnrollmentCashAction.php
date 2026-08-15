<?php

namespace App\Actions;

use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PayEnrollmentCashAction
{
    public function __construct(private ActivateEnrollmentAfterPaymentAction $activateEnrollment) {}

    /**
     * Record a cash inscription payment and activate the enrollment.
     *
     * @param  array{amount?: float|int|string|null, payment_method?: string|null}  $data
     */
    public function handle(User $actor, Enrollment $enrollment, array $data = []): Enrollment
    {
        if (! $actor->hasPermission('payments.record')) {
            throw new HttpException(403, 'No autorizado para registrar pagos de inscripción.');
        }

        if ($actor->role !== 'admin' && $actor->parish_id !== $enrollment->parish_id) {
            throw new HttpException(403, 'No autorizado para esta parroquia.');
        }

        return DB::transaction(function () use ($actor, $enrollment, $data): Enrollment {
            $locked = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if (! in_array($locked->status, [Enrollment::STATUS_PENDING_PAYMENT, Enrollment::STATUS_LATE_PENDING], true)) {
                throw ValidationException::withMessages([
                    'enrollment' => 'La inscripción no está pendiente de pago.',
                ]);
            }

            if ($locked->status === Enrollment::STATUS_LATE_PENDING) {
                throw ValidationException::withMessages([
                    'enrollment' => 'La inscripción extemporánea debe autorizarse antes de cobrar.',
                ]);
            }

            $concept = $this->resolveInscriptionConcept($locked->parish_id);
            $amount = isset($data['amount']) ? (float) $data['amount'] : (float) ($concept->default_amount ?? config('finance.inscription_amount'));

            $transaction = Transaction::query()->create([
                'parish_id' => $locked->parish_id,
                'concept_id' => $concept->id,
                'student_id' => $locked->student_id,
                'enrollment_id' => $locked->id,
                'amount' => $amount,
                'type' => 'income',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'description' => 'Pago de inscripción '.$locked->school_year,
                'receipt_number' => Transaction::nextReceiptNumber($locked->parish_id, 'INC'),
                'recorded_by' => $actor->id,
                'recorded_at' => Carbon::now(),
                'transaction_date' => Carbon::now()->toDateString(),
                'paid_date' => Carbon::now()->toDateString(),
                'status' => 'paid',
                'balance_remaining' => 0,
                'is_active' => true,
            ]);

            return $this->activateEnrollment->handle($locked, $transaction);
        });
    }

    private function resolveInscriptionConcept(int $parishId): FinancialConcept
    {
        $concept = FinancialConcept::query()
            ->active()
            ->where(function ($query) use ($parishId): void {
                $query->where(function ($inner) use ($parishId): void {
                    $inner->where('code', 'INS001')
                        ->where(function ($parish) use ($parishId): void {
                            $parish->whereNull('parish_id')->orWhere('parish_id', $parishId);
                        });
                })->orWhere(function ($inner) use ($parishId): void {
                    $inner->where('category', 'inscription')
                        ->where('parish_id', $parishId);
                });
            })
            ->orderByRaw('case when parish_id is null then 1 else 0 end')
            ->first();

        if (! $concept) {
            throw ValidationException::withMessages([
                'concept_id' => 'No hay un concepto de inscripción configurado.',
            ]);
        }

        return $concept;
    }
}

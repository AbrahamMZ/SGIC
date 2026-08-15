<?php

namespace App\Services\Payments;

use App\Actions\ActivateEnrollmentAfterPaymentAction;
use App\Contracts\EnrollmentPaymentGateway;
use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\OnlinePaymentIntent;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FakeEnrollmentPaymentGateway implements EnrollmentPaymentGateway
{
    public function __construct(private ActivateEnrollmentAfterPaymentAction $activateEnrollment) {}

    public function createIntent(Enrollment $enrollment, User $actor): OnlinePaymentIntent
    {
        if (! in_array($enrollment->status, [Enrollment::STATUS_PENDING_PAYMENT, Enrollment::STATUS_LATE_PENDING], true)) {
            throw ValidationException::withMessages([
                'enrollment' => 'La inscripción no está pendiente de pago.',
            ]);
        }

        if ($enrollment->status === Enrollment::STATUS_LATE_PENDING) {
            throw ValidationException::withMessages([
                'enrollment' => 'La inscripción extemporánea debe autorizarse antes de pagar.',
            ]);
        }

        $concept = $this->inscriptionConcept($enrollment->parish_id);
        $amount = (float) ($concept->default_amount ?? config('finance.inscription_amount'));
        $externalId = (string) Str::uuid();

        $intent = OnlinePaymentIntent::query()->create([
            'enrollment_id' => $enrollment->id,
            'parish_id' => $enrollment->parish_id,
            'provider' => 'fake',
            'external_id' => $externalId,
            'status' => OnlinePaymentIntent::STATUS_PENDING,
            'amount' => $amount,
            'request_payload' => [
                'actor_id' => $actor->id,
                'concept_id' => $concept->id,
            ],
        ]);

        $intent->update([
            'checkout_url' => route('payments.fake.show', $intent),
        ]);

        return $intent->fresh() ?? $intent;
    }

    public function verifySignature(string $payload, ?string $signature): bool
    {
        $secret = (string) config('payments.fake_secret');

        if ($secret === '' || $signature === null || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function settlePaidIntent(OnlinePaymentIntent $intent, array $payload): OnlinePaymentIntent
    {
        return DB::transaction(function () use ($intent, $payload): OnlinePaymentIntent {
            $locked = OnlinePaymentIntent::query()->lockForUpdate()->findOrFail($intent->id);

            if ($locked->status === OnlinePaymentIntent::STATUS_PAID && $locked->transaction_id) {
                $locked->update(['webhook_payload' => $payload]);

                return $locked->fresh() ?? $locked;
            }

            $enrollment = Enrollment::query()->lockForUpdate()->findOrFail($locked->enrollment_id);
            $conceptId = $locked->request_payload['concept_id'] ?? $this->inscriptionConcept($enrollment->parish_id)->id;
            $recorderId = $locked->request_payload['actor_id'] ?? $enrollment->late_authorized_by;

            if (! $recorderId) {
                $recorderId = User::query()->where('role', 'admin')->value('id')
                    ?? User::query()->where('parish_id', $enrollment->parish_id)->value('id');
            }

            $transaction = Transaction::query()->create([
                'parish_id' => $enrollment->parish_id,
                'concept_id' => $conceptId,
                'student_id' => $enrollment->student_id,
                'enrollment_id' => $enrollment->id,
                'amount' => $locked->amount,
                'type' => 'income',
                'payment_method' => 'transfer',
                'payment_reference' => $locked->external_id,
                'description' => 'Pago en línea de inscripción '.$enrollment->school_year,
                'receipt_number' => Transaction::nextReceiptNumber($enrollment->parish_id, 'INC'),
                'recorded_by' => $recorderId,
                'recorded_at' => Carbon::now(),
                'transaction_date' => Carbon::now()->toDateString(),
                'paid_date' => Carbon::now()->toDateString(),
                'status' => 'paid',
                'balance_remaining' => 0,
                'is_active' => true,
            ]);

            $this->activateEnrollment->handle($enrollment, $transaction);

            $locked->update([
                'status' => OnlinePaymentIntent::STATUS_PAID,
                'transaction_id' => $transaction->id,
                'webhook_payload' => $payload,
            ]);

            return $locked->fresh() ?? $locked;
        });
    }

    private function inscriptionConcept(int $parishId): FinancialConcept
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
                    $inner->where('category', 'inscription')->where('parish_id', $parishId);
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

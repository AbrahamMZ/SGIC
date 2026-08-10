<?php

namespace Database\Factories;

use App\Models\FinancialConcept;
use App\Models\Parish;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'concept_id' => FinancialConcept::factory(),
            'student_id' => null,
            'enrollment_id' => null,
            'amount' => fake()->randomFloat(2, 10, 200),
            'type' => 'income',
            'payment_method' => 'cash',
            'payment_reference' => null,
            'description' => fake()->optional()->sentence(),
            'receipt_number' => null,
            'recorded_by' => User::factory(),
            'recorded_at' => now(),
            'transaction_date' => now()->toDateString(),
            'status' => 'paid',
            'balance_remaining' => 0,
            'notes' => null,
            'is_active' => true,
        ];
    }
}

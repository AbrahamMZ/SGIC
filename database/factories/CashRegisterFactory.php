<?php

namespace Database\Factories;

use App\Models\CashRegister;
use App\Models\Parish;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CashRegister>
 */
class CashRegisterFactory extends Factory
{
    protected $model = CashRegister::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'user_id' => User::factory()->tesorera(),
            'register_date' => now()->toDateString(),
            'opening_balance' => 100.00,
            'closing_balance' => 0,
            'total_income' => 0,
            'total_expense' => 0,
            'expected_balance' => 100.00,
            'actual_balance' => null,
            'balance_difference' => null,
            'variance_reason' => null,
            'transaction_count' => 0,
            'is_verified' => false,
            'is_closed' => false,
            'notes' => null,
            'is_active' => true,
        ];
    }
}

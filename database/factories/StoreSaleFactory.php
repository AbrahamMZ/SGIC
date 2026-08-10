<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\StoreSale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoreSale>
 */
class StoreSaleFactory extends Factory
{
    protected $model = StoreSale::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = fake()->randomFloat(2, 10, 100);

        return [
            'parish_id' => Parish::factory(),
            'transaction_id' => null,
            'student_id' => null,
            'sale_date' => now()->toDateString(),
            'sale_time' => now()->format('H:i:s'),
            'subtotal' => $total,
            'tax_amount' => 0,
            'total_amount' => $total,
            'payment_method' => 'cash',
            'payment_received' => $total,
            'change_returned' => 0,
            'cashier_id' => User::factory()->tesorera(),
            'notes' => null,
            'is_refunded' => false,
            'is_active' => true,
        ];
    }
}

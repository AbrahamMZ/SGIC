<?php

namespace Database\Factories;

use App\Models\FinancialConcept;
use App\Models\Parish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialConcept>
 */
class FinancialConceptFactory extends Factory
{
    protected $model = FinancialConcept::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'name' => fake()->words(3, true),
            'code' => strtoupper(fake()->unique()->bothify('???###')),
            'type' => 'income',
            'category' => 'other',
            'default_amount' => fake()->randomFloat(2, 10, 200),
            'requires_student' => false,
            'requires_receipt' => true,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function inscription(): static
    {
        return $this->state(fn () => [
            'name' => 'Inscripción anual',
            'code' => 'INS001',
            'type' => 'income',
            'category' => 'inscription',
            'default_amount' => 150.00,
            'requires_student' => true,
        ]);
    }

    public function maintenance(): static
    {
        return $this->state(fn () => [
            'name' => 'Mantenimiento mensual',
            'code' => 'MNT001',
            'type' => 'income',
            'category' => 'maintenance',
            'default_amount' => 10.00,
            'requires_student' => true,
        ]);
    }
}

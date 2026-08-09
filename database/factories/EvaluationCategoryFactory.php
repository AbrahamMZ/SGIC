<?php

namespace Database\Factories;

use App\Models\EvaluationCategory;
use App\Models\Parish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationCategory>
 */
class EvaluationCategoryFactory extends Factory
{
    protected $model = EvaluationCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'name' => fake()->unique()->words(2, true),
            'weight' => 25,
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function global(): static
    {
        return $this->state(fn () => [
            'parish_id' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\AcademicLevel;
use App\Models\Parish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicLevel>
 */
class AcademicLevelFactory extends Factory
{
    protected $model = AcademicLevel::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = (string) fake()->unique()->numberBetween(0, 9);

        return [
            'parish_id' => Parish::factory(),
            'level_name' => 'Nivel '.$code,
            'level_code' => $code,
            'description' => fake()->optional()->sentence(),
            'duration_years' => 1,
            'min_age' => 6,
            'max_age' => 14,
            'is_active' => true,
        ];
    }
}

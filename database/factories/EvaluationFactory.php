<?php

namespace Database\Factories;

use App\Models\AcademicLevel;
use App\Models\Evaluation;
use App\Models\Parish;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evaluation>
 */
class EvaluationFactory extends Factory
{
    protected $model = Evaluation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'student_id' => Student::factory(),
            'academic_level_id' => AcademicLevel::factory(),
            'school_year' => '2025-2026',
            'period' => fake()->randomElement(Evaluation::PERIODS),
            'status' => 'draft',
            'notes' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => 'closed',
        ]);
    }
}

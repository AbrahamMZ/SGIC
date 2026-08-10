<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\Sacrament;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sacrament>
 */
class SacramentFactory extends Factory
{
    protected $model = Sacrament::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'parish_id' => Parish::factory(),
            'sacrament_type' => 'bautismo',
            'sacrament_date' => now()->subYears(10)->toDateString(),
            'church_name' => fake()->company(),
            'minister_name' => fake()->name(),
            'minister_title' => 'Padre',
            'certificate_number' => null,
            'godfather_name' => fake()->optional()->name(),
            'godmother_name' => fake()->optional()->name(),
            'notes' => null,
            'is_verified' => true,
            'verified_at' => now(),
            'is_active' => true,
        ];
    }

    public function bautismo(): static
    {
        return $this->state(fn () => ['sacrament_type' => 'bautismo']);
    }

    public function primeraComunion(): static
    {
        return $this->state(fn () => ['sacrament_type' => 'primera_comunion']);
    }

    public function confirmacion(): static
    {
        return $this->state(fn () => ['sacrament_type' => 'confirmacion']);
    }
}

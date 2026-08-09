<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\SacramentEligibility;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SacramentEligibility>
 */
class SacramentEligibilityFactory extends Factory
{
    protected $model = SacramentEligibility::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pct = fake()->randomFloat(2, 0, 100);

        return [
            'student_id' => Student::factory(),
            'parish_id' => fn (array $attributes) => Student::query()->find($attributes['student_id'])?->parish_id
                ?? Parish::factory(),
            'sacrament_type' => fake()->randomElement(SacramentEligibility::SACRAMENT_TYPES),
            'attendance_pct' => 100,
            'evaluation_pct' => $pct,
            'overall_pct' => $pct,
            'threshold_status' => match (true) {
                $pct < 50 => 'no_aprobado',
                $pct < 70 => 'recuperacion',
                $pct < 90 => 'revision_especial',
                default => 'aprobado_automatico',
            },
            'computed_at' => now(),
            'reviewed_by' => null,
            'review_notes' => null,
            'is_active' => true,
        ];
    }
}

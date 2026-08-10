<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\RecoveryProcess;
use App\Models\SacramentEligibility;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecoveryProcess>
 */
class RecoveryProcessFactory extends Factory
{
    protected $model = RecoveryProcess::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sacrament_eligibility_id' => SacramentEligibility::factory(),
            'student_id' => Student::factory(),
            'parish_id' => Parish::factory(),
            'recovery_type' => fake()->randomElement(RecoveryProcess::TYPES),
            'recovery_description' => fake()->optional()->sentence(),
            'scheduled_date' => fake()->optional()->date(),
            'assigned_to' => null,
            'recovery_score' => null,
            'status' => 'pending',
            'evaluated_by' => null,
            'evaluation_comments' => null,
            'evaluated_at' => null,
            'final_compliance_percentage' => null,
            'final_sacrament_eligible' => null,
            'is_active' => true,
        ];
    }
}

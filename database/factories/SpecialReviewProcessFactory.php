<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\SacramentEligibility;
use App\Models\SpecialReviewProcess;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpecialReviewProcess>
 */
class SpecialReviewProcessFactory extends Factory
{
    protected $model = SpecialReviewProcess::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sacrament_eligibility_id' => SacramentEligibility::factory(),
            'student_id' => Student::factory(),
            'parish_id' => Parish::factory(),
            'reviewing_priest' => null,
            'doctrinal_knowledge_score' => null,
            'spiritual_maturity_score' => null,
            'community_participation_score' => null,
            'family_involvement_score' => null,
            'review_recommendation' => null,
            'review_comments' => fake()->optional()->sentence(),
            'review_date' => now()->toDateString(),
            'status' => 'pending',
            'final_decision' => null,
            'final_decision_by' => null,
            'final_decision_at' => null,
            'final_sacrament_eligible' => null,
            'is_active' => true,
        ];
    }
}

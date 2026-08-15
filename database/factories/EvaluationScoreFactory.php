<?php

namespace Database\Factories;

use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\EvaluationScore;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationScore>
 */
class EvaluationScoreFactory extends Factory
{
    protected $model = EvaluationScore::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evaluation_id' => Evaluation::factory(),
            'evaluation_category_id' => EvaluationCategory::factory(),
            'score' => fake()->randomFloat(2, 0, 100),
            'qualitative_label' => null,
            'observation' => fake()->optional()->sentence(),
        ];
    }
}

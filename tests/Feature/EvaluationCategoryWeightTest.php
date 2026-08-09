<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\EvaluationCategory;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationCategoryWeightTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_evaluation_rejects_when_category_weights_do_not_sum_to_100(): void
    {
        $parish = Parish::factory()->create();
        $user = User::factory()->secretario()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);

        $catA = EvaluationCategory::factory()->create([
            'parish_id' => $parish->id,
            'name' => 'Examen',
            'weight' => 40,
        ]);
        $catB = EvaluationCategory::factory()->create([
            'parish_id' => $parish->id,
            'name' => 'Tareas',
            'weight' => 20,
        ]);

        $response = $this->actingAs($user)->post(route('evaluations.store'), [
            'parish_id' => $parish->id,
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'school_year' => '2025-2026',
            'period' => 'parcial_1',
            'status' => 'draft',
            'scores' => [
                ['evaluation_category_id' => $catA->id, 'score' => 80],
                ['evaluation_category_id' => $catB->id, 'score' => 70],
            ],
        ]);

        $response->assertSessionHasErrors('scores');
        $this->assertDatabaseCount('evaluations', 0);
    }

    public function test_store_evaluation_accepts_when_category_weights_sum_to_100(): void
    {
        $parish = Parish::factory()->create();
        $user = User::factory()->secretario()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);

        $categories = [
            EvaluationCategory::factory()->create(['parish_id' => $parish->id, 'name' => 'Asistencia', 'weight' => 20]),
            EvaluationCategory::factory()->create(['parish_id' => $parish->id, 'name' => 'Tareas', 'weight' => 20]),
            EvaluationCategory::factory()->create(['parish_id' => $parish->id, 'name' => 'Examen', 'weight' => 40]),
            EvaluationCategory::factory()->create(['parish_id' => $parish->id, 'name' => 'Actitud', 'weight' => 20]),
        ];

        $response = $this->actingAs($user)->post(route('evaluations.store'), [
            'parish_id' => $parish->id,
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'school_year' => '2025-2026',
            'period' => 'final',
            'status' => 'closed',
            'scores' => collect($categories)->map(fn ($c) => [
                'evaluation_category_id' => $c->id,
                'score' => 90,
            ])->all(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('evaluations', 1);
        $this->assertDatabaseCount('evaluation_scores', 4);
    }
}

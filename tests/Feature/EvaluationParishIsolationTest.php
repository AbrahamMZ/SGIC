<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\Evaluation;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class EvaluationParishIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_evaluations_index_is_isolated_by_parish_for_non_admin(): void
    {
        $parishA = Parish::factory()->create();
        $parishB = Parish::factory()->create();

        $userA = User::factory()->secretario()->create(['parish_id' => $parishA->id]);

        $studentA = Student::factory()->create(['parish_id' => $parishA->id]);
        $studentB = Student::factory()->create(['parish_id' => $parishB->id]);
        $levelA = AcademicLevel::factory()->create(['parish_id' => $parishA->id]);
        $levelB = AcademicLevel::factory()->create(['parish_id' => $parishB->id]);

        $evaluationA = Evaluation::query()->create([
            'parish_id' => $parishA->id,
            'student_id' => $studentA->id,
            'academic_level_id' => $levelA->id,
            'school_year' => '2025-2026',
            'period' => 'parcial_1',
            'status' => 'draft',
            'is_active' => true,
        ]);

        Evaluation::query()->create([
            'parish_id' => $parishB->id,
            'student_id' => $studentB->id,
            'academic_level_id' => $levelB->id,
            'school_year' => '2025-2026',
            'period' => 'parcial_1',
            'status' => 'draft',
            'is_active' => true,
        ]);

        $this->actingAs($userA)
            ->get(route('evaluations.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Evaluations/Index')
                ->has('evaluations.data', 1)
                ->where('evaluations.data.0.id', $evaluationA->id)
            );
    }
}

<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\EvaluationScore;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use App\Services\ComputeEligibility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EligibilityComputationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: Student, 1: AcademicLevel, 2: list<EvaluationCategory>}
     */
    private function seedScoredEvaluation(float $uniformScore): array
    {
        $parish = Parish::factory()->create();
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);

        $weights = [
            ['name' => 'Asistencia', 'weight' => 20],
            ['name' => 'Tareas', 'weight' => 20],
            ['name' => 'Examen', 'weight' => 40],
            ['name' => 'Actitud', 'weight' => 20],
        ];

        $categories = [];
        foreach ($weights as $row) {
            $categories[] = EvaluationCategory::factory()->create([
                'parish_id' => $parish->id,
                'name' => $row['name'],
                'weight' => $row['weight'],
            ]);
        }

        $evaluation = Evaluation::query()->create([
            'parish_id' => $parish->id,
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'school_year' => '2025-2026',
            'period' => 'final',
            'status' => 'closed',
            'is_active' => true,
        ]);

        foreach ($categories as $category) {
            EvaluationScore::query()->create([
                'evaluation_id' => $evaluation->id,
                'evaluation_category_id' => $category->id,
                'score' => $uniformScore,
            ]);
        }

        return [$student, $level, $categories];
    }

    public function test_thresholds_cover_all_four_bands(): void
    {
        $service = app(ComputeEligibility::class);

        $this->assertSame('no_aprobado', $service->resolveThresholdStatus(49.99));
        $this->assertSame('recuperacion', $service->resolveThresholdStatus(50));
        $this->assertSame('recuperacion', $service->resolveThresholdStatus(69.99));
        $this->assertSame('revision_especial', $service->resolveThresholdStatus(70));
        $this->assertSame('revision_especial', $service->resolveThresholdStatus(89.99));
        $this->assertSame('aprobado_automatico', $service->resolveThresholdStatus(90));
        $this->assertSame('aprobado_automatico', $service->resolveThresholdStatus(100));
    }

    public function test_recompute_persists_correct_threshold_for_known_scores(): void
    {
        [$student, $level] = $this->seedScoredEvaluation(45);
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $student->id,
            'sacrament_type' => 'primera_comunion',
            'academic_level_id' => $level->id,
            'school_year' => '2025-2026',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $student->id,
            'sacrament_type' => 'primera_comunion',
            'evaluation_pct' => 45.00,
            'overall_pct' => 45.00,
            'threshold_status' => 'no_aprobado',
        ]);

        [$studentB, $levelB] = $this->seedScoredEvaluation(65);
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentB->id,
            'sacrament_type' => 'primera_comunion',
            'academic_level_id' => $levelB->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentB->id,
            'threshold_status' => 'recuperacion',
        ]);

        [$studentC, $levelC] = $this->seedScoredEvaluation(80);
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentC->id,
            'sacrament_type' => 'confirmacion',
            'academic_level_id' => $levelC->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentC->id,
            'threshold_status' => 'revision_especial',
        ]);

        [$studentD, $levelD] = $this->seedScoredEvaluation(95);
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentD->id,
            'sacrament_type' => 'confirmacion',
            'academic_level_id' => $levelD->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentD->id,
            'threshold_status' => 'aprobado_automatico',
        ]);
    }
}

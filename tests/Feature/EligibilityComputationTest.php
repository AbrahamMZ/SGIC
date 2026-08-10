<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\EvaluationScore;
use App\Models\LiturgicalCalendar;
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
     * @return array{0: Student, 1: AcademicLevel, 2: Parish, 3: string}
     */
    private function seedScoredEvaluation(float $uniformScore, string $schoolYear = '2025-2026'): array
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
            'school_year' => $schoolYear,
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

        return [$student, $level, $parish, $schoolYear];
    }

    private function seedPerfectAttendance(Student $student, Parish $parish, string $schoolYear): void
    {
        $recorder = User::factory()->catequista()->create(['parish_id' => $parish->id]);

        foreach (array_keys(ComputeEligibility::ATTENDANCE_CATEGORY_WEIGHTS) as $type) {
            $event = LiturgicalCalendar::factory()->create([
                'parish_id' => $parish->id,
                'event_type' => $type,
                'event_date' => '2025-10-15',
                'is_active' => true,
            ]);

            Attendance::factory()->create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'parish_id' => $parish->id,
                'attendance_status' => 'present',
                'recorded_by' => $recorder->id,
                'is_active' => true,
            ]);
        }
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

    public function test_overall_uses_fifty_fifty_mix_of_attendance_and_evaluation(): void
    {
        [$student, $level, $parish, $schoolYear] = $this->seedScoredEvaluation(80);
        $this->seedPerfectAttendance($student, $parish, $schoolYear);

        $service = app(ComputeEligibility::class);
        $eligibility = $service->handle($student, 'primera_comunion', [
            'academic_level_id' => $level->id,
            'school_year' => $schoolYear,
        ]);

        $this->assertEquals(100.0, (float) $eligibility->attendance_pct);
        $this->assertEquals(80.0, (float) $eligibility->evaluation_pct);
        $this->assertEquals(90.0, (float) $eligibility->overall_pct);
        $this->assertSame('aprobado_automatico', $eligibility->threshold_status);
        $this->assertFalse(defined(ComputeEligibility::class.'::ATTENDANCE_PLACEHOLDER'));
    }

    public function test_recompute_persists_correct_threshold_for_known_scores(): void
    {
        $user = User::factory()->admin()->create();

        [$studentA, $levelA, $parishA, $yearA] = $this->seedScoredEvaluation(0);
        $this->seedPerfectAttendance($studentA, $parishA, $yearA);
        // overall = 0.5*100 + 0.5*0 = 50 → recuperacion
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentA->id,
            'sacrament_type' => 'primera_comunion',
            'academic_level_id' => $levelA->id,
            'school_year' => $yearA,
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentA->id,
            'evaluation_pct' => 0.00,
            'attendance_pct' => 100.00,
            'overall_pct' => 50.00,
            'threshold_status' => 'recuperacion',
        ]);

        [$studentB, $levelB, $parishB, $yearB] = $this->seedScoredEvaluation(40);
        $this->seedPerfectAttendance($studentB, $parishB, $yearB);
        // overall = 0.5*100 + 0.5*40 = 70 → revision_especial
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentB->id,
            'sacrament_type' => 'primera_comunion',
            'academic_level_id' => $levelB->id,
            'school_year' => $yearB,
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentB->id,
            'threshold_status' => 'revision_especial',
        ]);

        [$studentC, $levelC, $parishC, $yearC] = $this->seedScoredEvaluation(80);
        $this->seedPerfectAttendance($studentC, $parishC, $yearC);
        // overall = 90 → aprobado_automatico
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentC->id,
            'sacrament_type' => 'confirmacion',
            'academic_level_id' => $levelC->id,
            'school_year' => $yearC,
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentC->id,
            'threshold_status' => 'aprobado_automatico',
        ]);

        [$studentD, $levelD] = $this->seedScoredEvaluation(100);
        // no attendance events → attendance 0 → overall 50 → recuperacion
        $this->actingAs($user)->post(route('eligibility.recompute'), [
            'student_id' => $studentD->id,
            'sacrament_type' => 'confirmacion',
            'academic_level_id' => $levelD->id,
            'school_year' => '2025-2026',
        ])->assertRedirect();
        $this->assertDatabaseHas('sacrament_eligibilities', [
            'student_id' => $studentD->id,
            'attendance_pct' => 0.00,
            'evaluation_pct' => 100.00,
            'overall_pct' => 50.00,
            'threshold_status' => 'recuperacion',
        ]);
    }

    public function test_partial_attendance_weights_by_event_category(): void
    {
        [$student, $level, $parish, $schoolYear] = $this->seedScoredEvaluation(100);
        $recorder = User::factory()->catequista()->create(['parish_id' => $parish->id]);

        $classEvent = LiturgicalCalendar::factory()->create([
            'parish_id' => $parish->id,
            'event_type' => 'class',
            'event_date' => '2025-09-10',
        ]);
        Attendance::factory()->create([
            'event_id' => $classEvent->id,
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'attendance_status' => 'absent',
            'recorded_by' => $recorder->id,
        ]);

        LiturgicalCalendar::factory()->create([
            'parish_id' => $parish->id,
            'event_type' => 'retreat',
            'event_date' => '2025-09-20',
        ]);
        // no attendance for retreat → treated as absent

        $service = app(ComputeEligibility::class);
        $result = $service->attendancePercentageForStudent($student, $schoolYear);

        // only class (30) and retreat (15) have events; both 0% attended
        $this->assertEquals(0.0, $result['attendance_pct']);
        $this->assertSame(1, $result['categories']['class']['events']);
        $this->assertSame(0, $result['categories']['class']['attended']);
    }
}

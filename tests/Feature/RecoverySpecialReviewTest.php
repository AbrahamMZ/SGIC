<?php

namespace Tests\Feature;

use App\Models\Parish;
use App\Models\RecoveryProcess;
use App\Models\SacramentEligibility;
use App\Models\SpecialReviewProcess;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecoverySpecialReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_recovery_can_be_created_only_for_recuperacion_threshold(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);

        $eligibility = SacramentEligibility::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'threshold_status' => 'recuperacion',
            'overall_pct' => 60,
        ]);

        $this->actingAs($admin)->post(route('recovery.store'), [
            'sacrament_eligibility_id' => $eligibility->id,
            'recovery_type' => 'makeup_activities',
            'recovery_description' => 'Tareas extra',
        ])->assertRedirect();

        $this->assertDatabaseHas('recovery_processes', [
            'sacrament_eligibility_id' => $eligibility->id,
            'status' => 'pending',
        ]);

        $wrong = SacramentEligibility::factory()->create([
            'student_id' => Student::factory()->create(['parish_id' => $parish->id])->id,
            'parish_id' => $parish->id,
            'threshold_status' => 'aprobado_automatico',
            'overall_pct' => 95,
        ]);

        $this->actingAs($admin)->from(route('recovery.create'))->post(route('recovery.store'), [
            'sacrament_eligibility_id' => $wrong->id,
            'recovery_type' => 'makeup_activities',
        ])->assertRedirect();

        $this->assertDatabaseMissing('recovery_processes', [
            'sacrament_eligibility_id' => $wrong->id,
        ]);
    }

    public function test_admin_can_approve_special_review(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);

        $eligibility = SacramentEligibility::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'threshold_status' => 'revision_especial',
            'overall_pct' => 80,
        ]);

        $process = SpecialReviewProcess::factory()->create([
            'sacrament_eligibility_id' => $eligibility->id,
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('special-review.approve', $process), [
            'doctrinal_knowledge_score' => 85,
            'spiritual_maturity_score' => 80,
            'community_participation_score' => 75,
            'family_involvement_score' => 90,
            'review_recommendation' => 'approve',
            'review_comments' => 'Listo para sacramento',
        ])->assertRedirect();

        $this->assertDatabaseHas('special_review_processes', [
            'id' => $process->id,
            'status' => 'completed',
            'final_decision' => 'approved_for_sacrament',
            'final_sacrament_eligible' => 1,
        ]);
    }

    public function test_secretario_cannot_approve_special_review(): void
    {
        $parish = Parish::factory()->create();
        $secretario = User::factory()->secretario()->create([
            'parish_id' => $parish->id,
        ]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $eligibility = SacramentEligibility::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'threshold_status' => 'revision_especial',
        ]);
        $process = SpecialReviewProcess::factory()->create([
            'sacrament_eligibility_id' => $eligibility->id,
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'status' => 'pending',
        ]);

        $this->actingAs($secretario)
            ->post(route('special-review.approve', $process), [
                'final_decision' => 'approved_for_sacrament',
            ])
            ->assertForbidden();
    }

    public function test_recovery_complete_updates_status(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $eligibility = SacramentEligibility::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'threshold_status' => 'recuperacion',
            'overall_pct' => 60,
        ]);
        $process = RecoveryProcess::factory()->create([
            'sacrament_eligibility_id' => $eligibility->id,
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('recovery.complete', $process), [
            'recovery_score' => 90,
            'approved' => true,
            'evaluation_comments' => 'Excelente',
        ])->assertRedirect();

        $this->assertDatabaseHas('recovery_processes', [
            'id' => $process->id,
            'status' => 'approved',
            'recovery_score' => 90.00,
        ]);
    }
}

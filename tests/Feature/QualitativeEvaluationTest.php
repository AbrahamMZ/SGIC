<?php

namespace Tests\Feature;

use App\Contracts\NotifiesFamily;
use App\Events\StudentPerformanceAlert;
use App\Models\AcademicLevel;
use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use App\Support\QualitativeScore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Mockery;
use Tests\TestCase;

class QualitativeEvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_qualitative_labels_map_to_sdd_ranges_and_defaults(): void
    {
        $this->assertSame(QualitativeScore::NEEDS_ATTENTION, QualitativeScore::codeFor(1));
        $this->assertSame(QualitativeScore::NEEDS_ATTENTION, QualitativeScore::codeFor(50));
        $this->assertSame(QualitativeScore::REGULAR, QualitativeScore::codeFor(51));
        $this->assertSame(QualitativeScore::REGULAR, QualitativeScore::codeFor(70));
        $this->assertSame(QualitativeScore::GOOD, QualitativeScore::codeFor(71));
        $this->assertSame(QualitativeScore::GOOD, QualitativeScore::codeFor(85));
        $this->assertSame(QualitativeScore::EXCELLENT, QualitativeScore::codeFor(86));
        $this->assertSame(QualitativeScore::EXCELLENT, QualitativeScore::codeFor(100));

        $this->assertSame(40, QualitativeScore::defaultScore(QualitativeScore::NEEDS_ATTENTION));
        $this->assertSame(60, QualitativeScore::defaultScore(QualitativeScore::REGULAR));
        $this->assertSame(80, QualitativeScore::defaultScore(QualitativeScore::GOOD));
        $this->assertSame(95, QualitativeScore::defaultScore(QualitativeScore::EXCELLENT));
        $this->assertSame('Ocupa atención', QualitativeScore::labelFor(40));
    }

    public function test_performance_alert_is_dispatched_only_when_average_is_50_or_less(): void
    {
        Event::fake([StudentPerformanceAlert::class]);

        $low = $this->evaluationContext();
        $this->actingAs($low['user'])->post(route('evaluations.store'), [
            ...$this->payload($low, 40),
            'period' => 'parcial_1',
        ])->assertRedirect();

        Event::assertDispatched(StudentPerformanceAlert::class);

        $high = $this->evaluationContext();
        $this->actingAs($high['user'])->post(route('evaluations.store'), [
            ...$this->payload($high, 80),
            'period' => 'parcial_1',
        ])->assertRedirect();

        Event::assertDispatchedTimes(StudentPerformanceAlert::class, 1);
        $this->assertSame(2, Evaluation::query()->count());
    }

    public function test_family_is_notified_when_average_is_50_or_less(): void
    {
        $spy = Mockery::spy(NotifiesFamily::class);
        $this->app->instance(NotifiesFamily::class, $spy);

        $ctx = $this->evaluationContext();
        $this->actingAs($ctx['user'])->post(route('evaluations.store'), $this->payload($ctx, 40))
            ->assertRedirect();

        $spy->shouldHaveReceived('notify')->once();
    }

    public function test_family_is_not_notified_when_average_is_above_50(): void
    {
        $spy = Mockery::spy(NotifiesFamily::class);
        $this->app->instance(NotifiesFamily::class, $spy);

        $ctx = $this->evaluationContext();
        $this->actingAs($ctx['user'])->post(route('evaluations.store'), $this->payload($ctx, 80))
            ->assertRedirect();

        $spy->shouldNotHaveReceived('notify');
    }

    /**
     * @return array{parish: Parish, user: User, student: Student, level: AcademicLevel, categories: array<int, EvaluationCategory>}
     */
    private function evaluationContext(): array
    {
        $parish = Parish::factory()->create();

        return [
            'parish' => $parish,
            'user' => User::factory()->secretario()->create(['parish_id' => $parish->id]),
            'student' => Student::factory()->create(['parish_id' => $parish->id]),
            'level' => AcademicLevel::factory()->create(['parish_id' => $parish->id]),
            'categories' => [
                EvaluationCategory::factory()->create(['parish_id' => $parish->id, 'name' => 'Asistencia '.uniqid(), 'weight' => 50]),
                EvaluationCategory::factory()->create(['parish_id' => $parish->id, 'name' => 'Examen '.uniqid(), 'weight' => 50]),
            ],
        ];
    }

    /**
     * @param  array{parish: Parish, student: Student, level: AcademicLevel, categories: array<int, EvaluationCategory>}  $ctx
     * @return array<string, mixed>
     */
    private function payload(array $ctx, float $score): array
    {
        $label = QualitativeScore::codeFor($score);

        return [
            'parish_id' => $ctx['parish']->id,
            'student_id' => $ctx['student']->id,
            'academic_level_id' => $ctx['level']->id,
            'school_year' => '2025-2026',
            'period' => 'final',
            'status' => 'closed',
            'scores' => collect($ctx['categories'])->map(fn ($category) => [
                'evaluation_category_id' => $category->id,
                'score' => $score,
                'qualitative_label' => $label,
            ])->all(),
        ];
    }
}

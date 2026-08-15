<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\CurriculumSchedule;
use App\Models\CurriculumScheduleItem;
use App\Models\Group;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\SchoolYear;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurriculumScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    public function test_materializing_item_creates_linked_event(): void
    {
        $ctx = $this->scheduleContext();
        $schedule = $this->createSchedule($ctx);
        $item = CurriculumScheduleItem::factory()->create([
            'curriculum_schedule_id' => $schedule->id,
            'scheduled_on' => now()->toDateString(),
            'title' => 'Clase inaugural',
            'event_type' => 'class',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($ctx['secretario'])
            ->postJson(route('curriculum-schedules.materialize', $schedule))
            ->assertOk();

        $item->refresh();
        $this->assertNotNull($item->liturgical_calendar_id);

        $event = LiturgicalCalendar::query()->find($item->liturgical_calendar_id);
        $this->assertNotNull($event);
        $this->assertSame('Clase inaugural', $event->event_name);
        $this->assertSame($ctx['parish']->id, $event->parish_id);
        $this->assertSame('class', $event->event_type);
    }

    public function test_materialized_event_is_assigned_to_group_of_the_level(): void
    {
        $ctx = $this->scheduleContext();
        $group = Group::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $ctx['level']->id,
        ]);
        $otherLevel = AcademicLevel::factory()->create(['parish_id' => $ctx['parish']->id]);
        $otherGroup = Group::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $otherLevel->id,
        ]);

        $schedule = $this->createSchedule($ctx);
        CurriculumScheduleItem::factory()->create([
            'curriculum_schedule_id' => $schedule->id,
            'title' => 'Sesión 1',
            'event_type' => 'class',
        ]);

        $this->actingAs($ctx['secretario'])
            ->postJson(route('curriculum-schedules.materialize', $schedule))
            ->assertOk();

        $event = LiturgicalCalendar::query()->where('event_name', 'Sesión 1')->first();
        $this->assertNotNull($event);
        $this->assertTrue($event->groups->contains('id', $group->id));
        $this->assertFalse($event->groups->contains('id', $otherGroup->id));
    }

    /**
     * @return array{parish: Parish, year: SchoolYear, level: AcademicLevel, secretario: User}
     */
    private function scheduleContext(): array
    {
        $parish = Parish::factory()->active()->create();

        return [
            'parish' => $parish,
            'year' => SchoolYear::factory()->current()->create(['parish_id' => $parish->id]),
            'level' => AcademicLevel::factory()->create(['parish_id' => $parish->id]),
            'secretario' => User::factory()->secretario()->create(['parish_id' => $parish->id]),
        ];
    }

    /**
     * @param  array{parish: Parish, year: SchoolYear, level: AcademicLevel}  $ctx
     */
    private function createSchedule(array $ctx): CurriculumSchedule
    {
        return CurriculumSchedule::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $ctx['level']->id,
            'title' => 'Retícula de prueba',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\AttendanceQrToken;
use App\Models\Enrollment;
use App\Models\FamilyContact;
use App\Models\Group;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceQrTokenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    public function test_expired_token_returns_422(): void
    {
        $ctx = $this->qrContext();
        $plain = 'expired-token-plain-value-aaaaaaaaaaaa';
        AttendanceQrToken::factory()->expired()->create([
            'student_id' => $ctx['student']->id,
            'parish_id' => $ctx['parish']->id,
            'issued_by' => $ctx['catequista']->id,
            'token_hash' => hash('sha256', $plain),
        ]);

        $this->actingAs($ctx['catequista'])
            ->postJson(route('attendance.qr.record'), [
                'event_id' => $ctx['event']->id,
                'token' => AttendanceQrToken::PAYLOAD_PREFIX.$plain,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['token']);
    }

    public function test_reused_token_returns_422(): void
    {
        $ctx = $this->qrContext();
        $plain = 'used-token-plain-value-bbbbbbbbbbbb';
        AttendanceQrToken::factory()->used()->create([
            'student_id' => $ctx['student']->id,
            'parish_id' => $ctx['parish']->id,
            'issued_by' => $ctx['catequista']->id,
            'token_hash' => hash('sha256', $plain),
        ]);

        $this->actingAs($ctx['catequista'])
            ->postJson(route('attendance.qr.record'), [
                'event_id' => $ctx['event']->id,
                'token' => $plain,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['token']);
    }

    public function test_catechist_from_another_parish_receives_403(): void
    {
        $ctx = $this->qrContext();
        $plain = 'foreign-parish-token-cccccccccccc';
        AttendanceQrToken::factory()->create([
            'student_id' => $ctx['student']->id,
            'parish_id' => $ctx['parish']->id,
            'issued_by' => $ctx['catequista']->id,
            'token_hash' => hash('sha256', $plain),
        ]);

        $otherParish = Parish::factory()->active()->create();
        $foreignCatechist = User::factory()->catequista()->create(['parish_id' => $otherParish->id]);

        $this->actingAs($foreignCatechist)
            ->postJson(route('attendance.qr.record'), [
                'event_id' => $ctx['event']->id,
                'token' => $plain,
            ])
            ->assertForbidden();
    }

    public function test_token_resolves_student_group_for_assigned_event(): void
    {
        $ctx = $this->qrContext();
        $otherLevel = AcademicLevel::factory()->create(['parish_id' => $ctx['parish']->id]);
        $otherGroup = Group::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $otherLevel->id,
        ]);
        $otherEvent = LiturgicalCalendar::factory()->withoutGps()->create([
            'parish_id' => $ctx['parish']->id,
        ]);
        $otherEvent->groups()->sync([$otherGroup->id]);

        $issued = $this->actingAs($ctx['catequista'])
            ->postJson(route('attendance.qr.issue'), ['student_id' => $ctx['student']->id])
            ->assertOk()
            ->json();

        $this->actingAs($ctx['catequista'])
            ->postJson(route('attendance.qr.record'), [
                'event_id' => $otherEvent->id,
                'token' => $issued['token'],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['event_id']);

        $this->actingAs($ctx['catequista'])
            ->postJson(route('attendance.qr.record'), [
                'event_id' => $ctx['event']->id,
                'token' => $issued['payload'],
            ])
            ->assertCreated();

        $this->assertDatabaseHas('attendances', [
            'event_id' => $ctx['event']->id,
            'student_id' => $ctx['student']->id,
            'recorded_by' => $ctx['catequista']->id,
        ]);
    }

    public function test_parent_can_issue_token_for_linked_child(): void
    {
        $ctx = $this->qrContext();
        $parent = User::factory()->padre()->create(['parish_id' => $ctx['parish']->id]);
        FamilyContact::factory()->forParent($parent)->create([
            'student_id' => $ctx['student']->id,
        ]);

        $this->actingAs($parent)
            ->postJson(route('attendance.qr.issue'), ['student_id' => $ctx['student']->id])
            ->assertOk()
            ->assertJsonPath('student.id', $ctx['student']->id);
    }

    /**
     * @return array{
     *     parish: Parish,
     *     year: SchoolYear,
     *     student: Student,
     *     catequista: User,
     *     event: LiturgicalCalendar
     * }
     */
    private function qrContext(): array
    {
        $parish = Parish::factory()->active()->create();
        $year = SchoolYear::factory()->current()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);
        $group = Group::factory()->create([
            'parish_id' => $parish->id,
            'school_year_id' => $year->id,
            'academic_level_id' => $level->id,
        ]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        Enrollment::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'academic_level_id' => $level->id,
            'school_year_id' => $year->id,
            'school_year' => $year->name,
            'status' => Enrollment::STATUS_ACTIVE,
            'group_id' => $group->id,
        ]);
        $catequista = User::factory()->catequista()->create(['parish_id' => $parish->id]);
        $event = LiturgicalCalendar::factory()->withoutGps()->create(['parish_id' => $parish->id]);
        $event->groups()->sync([$group->id]);

        return compact('parish', 'year', 'student', 'catequista', 'event');
    }
}

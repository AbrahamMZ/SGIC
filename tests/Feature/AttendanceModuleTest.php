<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AttendanceModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_catequista_can_register_attendance_via_qr(): void
    {
        $parish = Parish::factory()->create();
        $catequista = User::factory()->catequista()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $event = LiturgicalCalendar::factory()->create([
            'parish_id' => $parish->id,
            'gps_lat' => 19.43260000,
            'gps_lng' => -99.13320000,
            'gps_radius_meters' => 50,
        ]);

        $response = $this->actingAs($catequista)
            ->postJson(route('attendance.register'), [
                'event_id' => $event->id,
                'qr_code' => $student->qr_code,
                'gps_lat' => 19.43260000,
                'gps_lng' => -99.13320000,
            ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Asistencia registrada correctamente.');

        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'attendance_status' => 'present',
            'recorded_by' => $catequista->id,
        ]);
    }

    public function test_duplicate_attendance_for_same_event_and_student_is_rejected(): void
    {
        $parish = Parish::factory()->create();
        $catequista = User::factory()->catequista()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $event = LiturgicalCalendar::factory()->withoutGps()->create(['parish_id' => $parish->id]);

        $this->actingAs($catequista)
            ->postJson(route('attendance.register'), [
                'event_id' => $event->id,
                'qr_code' => $student->qr_code,
            ])
            ->assertCreated();

        $this->actingAs($catequista)
            ->postJson(route('attendance.register'), [
                'event_id' => $event->id,
                'qr_code' => $student->qr_code,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['student_id']);

        $this->assertSame(1, Attendance::query()->where('event_id', $event->id)->where('student_id', $student->id)->count());
    }

    public function test_gps_outside_radius_rejects_attendance(): void
    {
        $parish = Parish::factory()->create();
        $catequista = User::factory()->catequista()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $event = LiturgicalCalendar::factory()->create([
            'parish_id' => $parish->id,
            'gps_lat' => 19.43260000,
            'gps_lng' => -99.13320000,
            'gps_radius_meters' => 50,
        ]);

        // ~1.1 km away
        $this->actingAs($catequista)
            ->postJson(route('attendance.register'), [
                'event_id' => $event->id,
                'qr_code' => $student->qr_code,
                'gps_lat' => 19.44260000,
                'gps_lng' => -99.13320000,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['gps_lat']);

        $this->assertDatabaseMissing('attendances', [
            'event_id' => $event->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_attendance_index_is_isolated_by_parish(): void
    {
        $parishA = Parish::factory()->create();
        $parishB = Parish::factory()->create();

        $userA = User::factory()->catequista()->create(['parish_id' => $parishA->id]);
        $recorderA = User::factory()->catequista()->create(['parish_id' => $parishA->id]);
        $recorderB = User::factory()->catequista()->create(['parish_id' => $parishB->id]);

        $studentA = Student::factory()->create(['parish_id' => $parishA->id]);
        $studentB = Student::factory()->create(['parish_id' => $parishB->id]);
        $eventA = LiturgicalCalendar::factory()->withoutGps()->create(['parish_id' => $parishA->id]);
        $eventB = LiturgicalCalendar::factory()->withoutGps()->create(['parish_id' => $parishB->id]);

        $attendanceA = Attendance::factory()->create([
            'event_id' => $eventA->id,
            'student_id' => $studentA->id,
            'parish_id' => $parishA->id,
            'recorded_by' => $recorderA->id,
        ]);

        Attendance::factory()->create([
            'event_id' => $eventB->id,
            'student_id' => $studentB->id,
            'parish_id' => $parishB->id,
            'recorded_by' => $recorderB->id,
        ]);

        $this->actingAs($userA)
            ->get(route('attendance.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Attendance/Index')
                ->has('attendances.data', 1)
                ->where('attendances.data.0.id', $attendanceA->id)
            );
    }

    public function test_student_gets_unique_qr_code_on_create(): void
    {
        $student = Student::factory()->create();

        $this->assertNotNull($student->qr_code);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'qr_code' => $student->qr_code,
        ]);
    }

    public function test_padre_cannot_access_attendance_scan(): void
    {
        $user = User::factory()->padre()->create();

        $this->actingAs($user)
            ->get(route('attendance.scan'))
            ->assertForbidden();
    }
}

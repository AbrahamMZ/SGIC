<?php

namespace Tests\Feature;

use App\Actions\EnrollStudentAction;
use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\Parish;
use App\Models\Permission;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class EnrollmentPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    public function test_enrollment_is_not_active_without_paid_receipt(): void
    {
        [$secretario, $student, $level, $year] = $this->openWindowContext();

        $response = $this->actingAs($secretario)->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $student->parish_id,
            'enrollment_date' => now()->toDateString(),
            'school_year_id' => $year->id,
        ]);

        $enrollment = Enrollment::query()->first();
        $this->assertNotNull($enrollment);
        $response->assertRedirect(route('enrollments.show', $enrollment));
        $this->assertSame(Enrollment::STATUS_PENDING_PAYMENT, $enrollment->status);
        $this->assertNull($enrollment->payment_transaction_id);
    }

    public function test_second_active_enrollment_for_student_returns_422(): void
    {
        [$admin, $student, $level] = $this->openWindowContext(role: 'admin');

        Enrollment::factory()->create([
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $student->parish_id,
            'status' => Enrollment::STATUS_ACTIVE,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->postJson(route('enrollments.store'), [
                'student_id' => $student->id,
                'academic_level_id' => $level->id,
                'parish_id' => $student->parish_id,
                'enrollment_date' => now()->toDateString(),
            ])
            ->assertStatus(422);
    }

    public function test_outside_window_without_late_permission_returns_403(): void
    {
        $parish = Parish::factory()->active()->create();
        $user = User::factory()->catequista()->create(['parish_id' => $parish->id]);
        $create = Permission::query()->where('name', 'enrollments.create')->firstOrFail();
        $user->extraPermissions()->sync([$create->id]);

        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);
        SchoolYear::factory()->current()->closedWindow()->create(['parish_id' => $parish->id]);

        $this->expectException(HttpException::class);

        app(EnrollStudentAction::class)->handle($user, [
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $parish->id,
            'enrollment_date' => now()->toDateString(),
        ]);
    }

    public function test_enrollment_only_allowed_on_current_school_year(): void
    {
        [$secretario, $student, $level, $current] = $this->openWindowContext();
        $other = SchoolYear::factory()->create([
            'parish_id' => $student->parish_id,
            'name' => '2020-2021',
            'is_current' => false,
        ]);

        $this->actingAs($secretario)
            ->postJson(route('enrollments.store'), [
                'student_id' => $student->id,
                'academic_level_id' => $level->id,
                'parish_id' => $student->parish_id,
                'enrollment_date' => now()->toDateString(),
                'school_year_id' => $other->id,
            ])
            ->assertStatus(422);

        $this->assertSame($current->id, SchoolYear::query()->where('is_current', true)->value('id'));
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_outside_window_with_permission_creates_late_pending(): void
    {
        $parish = Parish::factory()->active()->create();
        $secretario = User::factory()->secretario()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);
        SchoolYear::factory()->current()->closedWindow()->create(['parish_id' => $parish->id]);

        $this->actingAs($secretario)->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $parish->id,
            'enrollment_date' => now()->toDateString(),
        ]);

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->id,
            'status' => Enrollment::STATUS_LATE_PENDING,
        ]);
    }

    public function test_authorize_late_then_cash_payment_activates_enrollment(): void
    {
        $parish = Parish::factory()->active()->create();
        $secretario = User::factory()->secretario()->create(['parish_id' => $parish->id]);
        $tesorera = User::factory()->tesorera()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);
        SchoolYear::factory()->current()->closedWindow()->create(['parish_id' => $parish->id]);
        FinancialConcept::factory()->inscription()->create(['parish_id' => null, 'code' => 'INS001']);

        $this->actingAs($secretario)->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $parish->id,
            'enrollment_date' => now()->toDateString(),
        ]);

        $enrollment = Enrollment::query()->firstOrFail();
        $this->assertSame(Enrollment::STATUS_LATE_PENDING, $enrollment->status);

        $this->actingAs($secretario)
            ->post(route('enrollments.authorize-late', $enrollment))
            ->assertRedirect(route('enrollments.show', $enrollment));

        $this->assertSame(Enrollment::STATUS_PENDING_PAYMENT, $enrollment->fresh()->status);

        $this->actingAs($tesorera)
            ->post(route('enrollments.pay.cash', $enrollment))
            ->assertRedirect(route('enrollments.show', $enrollment));

        $enrollment->refresh();
        $this->assertSame(Enrollment::STATUS_ACTIVE, $enrollment->status);
        $this->assertNotNull($enrollment->payment_transaction_id);
        $this->assertDatabaseHas('transactions', [
            'id' => $enrollment->payment_transaction_id,
            'status' => 'paid',
            'student_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);
    }

    public function test_cash_pay_without_permission_returns_403(): void
    {
        [$secretario, $student, $level] = $this->openWindowContext();
        FinancialConcept::factory()->inscription()->create(['parish_id' => null, 'code' => 'INS001']);

        $this->actingAs($secretario)->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $student->parish_id,
            'enrollment_date' => now()->toDateString(),
        ]);

        $enrollment = Enrollment::query()->firstOrFail();

        $this->actingAs($secretario)
            ->postJson(route('enrollments.pay.cash', $enrollment))
            ->assertForbidden();

        $this->assertSame(Enrollment::STATUS_PENDING_PAYMENT, $enrollment->fresh()->status);
    }

    /**
     * @return array{0: User, 1: Student, 2: AcademicLevel, 3: SchoolYear}
     */
    private function openWindowContext(string $role = 'secretario'): array
    {
        $parish = Parish::factory()->active()->create();
        $user = User::factory()->{$role}()->create([
            'parish_id' => $role === 'admin' ? null : $parish->id,
        ]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);
        $year = SchoolYear::factory()->current()->openWindow()->create(['parish_id' => $parish->id]);

        return [$user, $student, $level, $year];
    }
}

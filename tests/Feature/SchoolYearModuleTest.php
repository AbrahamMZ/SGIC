<?php

namespace Tests\Feature;

use App\Actions\ActivateSchoolYearAction;
use App\Models\Parish;
use App\Models\Permission;
use App\Models\SchoolYear;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SchoolYearModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_activating_school_year_unsets_previous_current_in_same_parish(): void
    {
        $parish = Parish::factory()->active()->create();
        $previous = SchoolYear::factory()->current()->create([
            'parish_id' => $parish->id,
            'name' => '2024-2025',
        ]);
        $next = SchoolYear::factory()->create([
            'parish_id' => $parish->id,
            'name' => '2025-2026',
            'is_current' => false,
        ]);

        (new ActivateSchoolYearAction)->handle($next);

        $this->assertFalse($previous->fresh()->is_current);
        $this->assertTrue($next->fresh()->is_current);
        $this->assertSame(1, SchoolYear::query()->where('parish_id', $parish->id)->where('is_current', true)->count());
    }

    public function test_two_parishes_can_each_have_a_current_year(): void
    {
        $first = Parish::factory()->active()->create();
        $second = Parish::factory()->active()->create();

        SchoolYear::factory()->current()->create(['parish_id' => $first->id, 'name' => '2025-2026']);
        SchoolYear::factory()->current()->create(['parish_id' => $second->id, 'name' => '2025-2026']);

        $this->assertSame(1, SchoolYear::query()->where('parish_id', $first->id)->where('is_current', true)->count());
        $this->assertSame(1, SchoolYear::query()->where('parish_id', $second->id)->where('is_current', true)->count());
    }

    public function test_admin_can_create_and_activate_school_year_via_http(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);
        $parish = Parish::factory()->active()->create();
        SchoolYear::factory()->current()->create([
            'parish_id' => $parish->id,
            'name' => '2024-2025',
        ]);

        $response = $this->actingAs($admin)->post(route('school-years.store'), [
            'parish_id' => $parish->id,
            'name' => '2025-2026',
            'starts_on' => '2025-08-01',
            'ends_on' => '2026-07-31',
            'enrollment_opens_at' => '2025-07-01 00:00:00',
            'enrollment_closes_at' => '2025-09-30 23:59:59',
            'is_current' => true,
            'is_active' => true,
        ]);

        $created = SchoolYear::query()->where('parish_id', $parish->id)->where('name', '2025-2026')->first();
        $this->assertNotNull($created);
        $response->assertRedirect(route('school-years.show', $created));
        $this->assertTrue($created->is_current);
        $this->assertSame(1, SchoolYear::query()->where('parish_id', $parish->id)->where('is_current', true)->count());
    }

    public function test_secretario_can_list_school_years_and_catequista_cannot(): void
    {
        $parish = Parish::factory()->active()->create();
        $secretario = User::factory()->secretario()->create(['parish_id' => $parish->id]);
        $catequista = User::factory()->catequista()->create(['parish_id' => $parish->id]);
        SchoolYear::factory()->current()->create(['parish_id' => $parish->id]);

        $this->actingAs($secretario)
            ->get(route('school-years.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('SchoolYears/Index')->has('schoolYears.data', 1));

        $this->actingAs($catequista)
            ->get(route('school-years.index'))
            ->assertForbidden();
    }

    public function test_has_permission_respects_role_matrix(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->admin()->create(['parish_id' => null]);
        $catequista = User::factory()->catequista()->create();
        $tesorera = User::factory()->tesorera()->create();

        $this->assertTrue($admin->hasPermission('school_years.manage'));
        $this->assertTrue($admin->hasPermission('enrollments.late_authorize'));
        $this->assertFalse($catequista->hasPermission('enrollments.late_authorize'));
        $this->assertTrue($catequista->hasPermission('attendance.scan'));
        $this->assertTrue($tesorera->hasPermission('payments.record'));
        $this->assertFalse($tesorera->hasPermission('groups.manage'));
    }

    public function test_has_permission_respects_user_override(): void
    {
        $this->seed(PermissionSeeder::class);

        $catequista = User::factory()->catequista()->create();
        $permission = Permission::query()->where('name', 'enrollments.late_authorize')->firstOrFail();

        $this->assertFalse($catequista->hasPermission('enrollments.late_authorize'));

        $catequista->extraPermissions()->sync([$permission->id]);

        $this->assertTrue($catequista->fresh()->hasPermission('enrollments.late_authorize'));
    }

    public function test_destroy_deactivates_school_year_without_deleting_row(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);
        $schoolYear = SchoolYear::factory()->current()->create();

        $this->actingAs($admin)
            ->delete(route('school-years.destroy', $schoolYear))
            ->assertRedirect(route('school-years.index'));

        $this->assertDatabaseHas('school_years', [
            'id' => $schoolYear->id,
            'is_active' => false,
            'is_current' => false,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\GroupCatechist;
use App\Models\Parish;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    public function test_assigning_over_capacity_returns_422(): void
    {
        $ctx = $this->groupContext();
        $group = Group::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $ctx['level']->id,
            'max_capacity' => 1,
        ]);

        $first = $this->activeEnrollment($ctx);
        $second = $this->activeEnrollment($ctx);

        $this->actingAs($ctx['secretario'])
            ->postJson(route('groups.students.store', $group), ['enrollment_id' => $first->id])
            ->assertOk();

        $this->actingAs($ctx['secretario'])
            ->postJson(route('groups.students.store', $group), ['enrollment_id' => $second->id])
            ->assertStatus(422);

        $this->assertSame($group->id, $first->fresh()->group_id);
        $this->assertNull($second->fresh()->group_id);
    }

    public function test_second_titular_replaces_previous_when_requested(): void
    {
        $ctx = $this->groupContext();
        $group = Group::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $ctx['level']->id,
        ]);
        $first = User::factory()->catequista()->create(['parish_id' => $ctx['parish']->id]);
        $second = User::factory()->catequista()->create(['parish_id' => $ctx['parish']->id]);

        GroupCatechist::factory()->titular()->create([
            'group_id' => $group->id,
            'user_id' => $first->id,
        ]);

        $this->actingAs($ctx['secretario'])->postJson(route('groups.catechists.store', $group), [
            'user_id' => $second->id,
            'role' => GroupCatechist::ROLE_TITULAR,
            'replace_titular' => true,
        ])->assertOk();

        $this->assertSame(GroupCatechist::ROLE_AUXILIAR, GroupCatechist::query()->where('user_id', $first->id)->value('role'));
        $this->assertSame(GroupCatechist::ROLE_TITULAR, GroupCatechist::query()->where('user_id', $second->id)->value('role'));
        $this->assertSame(1, GroupCatechist::query()->where('group_id', $group->id)->where('role', GroupCatechist::ROLE_TITULAR)->count());
    }

    public function test_second_titular_is_rejected_when_replace_is_false(): void
    {
        $ctx = $this->groupContext();
        $group = Group::factory()->create([
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $ctx['level']->id,
        ]);
        $first = User::factory()->catequista()->create(['parish_id' => $ctx['parish']->id]);
        $second = User::factory()->catequista()->create(['parish_id' => $ctx['parish']->id]);
        GroupCatechist::factory()->titular()->create(['group_id' => $group->id, 'user_id' => $first->id]);

        $this->actingAs($ctx['secretario'])->postJson(route('groups.catechists.store', $group), [
            'user_id' => $second->id,
            'role' => GroupCatechist::ROLE_TITULAR,
            'replace_titular' => false,
        ])->assertStatus(422);
    }

    public function test_create_group_requires_titular(): void
    {
        $ctx = $this->groupContext();
        $titular = User::factory()->catequista()->create(['parish_id' => $ctx['parish']->id]);

        $this->actingAs($ctx['secretario'])->post(route('groups.store'), [
            'parish_id' => $ctx['parish']->id,
            'school_year_id' => $ctx['year']->id,
            'academic_level_id' => $ctx['level']->id,
            'name' => 'Grupo A',
            'max_capacity' => 15,
            'titular_user_id' => $titular->id,
        ])->assertRedirect();

        $group = Group::query()->first();
        $this->assertNotNull($group);
        $this->assertDatabaseHas('group_catechists', [
            'group_id' => $group->id,
            'user_id' => $titular->id,
            'role' => GroupCatechist::ROLE_TITULAR,
        ]);
    }

    /**
     * @return array{parish: Parish, year: SchoolYear, level: AcademicLevel, secretario: User}
     */
    private function groupContext(): array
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
    private function activeEnrollment(array $ctx): Enrollment
    {
        $student = Student::factory()->create(['parish_id' => $ctx['parish']->id]);

        return Enrollment::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $ctx['parish']->id,
            'academic_level_id' => $ctx['level']->id,
            'school_year_id' => $ctx['year']->id,
            'school_year' => $ctx['year']->name,
            'status' => Enrollment::STATUS_ACTIVE,
            'group_id' => null,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Parish;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_users(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Users/Index')
            ->has('users.data', 1)
            ->has('roles')
            ->has('parishes')
        );
    }

    public function test_admin_can_create_user_with_role_and_parish(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);
        $parish = Parish::factory()->active()->create();

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Lucía',
            'last_name' => 'Ramírez',
            'email' => 'lucia.ramirez@sigc.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'secretario',
            'parish_id' => $parish->id,
            'is_active' => true,
        ]);

        $user = User::query()->where('email', 'lucia.ramirez@sigc.local')->first();

        $this->assertNotNull($user);
        $response->assertRedirect(route('users.show', $user));
        $this->assertDatabaseHas('users', [
            'email' => 'lucia.ramirez@sigc.local',
            'role' => 'secretario',
            'parish_id' => $parish->id,
            'is_active' => true,
        ]);
    }

    public function test_catequista_cannot_access_users(): void
    {
        $user = User::factory()->catequista()->create();

        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
        $this->actingAs($user)->post(route('users.store'), [
            'name' => 'No',
            'last_name' => 'Permitido',
            'email' => 'no@sigc.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'catequista',
            'parish_id' => $user->parish_id,
        ])->assertForbidden();
    }

    public function test_destroy_deactivates_user_without_deleting_row(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);
        $target = User::factory()->catequista()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $target));

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'is_active' => false,
        ]);
        $this->assertNotNull(User::query()->find($target->id));
    }

    public function test_admin_cannot_deactivate_own_user(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_cannot_force_delete_own_user(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);

        $this->actingAs($admin)
            ->delete(route('users.force-delete', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
    }

    public function test_admin_cannot_deactivate_self_via_update(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);

        $this->actingAs($admin)
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'last_name' => $admin->last_name,
                'email' => $admin->email,
                'role' => 'admin',
                'parish_id' => null,
                'is_active' => false,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
    }
}

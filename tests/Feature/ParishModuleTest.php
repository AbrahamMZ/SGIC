<?php

namespace Tests\Feature;

use App\Models\Parish;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ParishModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_parishes(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);
        Parish::factory()->active()->create(['name' => 'Parroquia Centro']);

        $response = $this->actingAs($admin)->get(route('parishes.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Parishes/Index')
            ->has('parishes.data', 1)
            ->where('parishes.data.0.name', 'Parroquia Centro')
        );
    }

    public function test_admin_can_create_parish(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);

        $response = $this->actingAs($admin)->post(route('parishes.store'), [
            'name' => 'Parroquia San José',
            'code' => 'PAR-SJ01',
            'address' => 'Calle Principal 123',
            'phone' => '5551234567',
            'email' => 'sanjose@sigc.local',
            'is_active' => true,
        ]);

        $parish = Parish::query()->where('code', 'PAR-SJ01')->first();

        $this->assertNotNull($parish);
        $response->assertRedirect(route('parishes.show', $parish));
        $this->assertDatabaseHas('parishes', [
            'name' => 'Parroquia San José',
            'code' => 'PAR-SJ01',
            'is_active' => true,
        ]);
    }

    public function test_catequista_cannot_access_parishes(): void
    {
        $user = User::factory()->catequista()->create();

        $this->actingAs($user)->get(route('parishes.index'))->assertForbidden();
        $this->actingAs($user)->post(route('parishes.store'), [
            'name' => 'No Permitida',
            'code' => 'PAR-NOPE',
        ])->assertForbidden();
    }

    public function test_destroy_deactivates_parish_without_deleting_row(): void
    {
        $admin = User::factory()->admin()->create(['parish_id' => null]);
        $parish = Parish::factory()->active()->create();

        $response = $this->actingAs($admin)->delete(route('parishes.destroy', $parish));

        $response->assertRedirect(route('parishes.index'));
        $this->assertDatabaseHas('parishes', [
            'id' => $parish->id,
            'is_active' => false,
        ]);
        $this->assertNotNull(Parish::query()->find($parish->id));
    }
}

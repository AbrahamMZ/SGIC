<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardInertiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_receives_inertia_dashboard(): void
    {
        $user = User::factory()->admin()->create([
            'parish_id' => null,
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/Index')
            ->has('stats', fn (Assert $stats) => $stats
                ->where('user_role', 'admin')
                ->has('total_students')
                ->has('total_enrollments')
                ->has('total_parishes')
                ->has('upcoming_events')
                ->has('current_school_year')
                ->has('user_parish')
                ->etc()
            )
            ->has('auth.user', fn (Assert $authUser) => $authUser
                ->where('id', $user->id)
                ->where('email', $user->email)
                ->where('role', 'admin')
                ->etc()
            )
        );
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}

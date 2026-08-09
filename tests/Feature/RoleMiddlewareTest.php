<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_catequista_cannot_access_admin_area(): void
    {
        $user = User::factory()->catequista()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertForbidden();
    }
}

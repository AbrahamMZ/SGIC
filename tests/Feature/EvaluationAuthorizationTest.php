<?php

namespace Tests\Feature;

use App\Models\Parish;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catequista_cannot_manage_evaluation_categories(): void
    {
        $parish = Parish::factory()->create();
        $user = User::factory()->catequista()->create(['parish_id' => $parish->id]);

        $this->actingAs($user)
            ->get(route('evaluation-categories.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('evaluation-categories.store'), [
                'parish_id' => $parish->id,
                'name' => 'Nueva',
                'weight' => 25,
            ])
            ->assertForbidden();
    }

    public function test_secretario_can_access_evaluation_categories(): void
    {
        $parish = Parish::factory()->create();
        $user = User::factory()->secretario()->create(['parish_id' => $parish->id]);

        $this->actingAs($user)
            ->get(route('evaluation-categories.index'))
            ->assertOk();
    }
}

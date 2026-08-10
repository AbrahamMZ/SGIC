<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class StudentInertiaModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_secretario_can_list_students_via_inertia(): void
    {
        $user = User::factory()->secretario()->create();
        Student::factory()->active()->create([
            'parish_id' => $user->parish_id,
            'first_name' => 'María',
            'last_name' => 'López',
        ]);

        $response = $this->actingAs($user)->get(route('students.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Students/Index')
            ->has('students.data', 1)
            ->where('students.data.0.first_name', 'María')
        );
    }

    public function test_padre_cannot_access_students(): void
    {
        $user = User::factory()->create(['role' => 'padre']);

        $this->actingAs($user)->get(route('students.index'))->assertForbidden();
    }
}

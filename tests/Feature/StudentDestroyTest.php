<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_destroy_deactivates_student_without_deleting_row(): void
    {
        $user = User::factory()->secretario()->create();
        $student = Student::factory()->active()->create([
            'parish_id' => $user->parish_id,
        ]);

        $response = $this->actingAs($user)->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'is_active' => false,
        ]);

        $this->assertNotNull(Student::find($student->id));
    }
}

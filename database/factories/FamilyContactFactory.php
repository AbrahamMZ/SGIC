<?php

namespace Database\Factories;

use App\Models\FamilyContact;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FamilyContact>
 */
class FamilyContactFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'user_id' => null,
            'relationship_type' => 'Padre',
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'phone' => fake()->numerify('##########'),
            'email' => fake()->optional()->safeEmail(),
            'address' => fake()->optional()->address(),
            'occupation' => fake()->optional()->jobTitle(),
            'is_emergency_contact' => true,
            'is_primary_contact' => true,
            'is_active' => true,
        ];
    }

    public function forParent(User $parent): static
    {
        return $this->state(fn () => [
            'user_id' => $parent->id,
            'first_name' => $parent->name,
            'last_name' => $parent->last_name,
            'email' => $parent->email,
        ]);
    }
}

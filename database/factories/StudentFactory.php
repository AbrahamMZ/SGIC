<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'second_last_name' => fake()->optional()->lastName(),
            'date_of_birth' => fake()->dateTimeBetween('-18 years', '-6 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['M', 'F']),
            'address' => fake()->optional()->address(),
            'phone' => fake()->optional()->numerify('##########'),
            'email' => fake()->optional()->safeEmail(),
            'baptism_certificate_number' => null,
            'baptism_date' => null,
            'baptism_parish' => null,
            'first_communion_date' => null,
            'confirmation_date' => null,
            'photo_path' => null,
            'qr_code' => null,
            'is_baptized' => false,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the student is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the student is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'catequista',
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user is an admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Indicate that the user is a secretary.
     */
    public function secretario(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'secretario',
        ]);
    }

    /**
     * Indicate that the user is a catechist.
     */
    public function catequista(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'catequista',
        ]);
    }

    /**
     * Indicate that the user is a treasurer.
     */
    public function tesorera(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'tesorera',
        ]);
    }

    /**
     * Indicate that the user is a priest (padre).
     */
    public function padre(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'padre',
        ]);
    }

    /**
     * Indicate that the user is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

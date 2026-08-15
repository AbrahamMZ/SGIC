<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\GroupCatechist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GroupCatechist>
 */
class GroupCatechistFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'user_id' => User::factory()->catequista(),
            'role' => GroupCatechist::ROLE_AUXILIAR,
        ];
    }

    public function titular(): static
    {
        return $this->state(fn () => ['role' => GroupCatechist::ROLE_TITULAR]);
    }
}

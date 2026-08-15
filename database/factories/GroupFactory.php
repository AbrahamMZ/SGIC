<?php

namespace Database\Factories;

use App\Models\AcademicLevel;
use App\Models\Group;
use App\Models\Parish;
use App\Models\SchoolYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'school_year_id' => SchoolYear::factory(),
            'academic_level_id' => AcademicLevel::factory(),
            'name' => 'Grupo '.fake()->unique()->bothify('??-##'),
            'max_capacity' => 20,
            'is_active' => true,
        ];
    }
}

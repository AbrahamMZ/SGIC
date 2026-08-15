<?php

namespace Database\Factories;

use App\Models\AcademicLevel;
use App\Models\CurriculumSchedule;
use App\Models\Parish;
use App\Models\SchoolYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CurriculumSchedule>
 */
class CurriculumScheduleFactory extends Factory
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
            'title' => 'Retícula '.fake()->words(3, true),
            'description' => null,
            'is_active' => true,
        ];
    }
}

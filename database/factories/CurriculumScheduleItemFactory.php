<?php

namespace Database\Factories;

use App\Models\CurriculumSchedule;
use App\Models\CurriculumScheduleItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CurriculumScheduleItem>
 */
class CurriculumScheduleItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'curriculum_schedule_id' => CurriculumSchedule::factory(),
            'scheduled_on' => now()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'event_type' => 'class',
            'title' => fake()->sentence(3),
            'liturgical_calendar_id' => null,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LiturgicalCalendar>
 */
class LiturgicalCalendarFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'event_name' => fake()->sentence(3),
            'event_type' => fake()->randomElement([
                'class',
                'mass_ordinary',
                'mass_precept',
                'holy_hour',
                'retreat',
                'other',
            ]),
            'event_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'location' => fake()->optional()->streetAddress(),
            'gps_lat' => 19.43260000,
            'gps_lng' => -99.13320000,
            'gps_radius_meters' => 50,
            'is_mandatory' => false,
            'max_attendance_points' => 10,
            'description' => fake()->optional()->sentence(),
            'responsible_user_id' => null,
            'is_recurring' => false,
            'recurrence_pattern' => null,
            'is_active' => true,
        ];
    }

    /**
     * Event without GPS coordinates (no radius check).
     */
    public function withoutGps(): static
    {
        return $this->state(fn (array $attributes) => [
            'gps_lat' => null,
            'gps_lng' => null,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\SchoolYear;
use App\Support\CurrentSchoolYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolYear>
 */
class SchoolYearFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = CurrentSchoolYear::inferredName();
        [$startYear] = array_pad(explode('-', $name), 2, (string) now()->year);
        $startYear = (int) $startYear;

        return [
            'parish_id' => Parish::factory(),
            'name' => $name,
            'starts_on' => sprintf('%d-08-01', $startYear),
            'ends_on' => sprintf('%d-07-31', $startYear + 1),
            'enrollment_opens_at' => now()->subMonth(),
            'enrollment_closes_at' => now()->addMonths(2),
            'is_current' => false,
            'is_active' => true,
        ];
    }

    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => true,
            'is_active' => true,
        ]);
    }

    public function closedWindow(): static
    {
        return $this->state(fn (array $attributes) => [
            'enrollment_opens_at' => now()->subMonths(4),
            'enrollment_closes_at' => now()->subDay(),
        ]);
    }

    public function openWindow(): static
    {
        return $this->state(fn (array $attributes) => [
            'enrollment_opens_at' => now()->subWeek(),
            'enrollment_closes_at' => now()->addMonths(2),
        ]);
    }
}

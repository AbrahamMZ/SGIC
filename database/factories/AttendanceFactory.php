<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $parish = Parish::factory();

        return [
            'event_id' => LiturgicalCalendar::factory(),
            'student_id' => Student::factory(),
            'enrollment_id' => null,
            'parish_id' => $parish,
            'attendance_status' => 'present',
            'check_in_time' => now(),
            'check_out_time' => null,
            'points_earned' => 10,
            'max_points' => 10,
            'recorded_by' => User::factory()->catequista(),
            'recorded_at' => now(),
            'gps_lat' => fake()->latitude(),
            'gps_lng' => fake()->longitude(),
            'device_id' => null,
            'is_verified' => true,
            'is_synced' => true,
            'sync_attempts' => 0,
            'is_active' => true,
        ];
    }
}

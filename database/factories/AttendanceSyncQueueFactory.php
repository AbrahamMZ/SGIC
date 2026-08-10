<?php

namespace Database\Factories;

use App\Models\AttendanceSyncQueue;
use App\Models\Parish;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceSyncQueue>
 */
class AttendanceSyncQueueFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'student_id' => 1,
            'event_id' => 1,
            'attendance_status' => 'present',
            'check_in_time' => now(),
            'points_earned' => 10,
            'max_points' => 10,
            'recorded_by' => User::factory()->catequista(),
            'gps_lat' => fake()->latitude(),
            'gps_lng' => fake()->longitude(),
            'device_id' => null,
            'local_created_at' => now(),
            'sync_status' => 'pending',
            'sync_attempts' => 0,
            'last_sync_attempt_at' => null,
            'sync_error' => null,
        ];
    }
}

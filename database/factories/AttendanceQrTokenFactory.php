<?php

namespace Database\Factories;

use App\Models\AttendanceQrToken;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<AttendanceQrToken>
 */
class AttendanceQrTokenFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'parish_id' => Parish::factory(),
            'issued_by' => User::factory(),
            'token_hash' => hash('sha256', Str::random(48)),
            'expires_at' => Carbon::now()->addMinutes(AttendanceQrToken::TTL_MINUTES),
            'used_at' => null,
        ];
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'expires_at' => Carbon::now()->subMinute(),
        ]);
    }

    public function used(): static
    {
        return $this->state(fn () => [
            'used_at' => Carbon::now(),
        ]);
    }
}

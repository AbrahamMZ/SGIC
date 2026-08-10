<?php

namespace Database\Factories;

use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\Parish;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $currentYear = (int) date('Y');
        $month = (int) date('n');
        $schoolYear = $month >= 8
            ? "{$currentYear}-".($currentYear + 1)
            : ($currentYear - 1)."-{$currentYear}";

        return [
            'student_id' => Student::factory(),
            'academic_level_id' => AcademicLevel::factory(),
            'parish_id' => Parish::factory(),
            'enrollment_date' => now()->toDateString(),
            'school_year' => $schoolYear,
            'status' => 'active',
            'observation' => null,
            'is_active' => true,
        ];
    }
}

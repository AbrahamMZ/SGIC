<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\MaintenancePayment;
use App\Models\Parish;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenancePayment>
 */
class MaintenancePaymentFactory extends Factory
{
    protected $model = MaintenancePayment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $month = (int) now()->month;
        $year = (int) now()->year;
        $dueDay = (int) config('finance.maintenance_due_day', 5);

        return [
            'parish_id' => Parish::factory(),
            'student_id' => Student::factory(),
            'enrollment_id' => Enrollment::factory(),
            'amount' => (float) config('finance.maintenance_amount', 10),
            'payment_month' => $month,
            'payment_year' => $year,
            'due_date' => sprintf('%04d-%02d-%02d', $year, $month, min($dueDay, 28)),
            'paid_date' => null,
            'status' => 'pending',
            'payment_method' => null,
            'transaction_id' => null,
            'waiver_reason' => null,
            'recorded_by' => null,
            'is_active' => true,
        ];
    }
}

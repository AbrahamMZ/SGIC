<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\Sacrament;
use App\Models\SacramentCertificate;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SacramentCertificate>
 */
class SacramentCertificateFactory extends Factory
{
    protected $model = SacramentCertificate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = (int) now()->format('Y');

        return [
            'sacrament_id' => Sacrament::factory(),
            'student_id' => Student::factory(),
            'parish_id' => Parish::factory(),
            'certificate_folio' => sprintf('COM-%d-%05d', $year, fake()->unique()->numberBetween(1, 99999)),
            'certificate_type' => 'primera_comunion',
            'issue_date' => now(),
            'pdf_path' => null,
            'verification_code' => SacramentCertificate::generateVerificationCode(),
            'issued_by' => User::factory()->admin(),
            'is_cancelled' => false,
            'is_active' => true,
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\FinancialConcept;
use Illuminate\Database\Seeder;

class FinancialConceptSeeder extends Seeder
{
    /**
     * Seed default global financial concepts (inscription $150, maintenance $10).
     */
    public function run(): void
    {
        $defaults = [
            [
                'parish_id' => null,
                'name' => 'Inscripción anual',
                'code' => 'INS001',
                'type' => 'income',
                'category' => 'inscription',
                'default_amount' => (float) config('finance.inscription_amount', 150),
                'requires_student' => true,
                'requires_receipt' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'parish_id' => null,
                'name' => 'Mantenimiento mensual',
                'code' => 'MNT001',
                'type' => 'income',
                'category' => 'maintenance',
                'default_amount' => (float) config('finance.maintenance_amount', 10),
                'requires_student' => true,
                'requires_receipt' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'parish_id' => null,
                'name' => 'Venta de cooperativa',
                'code' => 'VEN001',
                'type' => 'income',
                'category' => 'store',
                'default_amount' => null,
                'requires_student' => false,
                'requires_receipt' => true,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $concept) {
            FinancialConcept::query()->updateOrCreate(
                [
                    'parish_id' => $concept['parish_id'],
                    'code' => $concept['code'],
                ],
                $concept
            );
        }
    }
}

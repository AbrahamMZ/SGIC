<?php

namespace Database\Seeders;

use App\Models\EvaluationCategory;
use App\Models\Parish;
use Illuminate\Database\Seeder;

class EvaluationCategorySeeder extends Seeder
{
    /**
     * Default academic categories (weights sum to 100).
     * Doc attendance/mass weights are deferred; MVP uses classroom categories.
     *
     * @var array<int, array{name: string, weight: float, description: string}>
     */
    private array $defaults = [
        [
            'name' => 'Asistencia conceptual',
            'weight' => 20,
            'description' => 'Participación y asistencia a clases de catequesis.',
        ],
        [
            'name' => 'Tareas',
            'weight' => 20,
            'description' => 'Trabajos y tareas asignadas.',
        ],
        [
            'name' => 'Examen',
            'weight' => 40,
            'description' => 'Evaluaciones escritas u orales.',
        ],
        [
            'name' => 'Actitud',
            'weight' => 20,
            'description' => 'Actitud, comportamiento y disposición.',
        ],
    ];

    public function run(): void
    {
        foreach ($this->defaults as $category) {
            EvaluationCategory::query()->updateOrCreate(
                [
                    'parish_id' => null,
                    'name' => $category['name'],
                ],
                [
                    'weight' => $category['weight'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }

        // Optionally clone defaults per parish for parish-scoped overrides demo.
        Parish::query()->where('is_active', true)->limit(1)->get()->each(function (Parish $parish) {
            foreach ($this->defaults as $category) {
                EvaluationCategory::query()->updateOrCreate(
                    [
                        'parish_id' => $parish->id,
                        'name' => $category['name'],
                    ],
                    [
                        'weight' => $category['weight'],
                        'description' => $category['description'].' (parroquia)',
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}

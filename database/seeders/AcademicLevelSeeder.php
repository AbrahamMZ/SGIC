<?php

namespace Database\Seeders;

use App\Models\AcademicLevel;
use App\Models\Parish;
use Illuminate\Database\Seeder;

class AcademicLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener todas las parroquias
        $parishes = Parish::all();

        if ($parishes->isEmpty()) {
            $this->command->info('No hay parroquias. Ejecuta primero el ParishSeeder.');
            return;
        }

        // Niveles académicos estándar para catequesis
        $levels = [
            ['name' => 'Pre-Catequesis', 'code' => 'PRE', 'description' => 'Introducción a la fe católica', 'duration_years' => 1, 'min_age' => 5, 'max_age' => 6],
            ['name' => 'Primer Año', 'code' => 'A1', 'description' => 'Primer año de preparación sacramental', 'duration_years' => 1, 'min_age' => 7, 'max_age' => 8],
            ['name' => 'Segundo Año', 'code' => 'A2', 'description' => 'Segundo año de preparación sacramental', 'duration_years' => 1, 'min_age' => 8, 'max_age' => 9],
            ['name' => 'Tercer Año', 'code' => 'A3', 'description' => 'Tercer año - Preparación para Primera Comunión', 'duration_years' => 1, 'min_age' => 9, 'max_age' => 10],
            ['name' => 'Cuarto Año', 'code' => 'A4', 'description' => 'Cuarto año - Profundización en la fe', 'duration_years' => 1, 'min_age' => 10, 'max_age' => 11],
            ['name' => 'Quinto Año', 'code' => 'A5', 'description' => 'Quinto año - Preparación para Confirmación', 'duration_years' => 1, 'min_age' => 11, 'max_age' => 12],
            ['name' => 'Sexto Año', 'code' => 'A6', 'description' => 'Sexto año - Consolidación de la fe', 'duration_years' => 1, 'min_age' => 12, 'max_age' => 13],
            ['name' => 'Juventud', 'code' => 'JUV', 'description' => 'Grupo juvenil de formación continua', 'duration_years' => 3, 'min_age' => 13, 'max_age' => 17],
        ];

        // Crear niveles para cada parroquia
        foreach ($parishes as $parish) {
            foreach ($levels as $level) {
                AcademicLevel::firstOrCreate(
                    [
                        'parish_id' => $parish->id,
                        'level_code' => $level['code'],
                    ],
                    [
                        'level_name' => $level['name'],
                        'description' => $level['description'],
                        'duration_years' => $level['duration_years'],
                        'min_age' => $level['min_age'],
                        'max_age' => $level['max_age'],
                        'is_active' => true,
                    ]
                );
            }
        }

        // Crear niveles adicionales con factory si estamos en entorno local
        if (config('app.env') === 'local') {
            AcademicLevel::factory()->count(5)->create();
        }
    }
}

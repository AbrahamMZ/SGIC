<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\AcademicLevel;
use App\Models\Parish;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener todos los estudiantes, niveles académicos y parroquias
        $students = Student::all();
        $academicLevels = AcademicLevel::all();
        $parishes = Parish::all();

        if ($students->isEmpty()) {
            $this->command->info('No hay estudiantes. Ejecuta primero el StudentSeeder.');
            return;
        }

        if ($academicLevels->isEmpty()) {
            $this->command->info('No hay niveles académicos. Ejecuta primero el AcademicLevelSeeder.');
            return;
        }

        $currentYear = date('Y');
        $statuses = ['activo', 'completado', 'retirado', 'pendiente'];

        // Crear inscripciones para cada estudiante
        foreach ($students as $student) {
            // Determinar nivel académico basado en la edad del estudiante
            $age = $student->age ?? 8;
            
            $appropriateLevel = $academicLevels->first(function ($level) use ($age) {
                return $age >= $level->min_age && $age <= $level->max_age;
            });

            if (!$appropriateLevel) {
                $appropriateLevel = $academicLevels->first();
            }

            // Crear inscripción para el año escolar actual
            Enrollment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'school_year' => $currentYear,
                ],
                [
                    'academic_level_id' => $appropriateLevel->id,
                    'parish_id' => $student->parish_id ?? $parishes->first()->id,
                    'enrollment_date' => fake()->dateTimeBetween('-6 months', 'now'),
                    'status' => $student->is_active ? 'activo' : 'retirado',
                    'observation' => fake()->optional(0.2)->sentence(),
                    'is_active' => $student->is_active,
                ]
            );

            // Crear inscripciones históricas aleatorias (para algunos estudiantes)
            if (fake()->boolean(40)) {
                $previousYear = $currentYear - 1;
                Enrollment::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'school_year' => $previousYear,
                    ],
                    [
                        'academic_level_id' => $academicLevels->random()->id,
                        'parish_id' => $student->parish_id ?? $parishes->first()->id,
                        'enrollment_date' => fake()->dateTimeBetween('-18 months', '-12 months'),
                        'status' => 'completado',
                        'observation' => 'Año anterior completado',
                        'is_active' => false,
                    ]
                );
            }
        }

        // Crear inscripciones adicionales con factory si estamos en entorno local
        if (config('app.env') === 'local') {
            Enrollment::factory()->count(15)->create();
        }
    }
}

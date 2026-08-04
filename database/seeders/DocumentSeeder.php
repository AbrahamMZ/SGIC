<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener todos los estudiantes
        $students = Student::all();

        if ($students->isEmpty()) {
            $this->command->info('No hay estudiantes. Ejecuta primero el StudentSeeder.');
            return;
        }

        // Crear documentos para cada estudiante
        foreach ($students as $student) {
            // Documento de Bautismo (obligatorio si está bautizado)
            if ($student->is_baptized) {
                Document::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'document_type' => 'Bautismo',
                    ],
                    [
                        'document_number' => $student->baptism_certificate_number ?? fake()->numerify('BAUT-########'),
                        'issue_date' => $student->baptism_date ?? fake()->dateTimeBetween('-10 years', '-5 years'),
                        'expiry_date' => null, // Los documentos de bautismo no expiran
                        'issuing_entity' => $student->baptism_parish ?? 'Parroquia de Origen',
                        'file_path' => null,
                        'observation' => 'Certificado de Bautismo',
                        'is_valid' => true,
                        'is_active' => true,
                    ]
                );
            }

            // Documento de Primera Comunión (si aplica)
            if ($student->first_communion_date) {
                Document::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'document_type' => 'Primera Comunión',
                    ],
                    [
                        'document_number' => fake()->numerify('PC-########'),
                        'issue_date' => $student->first_communion_date,
                        'expiry_date' => null,
                        'issuing_entity' => fake()->company() . ' Parish',
                        'file_path' => null,
                        'observation' => 'Certificado de Primera Comunión',
                        'is_valid' => true,
                        'is_active' => true,
                    ]
                );
            }

            // Documento de Confirmación (si aplica)
            if ($student->confirmation_date) {
                Document::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'document_type' => 'Confirmación',
                    ],
                    [
                        'document_number' => fake()->numerify('CONF-########'),
                        'issue_date' => $student->confirmation_date,
                        'expiry_date' => null,
                        'issuing_entity' => fake()->company() . ' Parish',
                        'file_path' => null,
                        'observation' => 'Certificado de Confirmación',
                        'is_valid' => true,
                        'is_active' => true,
                    ]
                );
            }

            // Documentos adicionales aleatorios
            if (fake()->boolean(30)) {
                Document::create([
                    'student_id' => $student->id,
                    'document_type' => fake()->randomElement(['Identidad', 'Salida de Parroquia', 'Constancia de Estudios']),
                    'document_number' => fake()->numerify('DOC-########'),
                    'issue_date' => fake()->dateTimeBetween('-2 years', 'now'),
                    'expiry_date' => fake()->optional(0.5)->dateTimeBetween('+6 months', '+2 years'),
                    'issuing_entity' => fake()->company(),
                    'file_path' => null,
                    'observation' => fake()->optional()->sentence(),
                    'is_valid' => true,
                    'is_active' => true,
                ]);
            }
        }

        // Crear documentos adicionales con factory si estamos en entorno local
        if (config('app.env') === 'local') {
            Document::factory()->count(10)->create();
        }
    }
}

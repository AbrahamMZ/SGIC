<?php

namespace Database\Seeders;

use App\Models\FamilyContact;
use App\Models\Student;
use Illuminate\Database\Seeder;

class FamilyContactSeeder extends Seeder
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

        // Crear contactos familiares para cada estudiante
        foreach ($students as $student) {
            // Contacto primario (Padre o Madre)
            FamilyContact::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'relationship_type' => 'Padre',
                    'phone' => fake()->phoneNumber(),
                ],
                [
                    'first_name' => fake()->firstNameMale(),
                    'last_name' => fake()->lastName(),
                    'phone' => fake()->phoneNumber(),
                    'email' => fake()->safeEmail(),
                    'address' => $student->address,
                    'occupation' => fake()->jobTitle(),
                    'is_emergency_contact' => true,
                    'is_primary_contact' => true,
                    'is_active' => true,
                ]
            );

            // Contacto secundario (Madre)
            FamilyContact::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'relationship_type' => 'Madre',
                    'phone' => fake()->phoneNumber(),
                ],
                [
                    'first_name' => fake()->firstNameFemale(),
                    'last_name' => fake()->lastName(),
                    'phone' => fake()->phoneNumber(),
                    'email' => fake()->safeEmail(),
                    'address' => $student->address,
                    'occupation' => fake()->jobTitle(),
                    'is_emergency_contact' => false,
                    'is_primary_contact' => false,
                    'is_active' => true,
                ]
            );

            // Contacto de emergencia adicional (Abuelo/a o Tío/a) - opcional
            if (fake()->boolean(40)) {
                FamilyContact::create([
                    'student_id' => $student->id,
                    'relationship_type' => fake()->randomElement(['Abuelo', 'Abuela', 'Tío', 'Tía']),
                    'first_name' => fake()->firstName(),
                    'last_name' => fake()->lastName(),
                    'phone' => fake()->phoneNumber(),
                    'email' => fake()->safeEmail(),
                    'address' => fake()->address(),
                    'occupation' => fake()->jobTitle(),
                    'is_emergency_contact' => true,
                    'is_primary_contact' => false,
                    'is_active' => true,
                ]);
            }
        }

        // Crear contactos adicionales con factory si estamos en entorno local
        if (config('app.env') === 'local') {
            FamilyContact::factory()->count(10)->create();
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener la primera parroquia para asignar estudiantes
        $parishId = \App\Models\Parish::first()?->id ?? 1;

        // Crear algunos estudiantes específicos con datos realistas
        $students = [
            [
                'first_name' => 'Sofía',
                'last_name' => 'García',
                'second_last_name' => 'Martínez',
                'date_of_birth' => '2016-05-15',
                'gender' => 'F',
                'address' => 'Calle Los Pinos #45, Centro',
                'phone' => '+1-555-1001',
                'email' => null,
                'baptism_certificate_number' => 'BAP-2016-00123',
                'baptism_date' => '2016-08-20',
                'baptism_parish' => 'San José Obrero',
                'first_communion_date' => null,
                'confirmation_date' => null,
                'is_baptized' => true,
                'is_active' => true,
            ],
            [
                'first_name' => 'Mateo',
                'last_name' => 'Rodríguez',
                'second_last_name' => 'López',
                'date_of_birth' => '2015-09-22',
                'gender' => 'M',
                'address' => 'Avenida Central #789, Zona Norte',
                'phone' => '+1-555-1002',
                'email' => null,
                'baptism_certificate_number' => 'BAP-2015-00456',
                'baptism_date' => '2015-12-10',
                'baptism_parish' => 'Santa María Madre de Dios',
                'first_communion_date' => '2023-06-15',
                'confirmation_date' => null,
                'is_baptized' => true,
                'is_active' => true,
            ],
            [
                'first_name' => 'Valentina',
                'last_name' => 'Hernández',
                'second_last_name' => 'Pérez',
                'date_of_birth' => '2014-03-08',
                'gender' => 'F',
                'address' => 'Calle del Sol #123, Barrio Nuevo',
                'phone' => '+1-555-1003',
                'email' => null,
                'baptism_certificate_number' => 'BAP-2014-00789',
                'baptism_date' => '2014-06-25',
                'baptism_parish' => 'San Pedro Apóstol',
                'first_communion_date' => '2022-05-20',
                'confirmation_date' => '2024-11-30',
                'is_baptized' => true,
                'is_active' => true,
            ],
            [
                'first_name' => 'Lucas',
                'last_name' => 'Sánchez',
                'second_last_name' => 'González',
                'date_of_birth' => '2017-11-30',
                'gender' => 'M',
                'address' => 'Boulevard Las Palmas #567, Costa Verde',
                'phone' => '+1-555-1004',
                'email' => null,
                'baptism_certificate_number' => 'BAP-2018-00234',
                'baptism_date' => '2018-02-15',
                'baptism_parish' => 'Nuestra Señora de Guadalupe',
                'first_communion_date' => null,
                'confirmation_date' => null,
                'is_baptized' => true,
                'is_active' => true,
            ],
            [
                'first_name' => 'Emma',
                'last_name' => 'Díaz',
                'second_last_name' => null,
                'date_of_birth' => '2013-07-14',
                'gender' => 'F',
                'address' => 'Plaza Mayor #890, Ciudad Vieja',
                'phone' => '+1-555-1005',
                'email' => null,
                'baptism_certificate_number' => 'BAP-2013-00567',
                'baptism_date' => '2013-10-05',
                'baptism_parish' => 'Sagrado Corazón de Jesús',
                'first_communion_date' => '2021-06-10',
                'confirmation_date' => '2024-06-15',
                'is_baptized' => true,
                'is_active' => false,
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(
                ['baptism_certificate_number' => $student['baptism_certificate_number']],
                array_merge($student, ['parish_id' => $parishId])
            );
        }

        // Crear estudiantes adicionales con factory si estamos en entorno local
        if (config('app.env') === 'local') {
            Student::factory()->count(20)->create(['parish_id' => $parishId]);
        }
    }
}

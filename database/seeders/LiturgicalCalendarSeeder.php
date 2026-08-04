<?php

namespace Database\Seeders;

use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\User;
use Illuminate\Database\Seeder;

class LiturgicalCalendarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener todas las parroquias y usuarios
        $parishes = Parish::all();
        $users = User::all();

        if ($parishes->isEmpty()) {
            $this->command->info('No hay parroquias. Ejecuta primero el ParishSeeder.');
            return;
        }

        // Eventos litúrgicos y actividades típicas
        $events = [
            ['name' => 'Misa Dominical', 'type' => 'Misa', 'recurring' => true, 'pattern' => 'weekly'],
            ['name' => 'Catequesis Primer Año', 'type' => 'Catequesis', 'recurring' => true, 'pattern' => 'weekly'],
            ['name' => 'Catequesis Segundo Año', 'type' => 'Catequesis', 'recurring' => true, 'pattern' => 'weekly'],
            ['name' => 'Catequesis Tercer Año', 'type' => 'Catequesis', 'recurring' => true, 'pattern' => 'weekly'],
            ['name' => 'Adoración al Santísimo', 'type' => 'Adoración', 'recurring' => true, 'pattern' => 'weekly'],
            ['name' => 'Reunión de Catequistas', 'type' => 'Reunión', 'recurring' => true, 'pattern' => 'monthly'],
            ['name' => 'Retiro de Primera Comunión', 'type' => 'Retiro', 'recurring' => false, 'pattern' => null],
            ['name' => 'Retiro de Confirmación', 'type' => 'Retiro', 'recurring' => false, 'pattern' => null],
            ['name' => 'Procesión del Corpus Christi', 'type' => 'Procesión', 'recurring' => true, 'pattern' => 'yearly'],
            ['name' => 'Celebración de Navidad', 'type' => 'Celebración', 'recurring' => true, 'pattern' => 'yearly'],
            ['name' => 'Vía Crucis', 'type' => 'Celebración', 'recurring' => true, 'pattern' => 'weekly'],
            ['name' => 'Bautizos', 'type' => 'Celebración', 'recurring' => true, 'pattern' => 'monthly'],
        ];

        $locations = ['Iglesia Principal', 'Salón Parroquial', 'Capilla del Sagrario', 'Auditorio', 'Patio Central'];

        // Crear eventos para cada parroquia
        foreach ($parishes as $parish) {
            foreach ($events as $event) {
                $responsibleUser = $users->where('role', 'catequista')->random() ?? $users->first();

                LiturgicalCalendar::firstOrCreate(
                    [
                        'parish_id' => $parish->id,
                        'event_name' => $event['name'],
                        'event_type' => $event['type'],
                    ],
                    [
                        'event_date' => fake()->dateTimeBetween('+1 day', '+3 months'),
                        'start_time' => fake()->randomElement(['09:00', '10:00', '15:00', '16:00', '18:00', '19:00']),
                        'end_time' => fake()->randomElement(['10:00', '11:00', '16:00', '17:00', '19:00', '20:00']),
                        'location' => fake()->randomElement($locations),
                        'description' => fake()->sentence(),
                        'responsible_user_id' => $responsibleUser?->id,
                        'is_recurring' => $event['recurring'],
                        'recurrence_pattern' => $event['pattern'],
                        'is_active' => true,
                    ]
                );
            }

            // Crear algunos eventos únicos adicionales
            for ($i = 0; $i < 3; $i++) {
                LiturgicalCalendar::create([
                    'parish_id' => $parish->id,
                    'event_name' => fake()->sentence(3),
                    'event_type' => fake()->randomElement(['Misa', 'Catequesis', 'Reunión', 'Retiro', 'Celebración']),
                    'event_date' => fake()->dateTimeBetween('+1 month', '+6 months'),
                    'start_time' => fake()->time('H:i'),
                    'end_time' => fake()->time('H:i'),
                    'location' => fake()->randomElement($locations),
                    'description' => fake()->paragraph(),
                    'responsible_user_id' => $users->random()?->id,
                    'is_recurring' => false,
                    'recurrence_pattern' => null,
                    'is_active' => true,
                ]);
            }
        }

        // Crear eventos adicionales con factory si estamos en entorno local
        if (config('app.env') === 'local') {
            LiturgicalCalendar::factory()->count(10)->create();
        }
    }
}

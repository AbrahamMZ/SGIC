<?php

namespace Database\Seeders;

use App\Models\Parish;
use Illuminate\Database\Seeder;

class ParishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear parroquias demo
        $parishes = [
            [
                'name' => 'San José Obrero',
                'address' => 'Calle Principal #123, Centro',
                'phone' => '+1-555-0101',
                'email' => 'contacto@sanjoseobrero.org',
                'archdiocese' => 'Archidiócesis de San Juan',
                'is_active' => true,
            ],
            [
                'name' => 'Santa María Madre de Dios',
                'address' => 'Avenida Las Flores #456, Zona Norte',
                'phone' => '+1-555-0102',
                'email' => 'info@santamariamadrededios.org',
                'archdiocese' => 'Archidiócesis de San Juan',
                'is_active' => true,
            ],
            [
                'name' => 'San Pedro Apóstol',
                'address' => 'Calle del Mar #789, Costa Verde',
                'phone' => '+1-555-0103',
                'email' => 'parroquia@sanpedroapostol.org',
                'archdiocese' => 'Archidiócesis de San Juan',
                'is_active' => true,
            ],
            [
                'name' => 'Nuestra Señora de Guadalupe',
                'address' => 'Boulevard Esperanza #321, Barrio Nuevo',
                'phone' => '+1-555-0104',
                'email' => 'contacto@guadalupana.org',
                'archdiocese' => 'Archidiócesis de San Juan',
                'is_active' => true,
            ],
            [
                'name' => 'Sagrado Corazón de Jesús',
                'address' => 'Plaza Central #555, Ciudad Vieja',
                'phone' => '+1-555-0105',
                'email' => 'sagrado.corazon@parroquia.org',
                'archdiocese' => 'Archidiócesis de San Juan',
                'is_active' => false,
            ],
        ];

        foreach ($parishes as $parish) {
            Parish::firstOrCreate(['email' => $parish['email']], $parish);
        }

        // Crear parroquias adicionales con factory si se necesitan más
        if (config('app.env') === 'local') {
            Parish::factory()->count(5)->create();
        }
    }
}

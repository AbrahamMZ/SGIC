<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener la primera parroquia para asignar usuarios
        $parishId = \App\Models\Parish::first()?->id ?? 1;

        // Crear usuario administrador por defecto
        User::firstOrCreate(
            ['email' => 'admin@sigc.local'],
            [
                'parish_id' => $parishId,
                'name' => 'Administrador',
                'last_name' => 'del Sistema',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Crear usuario secretario (ahora compatible con la columna role como STRING)
        User::firstOrCreate(
            ['email' => 'secretario@sigc.local'],
            [
                'parish_id' => $parishId,
                'name' => 'María',
                'last_name' => 'González',
                'password' => Hash::make('secretario123'),
                'role' => 'secretario',  // Valor ahora válido sin restricciones ENUM
                'is_active' => true,
            ]
        );

        // Crear catequistas demo
        $catequists = [
            ['name' => 'Juan', 'last_name' => 'Pérez', 'email' => 'juan.perez@sigc.local'],
            ['name' => 'Ana', 'last_name' => 'Martínez', 'email' => 'ana.martinez@sigc.local'],
            ['name' => 'Carlos', 'last_name' => 'Rodríguez', 'email' => 'carlos.rodriguez@sigc.local'],
            ['name' => 'Laura', 'last_name' => 'Sánchez', 'email' => 'laura.sanchez@sigc.local'],
            ['name' => 'Pedro', 'last_name' => 'López', 'email' => 'pedro.lopez@sigc.local'],
        ];

        foreach ($catequists as $catequist) {
            User::firstOrCreate(
                ['email' => $catequist['email']],
                [
                    'parish_id' => $parishId,
                    'name' => $catequist['name'],
                    'last_name' => $catequist['last_name'],
                    'password' => Hash::make('catequista123'),
                    'role' => 'catequista',
                    'is_active' => true,
                ]
            );
        }

        // Roles permitidos en esta iteración (columna string `role`, sin tabla de permissions):
        // admin, secretario, catequista, tesorera, padre
        User::firstOrCreate(
            ['email' => 'tesorera@sigc.local'],
            [
                'parish_id' => $parishId,
                'name' => 'Rosa',
                'last_name' => 'Herrera',
                'password' => Hash::make('tesorera123'),
                'role' => 'tesorera',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'padre@sigc.local'],
            [
                'parish_id' => $parishId,
                'name' => 'Miguel',
                'last_name' => 'Ortega',
                'password' => Hash::make('padre123'),
                'role' => 'padre',
                'is_active' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Iniciando el proceso de seeding...');

        // Orden de ejecución importante debido a las relaciones foráneas
        $this->call([
            ParishSeeder::class,
            UserSeeder::class,
            AcademicLevelSeeder::class,
            StudentSeeder::class,
            FamilyContactSeeder::class,
            DocumentSeeder::class,
            EnrollmentSeeder::class,
            LiturgicalCalendarSeeder::class,
            EvaluationCategorySeeder::class,
            FinancialConceptSeeder::class,
        ]);

        $this->command->info('✅ ¡Seed completado exitosamente!');
        $this->command->info('📊 Resumen de datos creados:');
        $this->command->info('  - Parroquias: ' . \App\Models\Parish::count());
        $this->command->info('  - Usuarios: ' . \App\Models\User::count());
        $this->command->info('  - Niveles Académicos: ' . \App\Models\AcademicLevel::count());
        $this->command->info('  - Estudiantes: ' . \App\Models\Student::count());
        $this->command->info('  - Contactos Familiares: ' . \App\Models\FamilyContact::count());
        $this->command->info('  - Documentos: ' . \App\Models\Document::count());
        $this->command->info('  - Inscripciones: ' . \App\Models\Enrollment::count());
        $this->command->info('  - Eventos del Calendario Litúrgico: ' . \App\Models\LiturgicalCalendar::count());
        $this->command->info('  - Categorías de evaluación: ' . \App\Models\EvaluationCategory::count());
        
        $this->command->info('');
        $this->command->info('🔐 Credenciales de acceso por defecto:');
        $this->command->info('  Admin: admin@sigc.local / admin123');
        $this->command->info('  Secretario: secretario@sigc.local / secretario123');
        $this->command->info('  Catequista: juan.perez@sigc.local / catequista123');
    }
}

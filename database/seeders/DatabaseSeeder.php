<?php

namespace Database\Seeders;

use App\Models\AcademicLevel;
use App\Models\Document;
use App\Models\Enrollment;
use App\Models\EvaluationCategory;
use App\Models\FamilyContact;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\Student;
use App\Models\User;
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
            PermissionSeeder::class,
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
        $this->command->info('  - Parroquias: '.Parish::count());
        $this->command->info('  - Usuarios: '.User::count());
        $this->command->info('  - Niveles Académicos: '.AcademicLevel::count());
        $this->command->info('  - Estudiantes: '.Student::count());
        $this->command->info('  - Contactos Familiares: '.FamilyContact::count());
        $this->command->info('  - Documentos: '.Document::count());
        $this->command->info('  - Inscripciones: '.Enrollment::count());
        $this->command->info('  - Eventos del Calendario Litúrgico: '.LiturgicalCalendar::count());
        $this->command->info('  - Categorías de evaluación: '.EvaluationCategory::count());

        $this->command->info('');
        $this->command->info('🔐 Credenciales de acceso por defecto:');
        $this->command->info('  Admin: admin@sigc.local / admin123');
        $this->command->info('  Secretario: secretario@sigc.local / secretario123');
        $this->command->info('  Catequista: juan.perez@sigc.local / catequista123');
    }
}

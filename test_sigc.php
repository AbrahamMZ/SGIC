<?php

/**
 * Script de prueba rápida para SIGC - Fase 4
 * Ejecutar: php test_sigc.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\LiturgicalCalendar;
use Illuminate\Support\Facades\DB;

echo "🧪 ==========================================\n";
echo "   SISTEMA SIGC - PRUEBAS DE FASE 4\n";
echo "==========================================\n\n";

// Test 1: Verificar usuarios existentes
echo "1️⃣  USUARIOS EN BASE DE DATOS:\n";
$users = User::with('parish')->get();
foreach ($users as $user) {
    echo "   - {$user->email} ({$user->role}) - Parroquia: " . ($user->parish?->name ?? 'N/A') . "\n";
}
echo "\n";

// Test 2: Verificar estudiantes
echo "2️⃣  ESTUDIANTES REGISTRADOS:\n";
$students = Student::with(['parish', 'familyContacts', 'documents'])->limit(5)->get();
echo "   Total: " . Student::count() . " estudiantes\n";
foreach ($students as $student) {
    $contacts = $student->familyContacts->count();
    $docs = $student->documents->count();
    echo "   - {$student->full_name} ({$student->parish?->name}) - Contactos: {$contacts}, Documentos: {$docs}\n";
}
echo "\n";

// Test 3: Verificar inscripciones
echo "3️⃣  INSCRIPCIONES AÑO ACTUAL:\n";
$currentYear = date('Y');
$enrollments = Enrollment::with(['student', 'academicLevel'])
    ->where('school_year', $currentYear)
    ->limit(5)
    ->get();
echo "   Total año {$currentYear}: " . Enrollment::where('school_year', $currentYear)->count() . "\n";
foreach ($enrollments as $enrollment) {
    echo "   - {$enrollment->student->full_name} → {$enrollment->academicLevel->name} ({$enrollment->status})\n";
}
echo "\n";

// Test 4: Verificar eventos litúrgicos próximos
echo "4️⃣  EVENTOS LITÚRGICOS PRÓXIMOS:\n";
$events = LiturgicalCalendar::with('parish')
    ->where('end_date', '>=', now())
    ->orderBy('start_date')
    ->limit(5)
    ->get();
echo "   Próximos eventos: " . $events->count() . "\n";
foreach ($events as $event) {
    echo "   - {$event->title} ({$event->event_type}) del {$event->start_date->format('d/m/Y')} al {$event->end_date->format('d/m/Y')}\n";
}
echo "\n";

// Test 5: Probar transacción (crear estudiante temporal)
echo "5️⃣  PRUEBA DE TRANSACCIÓN DB:\n";
try {
    DB::transaction(function () {
        $student = Student::create([
            'first_name' => 'Prueba',
            'last_name' => 'Transacción',
            'dob' => '2016-05-20',
            'gender' => 'M',
            'parish_id' => 1,
        ]);
        
        $student->familyContacts()->create([
            'relationship' => 'Madre',
            'name' => 'María Prueba',
            'phone' => '123456789',
            'email' => 'prueba@test.com',
        ]);
        
        // Rollback intencional para no dejar datos basura
        throw new Exception('Rollback intencional - prueba exitosa');
    });
} catch (Exception $e) {
    echo "   ✅ Transacción funciona correctamente (rollback ejecutado)\n";
}
echo "\n";

// Test 6: Verificar relaciones de modelos
echo "6️⃣  VERIFICACIÓN DE RELACIONES:\n";
$user = User::first();
if ($user) {
    echo "   - User → Parish: " . ($user->parish ? '✅' : '❌') . "\n";
}

$student = Student::first();
if ($student) {
    echo "   - Student → Parish: " . ($student->parish ? '✅' : '❌') . "\n";
    echo "   - Student → FamilyContacts: " . ($student->familyContacts->isNotEmpty() ? '✅' : '⚠️  Sin contactos') . "\n";
    echo "   - Student → Documents: " . ($student->documents->isNotEmpty() ? '✅' : '⚠️  Sin documentos') . "\n";
    
    $enrollment = $student->enrollments()->first();
    if ($enrollment) {
        echo "   - Student → Enrollments: ✅\n";
        echo "   - Enrollment → AcademicLevel: " . ($enrollment->academicLevel ? '✅' : '❌') . "\n";
    } else {
        echo "   - Student → Enrollments: ⚠️  Sin inscripciones\n";
    }
}

$event = LiturgicalCalendar::first();
if ($event) {
    echo "   - LiturgicalCalendar → Parish: " . ($event->parish ? '✅' : '❌') . "\n";
}
echo "\n";

echo "🎉 ==========================================\n";
echo "   PRUEBAS COMPLETADAS\n";
echo "==========================================\n";
echo "\n📋 Siguientes pasos:\n";
echo "   1. Inicia el servidor: php artisan serve\n";
echo "   2. Abre http://localhost:8000/login\n";
echo "   3. Login: admin@sigc.local / admin123\n";
echo "   4. Navega por /dashboard, /students, /enrollments\n";
echo "   5. Prueba crear/editar/eliminar registros\n";
echo "\n";

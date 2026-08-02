## SEEDERS\_GUIDE.md \- GUÍA DE SEEDERS \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe la guía completa de seeders de Laravel para el Sistema Integral de Gestión Catequística SIGC. Define la estructura, convenciones, orden de ejecución, ejemplos de código y mejores prácticas para poblar la base de datos con datos iniciales, datos de configuración y datos de prueba. Sirve como referencia para desarrolladores que implementarán los seeders asegurando consistencia entre ambientes de desarrollo, staging y producción, y garantizando que cada parroquia nueva tenga la configuración base necesaria para operar inmediatamente.

## ESTRUCTURA DE CARPETAS DE SEEDERS

Los seeders se organizan en la carpeta database/seeders del proyecto Laravel siguiendo estructura modular por dominio de negocio. El seeder principal DatabaseSeeder.php coordina la ejecución de todos los seeders secundarios llamándolos en orden específico. Los seeders base que no dependen de otros datos se colocan primero incluyendo ParishSeeder para crear parroquias iniciales y UserSeeder para crear usuarios administrativos. Los seeders de configuración se ejecutan después incluyendo AcademicLevelSeeder para crear niveles académicos base y FinancialConceptSeeder para crear conceptos financieros default. Los seeders de datos de prueba se ejecutan al final incluyendo StudentSeeder para crear estudiantes de prueba, AttendanceSeeder para crear asistencias de prueba, y EvaluationSeeder para crear evaluaciones de prueba. Cada seeder secundario se coloca en subcarpeta dentro de database/seeders organizada por módulo incluyendo subcarpeta Auth para UserSeeder, subcarpeta Parishes para ParishSeeder, subcarpeta Students para StudentSeeder y FamilyContactSeeder, subcarpeta Academic para AcademicLevelSeeder y EnrollmentSeeder, subcarpeta Calendar para LiturgicalCalendarSeeder y AttendanceSeeder, subcarpeta Evaluations para EvaluationSeeder y ComplianceSeeder, subcarpeta Sacraments para SacramentSeeder, subcarpeta Finance para FinancialConceptSeeder, TransactionSeeder e InventorySeeder, subcarpeta Audit para AuditLogSeeder.

## CONVENCIONES DE NOMENCLATURA

Los nombres de clases de seeders siguen formato PascalCase descriptivo indicando entidad que poblan (ParishSeeder, UserSeeder, StudentSeeder, AcademicLevelSeeder). Los nombres de archivos coinciden exactamente con nombres de clases seguidos de Seeder.php (ParishSeeder.php, UserSeeder.php). Los métodos dentro de seeders usan verbos de acción descriptivos (createParishes, createUsers, createStudents). Las variables usan camelCase descriptivo (parishData, userData, studentData). Las constantes de configuración se definen en mayúsculas con guiones bajos (DEFAULT\_PASSWORD, INITIAL\_BALANCE). Los nombres de seeders deben ser únicos en todo el proyecto para prevenir conflictos de clases. Los seeders de producción se diferencian de seeders de desarrollo mediante chequeo de ambiente (app()-\>environment()).

## ORDEN DE EJECUCIÓN DE SEEDERS

Los seeders se ejecutan en orden ascendente de dependencias garantizando que datos padre existan antes de crear datos hijo con foreign keys. El orden recomendado inicia con DatabaseSeeder como coordinador principal. Continúa con ParishSeeder creando parroquías base sin dependencias externas. Continúa con UserSeeder creando usuarios administrativos que dependen de parishes mediante parish\_id. Continúa con AcademicLevelSeeder creando 10 niveles académicos (0-9) que dependen de parishes mediante parish\_id. Continúa con FinancialConceptSeeder creando conceptos de ingresos y gastos que dependen de parishes mediante parish\_id. Continúa con InventorySeeder creando productos iniciales de cooperativa que dependen de parishes mediante parish\_id. Continúa con LiturgicalCalendarSeeder creando eventos base del año que dependen de parishes y users mediante foreign keys. Continúa con StudentSeeder creando estudiantes de prueba que dependen de parishes mediante parish\_id. Continúa con FamilyContactSeeder creando contactos familiares que dependen de students mediante student\_id. Continúa con EnrollmentSeeder creando inscripciones que dependen de students y academic\_levels mediante foreign keys compuestos. Continúa con AttendanceSeeder creando asistencias de prueba que dependen de liturgical\_calendar, students y users mediante foreign keys múltiples. Continúa con EvaluationSeeder creando evaluaciones de prueba que dependen de enrollments y users mediante foreign keys. Continúa con ComplianceSeeder calculando cumplimiento que depende de students, parishes, enrollments y users mediante foreign keys múltiples. Continúa con SacramentSeeder creando sacramentos de prueba que dependen de students y parishes mediante foreign keys con restrict delete. Continúa con TransactionSeeder creando transacciones de prueba que dependen de parishes, financial\_concepts, students y users mediante foreign keys múltiples. Continúa con AuditLogSeeder creando logs de auditoría de prueba que dependen de parishes y users mediante foreign keys con set null. Continúa con DocumentSeeder creando documentos de prueba que dependen de students y users mediante foreign keys. Los seeders de producción solo ejecutan ParishSeeder, UserSeeder, AcademicLevelSeeder y FinancialConceptSeeder omitiendo datos de prueba.

## EJEMPLO DE DATABASESEEDER PRINCIPAL

\<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;

class DatabaseSeeder extends Seeder

{

    public function run(): void

    {

        if (app()-\>environment('production')) {

            $this-\>call(\[

                ParishSeeder::class,

                UserSeeder::class,

                AcademicLevelSeeder::class,

                FinancialConceptSeeder::class,

            \]);

        } else {

            $this-\>call(\[

                ParishSeeder::class,

                UserSeeder::class,

                AcademicLevelSeeder::class,

                FinancialConceptSeeder::class,

                InventorySeeder::class,

                LiturgicalCalendarSeeder::class,

                StudentSeeder::class,

                FamilyContactSeeder::class,

                EnrollmentSeeder::class,

                AttendanceSeeder::class,

                EvaluationSeeder::class,

                ComplianceSeeder::class,

                SacramentSeeder::class,

                TransactionSeeder::class,

                AuditLogSeeder::class,

                DocumentSeeder::class,

            \]);

        }

    }

}

## EJEMPLO DE PARISHSEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\Parish;

use Illuminate\\Database\\Seeder;

use Illuminate\\Support\\Str;

class ParishSeeder extends Seeder

{

    public function run(): void

    {

        $parishes \= \[

            \[

                'name' \=\> 'Parroquia San José',

                'code' \=\> 'PAR001',

                'address' \=\> 'Calle Principal 123, Colonia Centro',

                'phone' \=\> '555-1234',

                'email' \=\> 'contacto@parroquiasanjose.mx',

                'is\_active' \=\> true,

            \],

            \[

                'name' \=\> 'Parroquia Santa María',

                'code' \=\> 'PAR002',

                'address' \=\> 'Avenida Reforma 456, Colonia Guadalupe',

                'phone' \=\> '555-5678',

                'email' \=\> 'contacto@parroquiasantamaria.mx',

                'is\_active' \=\> true,

            \],

            \[

                'name' \=\> 'Parroquia Sagrado Corazón',

                'code' \=\> 'PAR003',

                'address' \=\> 'Boulevard Juárez 789, Colonia Centro',

                'phone' \=\> '555-9012',

                'email' \=\> 'contacto@parroquiasagrado.mx',

                'is\_active' \=\> true,

            \],

        \];

        foreach ($parishes as $parishData) {

            Parish::firstOrCreate(

                \['code' \=\> $parishData\['code'\]\],

                $parishData

            );

        }

        $this-\>command-\>info('Parroquias creadas exitosamente: ' . Parish::count());

    }

}

## EJEMPLO DE USERSEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\User;

use App\\Models\\Parish;

use Illuminate\\Database\\Seeder;

use Illuminate\\Support\\Facades\\Hash;

class UserSeeder extends Seeder

{

    public function run(): void

    {

        $defaultPassword \= Hash::make('Catequesis2026\!');

        $users \= \[

            \[

                'name' \=\> 'Administrador Principal',

                'email' \=\> 'superadmin@sigc.mx',

                'password' \=\> $defaultPassword,

                'role' \=\> 'super\_admin',

                'parish\_id' \=\> null,

                'phone' \=\> '555-0001',

                'is\_active' \=\> true,

            \],

            \[

                'name' \=\> 'Administrador Diocesano',

                'email' \=\> 'diocesis@sigc.mx',

                'password' \=\> $defaultPassword,

                'role' \=\> 'diocesan\_admin',

                'parish\_id' \=\> null,

                'phone' \=\> '555-0002',

                'is\_active' \=\> true,

            \],

        \];

        foreach ($users as $userData) {

            User::firstOrCreate(

                \['email' \=\> $userData\['email'\]\],

                $userData

            );

        }

        $parishes \= Parish::where('is\_active', true)-\>get();

        foreach ($parishes as $parish) {

            $parishUsers \= \[

                \[

                    'name' \=\> 'Párroco ' . $parish-\>name,

                    'email' \=\> 'parroco.' . Str::slug($parish-\>code) . '@sigc.mx',

                    'password' \=\> $defaultPassword,

                    'role' \=\> 'parish\_admin',

                    'parish\_id' \=\> $parish-\>id,

                    'phone' \=\> '555-' . str\_pad($parish-\>id, 4, '0', STR\_PAD\_LEFT),

                    'is\_active' \=\> true,

                \],

                \[

                    'name' \=\> 'Tesorera ' . $parish-\>name,

                    'email' \=\> 'tesorera.' . Str::slug($parish-\>code) . '@sigc.mx',

                    'password' \=\> $defaultPassword,

                    'role' \=\> 'treasurer',

                    'parish\_id' \=\> $parish-\>id,

                    'phone' \=\> '555-' . str\_pad($parish-\>id \+ 100, 4, '0', STR\_PAD\_LEFT),

                    'is\_active' \=\> true,

                \],

                \[

                    'name' \=\> 'Catequista Uno ' . $parish-\>name,

                    'email' \=\> 'catequista1.' . Str::slug($parish-\>code) . '@sigc.mx',

                    'password' \=\> $defaultPassword,

                    'role' \=\> 'catechist',

                    'parish\_id' \=\> $parish-\>id,

                    'phone' \=\> '555-' . str\_pad($parish-\>id \+ 200, 4, '0', STR\_PAD\_LEFT),

                    'is\_active' \=\> true,

                \],

                \[

                    'name' \=\> 'Catequista Dos ' . $parish-\>name,

                    'email' \=\> 'catequista2.' . Str::slug($parish-\>code) . '@sigc.mx',

                    'password' \=\> $defaultPassword,

                    'role' \=\> 'catechist',

                    'parish\_id' \=\> $parish-\>id,

                    'phone' \=\> '555-' . str\_pad($parish-\>id \+ 201, 4, '0', STR\_PAD\_LEFT),

                    'is\_active' \=\> true,

                \],

            \];

            foreach ($parishUsers as $parishUserData) {

                User::firstOrCreate(

                    \['email' \=\> $parishUserData\['email'\]\],

                    $parishUserData

                );

            }

        }

        $this-\>command-\>info('Usuarios creados exitosamente: ' . User::count());

    }

}

## EJEMPLO DE ACADEMICLEVELSEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\AcademicLevel;

use App\\Models\\Parish;

use Illuminate\\Database\\Seeder;

class AcademicLevelSeeder extends Seeder

{

    public function run(): void

    {

        $levels \= \[

            \[

                'level\_number' \=\> 0,

                'name' \=\> 'Kinder Catequético',

                'code' \=\> 'K0',

                'level\_type' \=\> 'kinder',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 4,

                'max\_age' \=\> 6,

                'recommended\_age' \=\> 5,

                'requires\_previous\_level' \=\> null,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 70.00,

                'order\_index' \=\> 0,

                'configuration' \=\> \['allow\_late\_entry' \=\> true, 'diagnostic\_exam\_required' \=\> false\],

            \],

            \[

                'level\_number' \=\> 1,

                'name' \=\> 'Primer Año',

                'code' \=\> 'L1',

                'level\_type' \=\> 'process',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 7,

                'max\_age' \=\> 8,

                'recommended\_age' \=\> 7,

                'requires\_previous\_level' \=\> 0,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 75.00,

                'order\_index' \=\> 1,

                'configuration' \=\> \['allow\_late\_entry' \=\> true, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 2,

                'name' \=\> 'Segundo Año',

                'code' \=\> 'L2',

                'level\_type' \=\> 'process',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 7,

                'max\_age' \=\> 9,

                'recommended\_age' \=\> 8,

                'requires\_previous\_level' \=\> 1,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 75.00,

                'order\_index' \=\> 2,

                'configuration' \=\> \['allow\_late\_entry' \=\> true, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 3,

                'name' \=\> 'Tercer Año',

                'code' \=\> 'L3',

                'level\_type' \=\> 'process',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 8,

                'max\_age' \=\> 9,

                'recommended\_age' \=\> 8,

                'requires\_previous\_level' \=\> 2,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 75.00,

                'order\_index' \=\> 3,

                'configuration' \=\> \['allow\_late\_entry' \=\> true, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 4,

                'name' \=\> 'Cuarto Año',

                'code' \=\> 'L4',

                'level\_type' \=\> 'process',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 8,

                'max\_age' \=\> 9,

                'recommended\_age' \=\> 9,

                'requires\_previous\_level' \=\> 3,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 75.00,

                'order\_index' \=\> 4,

                'configuration' \=\> \['allow\_late\_entry' \=\> true, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 5,

                'name' \=\> 'Pre-Comunión',

                'code' \=\> 'PC5',

                'level\_type' \=\> 'process\_mandatory',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 9,

                'max\_age' \=\> 10,

                'recommended\_age' \=\> 9,

                'requires\_previous\_level' \=\> 4,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 80.00,

                'order\_index' \=\> 5,

                'configuration' \=\> \['allow\_late\_entry' \=\> false, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 6,

                'name' \=\> 'Primera Comunión',

                'code' \=\> 'SC6',

                'level\_type' \=\> 'sacrament',

                'sacrament\_type' \=\> 'first\_communion',

                'min\_age' \=\> 9,

                'max\_age' \=\> 11,

                'recommended\_age' \=\> 9,

                'requires\_previous\_level' \=\> 5,

                'requires\_sacrament\_completion' \=\> null,

                'min\_attendance\_percentage' \=\> 85.00,

                'order\_index' \=\> 6,

                'configuration' \=\> \['allow\_late\_entry' \=\> false, 'diagnostic\_exam\_required' \=\> false\],

            \],

            \[

                'level\_number' \=\> 7,

                'name' \=\> 'Post-Comunión',

                'code' \=\> 'L7',

                'level\_type' \=\> 'process',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 10,

                'max\_age' \=\> 12,

                'recommended\_age' \=\> 11,

                'requires\_previous\_level' \=\> 6,

                'requires\_sacrament\_completion' \=\> 'first\_communion',

                'min\_attendance\_percentage' \=\> 75.00,

                'order\_index' \=\> 7,

                'configuration' \=\> \['allow\_late\_entry' \=\> true, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 8,

                'name' \=\> 'Pre-Confirmación',

                'code' \=\> 'PC8',

                'level\_type' \=\> 'process\_mandatory',

                'sacrament\_type' \=\> null,

                'min\_age' \=\> 12,

                'max\_age' \=\> 13,

                'recommended\_age' \=\> 12,

                'requires\_previous\_level' \=\> 7,

                'requires\_sacrament\_completion' \=\> 'first\_communion',

                'min\_attendance\_percentage' \=\> 80.00,

                'order\_index' \=\> 8,

                'configuration' \=\> \['allow\_late\_entry' \=\> false, 'diagnostic\_exam\_required' \=\> true\],

            \],

            \[

                'level\_number' \=\> 9,

                'name' \=\> 'Confirmación',

                'code' \=\> 'SC9',

                'level\_type' \=\> 'sacrament',

                'sacrament\_type' \=\> 'confirmation',

                'min\_age' \=\> 12,

                'max\_age' \=\> 15,

                'recommended\_age' \=\> 12,

                'requires\_previous\_level' \=\> 8,

                'requires\_sacrament\_completion' \=\> 'first\_communion',

                'min\_attendance\_percentage' \=\> 85.00,

                'order\_index' \=\> 9,

                'configuration' \=\> \['allow\_late\_entry' \=\> false, 'diagnostic\_exam\_required' \=\> false\],

            \],

        \];

        $parishes \= Parish::where('is\_active', true)-\>get();

        foreach ($parishes as $parish) {

            foreach ($levels as $levelData) {

                AcademicLevel::firstOrCreate(

                    \[

                        'parish\_id' \=\> $parish-\>id,

                        'level\_number' \=\> $levelData\['level\_number'\],

                    \],

                    array\_merge($levelData, \['parish\_id' \=\> $parish-\>id\])

                );

            }

        }

        $this-\>command-\>info('Niveles académicos creados: ' . AcademicLevel::count());

    }

}

## EJEMPLO DE FINANCIALCONCEPTSEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\FinancialConcept;

use App\\Models\\Parish;

use Illuminate\\Database\\Seeder;

class FinancialConceptSeeder extends Seeder

{

    public function run(): void

    {

        $incomeConcepts \= \[

            \['name' \=\> 'Inscripción Anual', 'code' \=\> 'INS001', 'type' \=\> 'income', 'category' \=\> 'inscription', 'default\_amount' \=\> 150.00\],

            \['name' \=\> 'Mantenimiento Mensual', 'code' \=\> 'MAN001', 'type' \=\> 'income', 'category' \=\> 'maintenance', 'default\_amount' \=\> 10.00\],

            \['name' \=\> 'Venta de Cooperativa', 'code' \=\> 'VEN001', 'type' \=\> 'income', 'category' \=\> 'store', 'default\_amount' \=\> null\],

            \['name' \=\> 'Uso de Baños', 'code' \=\> 'BAN001', 'type' \=\> 'income', 'category' \=\> 'services', 'default\_amount' \=\> 5.00\],

            \['name' \=\> 'Donativo Especial', 'code' \=\> 'DON001', 'type' \=\> 'income', 'category' \=\> 'donation', 'default\_amount' \=\> null\],

            \['name' \=\> 'Venta de Material', 'code' \=\> 'MAT001', 'type' \=\> 'income', 'category' \=\> 'materials', 'default\_amount' \=\> null\],

        \];

        $expenseConcepts \= \[

            \['name' \=\> 'Compra de Material', 'code' \=\> 'CMP001', 'type' \=\> 'expense', 'category' \=\> 'materials', 'default\_amount' \=\> null\],

            \['name' \=\> 'Mantenimiento de Instalaciones', 'code' \=\> 'MTN001', 'type' \=\> 'expense', 'category' \=\> 'maintenance', 'default\_amount' \=\> null\],

            \['name' \=\> 'Servicios Públicos', 'code' \=\> 'SRV001', 'type' \=\> 'expense', 'category' \=\> 'utilities', 'default\_amount' \=\> null\],

            \['name' \=\> 'Papelería y Oficina', 'code' \=\> 'PAP001', 'type' \=\> 'expense', 'category' \=\> 'office', 'default\_amount' \=\> null\],

            \['name' \=\> 'Eventos y Celebraciones', 'code' \=\> 'EVT001', 'type' \=\> 'expense', 'category' \=\> 'events', 'default\_amount' \=\> null\],

            \['name' \=\> 'Transporte', 'code' \=\> 'TRN001', 'type' \=\> 'expense', 'category' \=\> 'transport', 'default\_amount' \=\> null\],

        \];

        $concepts \= array\_merge($incomeConcepts, $expenseConcepts);

        $parishes \= Parish::where('is\_active', true)-\>get();

        foreach ($parishes as $parish) {

            foreach ($concepts as $conceptData) {

                FinancialConcept::firstOrCreate(

                    \[

                        'parish\_id' \=\> $parish-\>id,

                        'code' \=\> $conceptData\['code'\],

                    \],

                    array\_merge($conceptData, \['parish\_id' \=\> $parish-\>id\])

                );

            }

        }

        $this-\>command-\>info('Conceptos financieros creados: ' . FinancialConcept::count());

    }

}

## EJEMPLO DE STUDENTSEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\Student;

use App\\Models\\Parish;

use Illuminate\\Database\\Seeder;

use Illuminate\\Support\\Str;

class StudentSeeder extends Seeder

{

    public function run(): void

    {

        $parishes \= Parish::where('is\_active', true)-\>get();

        foreach ($parishes as $parish) {

            for ($i \= 1; $i \<= 30; $i++) {

                $birthDate \= now()-\>subYears(rand(4, 15))-\>subDays(rand(0, 365));

                $age \= now()-\>diffInYears($birthDate);

                $level \= match (true) {

                    $age \>= 12 \=\> 9,

                    $age \>= 10 \=\> 7,

                    $age \>= 9 \=\> 5,

                    $age \>= 7 \=\> 2,

                    default \=\> 0,

                };

                Student::create(\[

                    'parish\_id' \=\> $parish-\>id,

                    'qr\_code' \=\> 'QR-' . $parish-\>code . '-' . str\_pad($i, 4, '0', STR\_PAD\_LEFT) . '-' . Str::random(8),

                    'first\_name' \=\> fake()-\>firstName(),

                    'last\_name' \=\> fake()-\>lastName() . ' ' . fake()-\>lastName(),

                    'birth\_date' \=\> $birthDate,

                    'gender' \=\> fake()-\>randomElement(\['M', 'F'\]),

                    'address' \=\> fake()-\>address(),

                    'blood\_type' \=\> fake()-\>randomElement(\['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'\]),

                    'allergies' \=\> fake()-\>randomElement(\[null, 'Ninguna', 'Penicilina', 'Nueces', 'Lácteos'\]),

                    'medical\_conditions' \=\> fake()-\>randomElement(\[null, 'Ninguna', 'Asma', 'Diabetes', 'Hipertensión'\]),

                    'photo\_path' \=\> null,

                    'current\_level' \=\> $level,

                    'status' \=\> 'active',

                \]);

            }

        }

        $this-\>command-\>info('Estudiantes creados: ' . Student::count());

    }

}

## EJEMPLO DE FAMILYCONTACTSEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\FamilyContact;

use App\\Models\\Student;

use Illuminate\\Database\\Seeder;

class FamilyContactSeeder extends Seeder

{

    public function run(): void

    {

        $students \= Student::all();

        foreach ($students as $student) {

            $relationships \= \['father', 'mother', 'godfather', 'godmother'\];

            foreach ($relationships as $index \=\> $relationship) {

                FamilyContact::create(\[

                    'student\_id' \=\> $student-\>id,

                    'relationship' \=\> $relationship,

                    'full\_name' \=\> fake()-\>name(),

                    'phone' \=\> fake()-\>phoneNumber(),

                    'whatsapp\_enabled' \=\> fake()-\>boolean(80),

                    'email' \=\> fake()-\>safeEmail(),

                    'address' \=\> fake()-\>address(),

                    'ine\_path' \=\> null,

                    'is\_primary' \=\> $index \=== 0,

                \]);

            }

        }

        $this-\>command-\>info('Contactos familiares creados: ' . FamilyContact::count());

    }

}

## EJEMPLO DE ATTENDANCESEEDER

\<?php

namespace Database\\Seeders;

use App\\Models\\Attendance;

use App\\Models\\Student;

use App\\Models\\LiturgicalCalendar;

use App\\Models\\User;

use Illuminate\\Database\\Seeder;

class AttendanceSeeder extends Seeder

{

    public function run(): void

    {

        $students \= Student::where('status', 'active')-\>get();

        $events \= LiturgicalCalendar::where('is\_published', true)-\>where('is\_cancelled', false)-\>get();

        $catechists \= User::where('role', 'catechist')-\>get();

        foreach ($students as $student) {

            foreach ($events as $event) {

                if (fake()-\>boolean(85)) {

                    Attendance::create(\[

                        'event\_id' \=\> $event-\>id,

                        'student\_id' \=\> $student-\>id,

                        'enrollment\_id' \=\> null,

                        'attendance\_status' \=\> fake()-\>randomElement(\['present', 'present', 'present', 'late', 'absent'\]),

                        'check\_in\_time' \=\> $event-\>event\_date-\>setTime(rand(8, 10), rand(0, 59)),

                        'check\_out\_time' \=\> $event-\>event\_date-\>setTime(rand(12, 14), rand(0, 59)),

                        'points\_earned' \=\> fake()-\>randomElement(\[10.00, 10.00, 8.00, 5.00\]),

                        'max\_points' \=\> 10.00,

                        'recorded\_by' \=\> $catechists-\>random()-\>id,

                        'recorded\_at' \=\> now(),

                        'gps\_lat' \=\> $event-\>gps\_lat ?? null,

                        'gps\_lng' \=\> $event-\>gps\_lng ?? null,

                        'device\_id' \=\> 'device-' . fake()-\>uuid(),

                        'is\_verified' \=\> true,

                        'justification\_reason' \=\> null,

                        'justification\_document\_path' \=\> null,

                        'justified\_by' \=\> null,

                        'justified\_at' \=\> null,

                        'is\_synced' \=\> true,

                        'sync\_attempts' \=\> 0,

                    \]);

                }

            }

        }

        $this-\>command-\>info('Asistencias creadas: ' . Attendance::count());

    }

}

## COMANDOS DE SEEDERS DE LARAVEL

El comando php artisan db:seed ejecuta el DatabaseSeeder principal poblando la base de datos con todos los seeders configurados. El comando php artisan db:seed \--class=ParishSeeder ejecuta un seeder específico sin ejecutar los demás. El comando php artisan migrate:fresh \--seed elimina todas las tablas, ejecuta migraciones y corre seeders en una sola operación para reinicio completo. El comando php artisan db:wipe elimina todos los datos de todas las tablas sin eliminar las tablas mismas útil para testing. El comando php artisan db:seed \--environment=development ejecuta seeders solo en ambiente específico. El comando php artisan make:seeder NameSeeder genera nuevo archivo de seeder en carpeta database/seeders.

## MEJORES PRÁCTICAS DE SEEDERS

Los seeders deben ser idempotentes usando firstOrCreate en lugar de create para prevenir duplicados si se ejecutan múltiples veces. Los seeders de producción deben contener solo datos esenciales de configuración omitiendo datos de prueba voluminosos. Los seeders de desarrollo deben contener datos realistas suficientes para probar todas las funcionalidades del sistema. Los seeders deben usar factories de Laravel para generación de datos falsos consistentes y personalizables. Los seeders deben mostrar progreso mediante $this-\>command-\>info() para feedback durante ejecución larga. Los seeders deben validar datos antes de insertar previniendo errores de foreign key. Los seeders deben agruparse lógicamente por módulo facilitando ejecución selectiva. Los seeders no deben contener lógica de negocio solo datos de inicialización. Los seeders deben documentar datos críticos que crean para referencia futura. Los seeders deben usar transacciones para rollback automático si hay error durante ejecución.

## ESTRATEGIA DE SEEDING EN PRODUCCIÓN

En producción solo se ejecutan seeders de configuración base ParishSeeder, UserSeeder, AcademicLevelSeeder y FinancialConceptSeeder. Los datos de estudiantes, asistencias, evaluaciones y transacciones se ingresan mediante operación real del sistema no mediante seeders. El seeder de usuarios crea solo cuentas administrativas iniciales los usuarios restantes se crean mediante registro en aplicación. El seeder de parroquias crea parroquías iniciales las nuevas parroquias se crean mediante panel de Super Admin. Los seeders de producción deben ejecutar una sola vez durante deployment inicial nunca en deployments posteriores. Los datos de configuración seedeados deben poder modificarse mediante panel de administración sin requerir nuevo seeding.

## ESTRATEGIA DE SEEDING EN DESARROLLO

En desarrollo se ejecutan todos los seeders incluyendo datos de prueba voluminosos para testing completo. Los datos de prueba deben ser realistas simulando operación real del sistema por mínimo 6 meses. Los datos de prueba deben cubrir todos los casos de uso incluyendo casos límite y escenarios de error. Los datos de prueba deben regenerarse completamente mediante migrate:fresh \--seed para testing limpio. Los datos de prueba deben incluir estudiantes en todos los niveles académicos (0-9) para validación de flujo completo. Los datos de prueba deben incluir estudiantes en todos los estados de cumplimiento (failed, recovery, special\_review, approved) para validación de reportes. Los datos de prueba deben incluir transacciones de todos los tipos financieros para validación de reportes contables.

## ESTRATEGIA DE SEEDING PARA MULTI-TENANT

Los seeders de configuración base (niveles académicos, conceptos financieros) se ejecutan para cada parroquia nueva automáticamente. Los seeders deben filtrar por parish\_id para no afectar parroquias existentes al agregar datos de configuración. Los seeders de usuarios administrativos se ejecutan por parroquia creando Párroco, Tesorera y Catequistas para cada parish\_id. Los seeders de datos de prueba se ejecutan por parroquia generando volumen similar de estudiantes y transacciones para cada una. Los seeders deben respetar aislamiento multi-tenant no creando datos cruzados entre parroquias excepto para Super Admin.

## SOLUCIÓN DE PROBLEMAS COMUNES

Error de foreign key constraint failed se resuelve verificando orden de ejecución de seeders y que datos padre existen antes de datos hijo. Error de duplicate entry se resuelve usando firstOrCreate en lugar de create para datos de configuración. Error de memory exhausted se resuelve ejecutando seeders en lotes pequeños mediante chunk en lugar de all. Error de timeout se resuelve aumentando max\_execution\_time en php.ini para seeders voluminosos. Error de seeder not found se resuelve ejecutando composer dump-autoload para regenerar autoload de clases. Error de datos inconsistentes se resuelve limpiando base de datos completa con db:wipe antes de re-seeding.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de guía de seeders para proyecto SIGC describiendo estructura, convenciones, orden de ejecución, ejemplos de código para 10 seeders principales, comandos de Laravel, mejores prácticas y estrategia de seeding en producción y desarrollo para MySQL 8.0 con Laravel 11\.  

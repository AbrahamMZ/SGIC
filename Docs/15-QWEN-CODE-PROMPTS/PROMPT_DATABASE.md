## PROMPT\_DATABASE.md \- PROMPTS PARA BASE DE DATOS \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona prompts específicos y plantillas para generar código de base de datos con Qwen Code o asistentes de IA similares. Cada prompt incluye contexto, requisitos, ejemplos de código esperado, y archivos de referencia. Sirve como guía para desarrolladores que usan IA para acelerar el desarrollo de migraciones, modelos, seeders, factories, y consultas de base de datos del sistema SIGC asegurando consistencia con la arquitectura, convenciones, y estándares del proyecto.

## ESTRUCTURA DE PROMPTS PARA BASE DE DATOS

### Formato de Prompt Recomendado

\# ROL Y CONTEXTO

\[Describir el rol del asistente y contexto del proyecto\]

\# TAREA ESPECÍFICA

\[Describir exactamente qué código debe generarse\]

\# REQUISITOS TÉCNICOS

\[Listar requisitos técnicos específicos\]

\# CONVENCIONES A SEGUIR

\[Listar convenciones de código del proyecto SIGC\]

\# ARCHIVOS DE REFERENCIA

\[Listar documentos de referencia para consultar\]

\# EJEMPLO DE CÓDIGO ESPERADO

\[Proporcionar ejemplo de estructura esperada\]

\# CRITERIOS DE ACEPTACIÓN

\[Listar criterios para validar el código generado\]

## PROMPTS POR TIPO DE COMPONENTE

### Prompt para Generar Migración

\# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Migrations especializado en el Sistema Integral de Gestión Catequística (SIGC). El sistema usa PHP 8.2+, MySQL 8.0 con motor InnoDB, charset utf8mb4, y arquitectura multi-tenant con parish\_id en todas las tablas de negocio.

\# TAREA ESPECÍFICA

Genera la migración de Laravel para crear la tabla \[NOMBRE\_TABLA\] del módulo \[NOMBRE\_MÓDULO\].

\# REQUISITOS TÉCNICOS

\- Usar Schema::create() con Blueprint

\- Incluir id como bigint unsigned primary key auto\_increment

\- Incluir parish\_id como bigint unsigned foreign key para multi-tenancy (si aplica)

\- Incluir timestamps (created\_at, updated\_at) automáticamente

\- Definir foreign keys con on delete apropiado (cascade, restrict, set null)

\- Incluir índices para columnas frecuentes en WHERE, JOIN, ORDER BY

\- Usar tipos de datos correctos según DATABASE\_SCHEMA.md

\- Implementar método down() reversible

\# CONVENCIONES A SEGUIR

\- Nombre de archivo: YYYY\_MM\_DD\_HHMMSS\_create\_\[tabla\]\_table.php

\- Nombre de clase: Create\[Tabla\]Table

\- Nombres de columnas en snake\_case

\- Foreign keys con formato: \[columna\]\_id

\- Índices con nombres explícitos: idx\_tabla\_columna

\- Foreign keys con nombres explícitos: fk\_tabla\_columna\_referencia

\- Charset utf8mb4 y collation utf8mb4\_unicode\_ci

\- Motor InnoDB

\# ARCHIVOS DE REFERENCIA

\- docs/04-DATABASE/DATABASE\_SCHEMA.md

\- docs/04-DATABASE/ER\_DIAGRAM.md

\- database/migrations/2026\_08\_01\_000003\_create\_students\_table.php (ejemplo)

\- docs/08-MODULES/\[MODULO\].md

\# EJEMPLO DE CÓDIGO ESPERADO

\`\`\`php

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('students', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('parish\_id')-\>constrained('parishes')-\>onDelete('restrict');

            $table-\>string('qr\_code', 255)-\>unique();

            $table-\>string('first\_name', 100);

            $table-\>string('last\_name', 100);

            $table-\>date('birth\_date');

            $table-\>enum('gender', \['M', 'F'\])-\>nullable();

            $table-\>text('address')-\>nullable();

            $table-\>string('blood\_type', 10)-\>nullable();

            $table-\>text('allergies')-\>nullable();

            $table-\>text('medical\_conditions')-\>nullable();

            $table-\>string('photo\_path', 500)-\>nullable();

            $table-\>integer('current\_level')-\>default(0);

            $table-\>enum('status', \['active', 'graduated', 'transferred', 'inactive'\])-\>default('active');

            $table-\>timestamps();

            // Índices

            $table-\>index('birth\_date', 'idx\_students\_birth\_date');

            $table-\>index('current\_level', 'idx\_students\_current\_level');

            $table-\>index('status', 'idx\_students\_status');

            $table-\>index(\['parish\_id', 'status'\], 'idx\_students\_parish\_status');

            // Foreign Keys con nombres explícitos

            $table-\>foreign('parish\_id', 'fk\_students\_parish\_id\_parishes')

                  \-\>references('id')-\>on('parishes')

                  \-\>onDelete('restrict');

            // Configuración de motor y charset

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('students');

    }

};

# CRITERIOS DE ACEPTACIÓN

- [ ] La migración es reversible (método down implementado)  
- [ ] parish\_id está incluido como foreign key (si es tabla multi-tenant)  
- [ ] Los foreign keys tienen on delete apropiado según reglas de negocio  
- [ ] Los índices están definidos para columnas de búsqueda frecuente  
- [ ] Los tipos de datos coinciden con DATABASE\_SCHEMA.md  
- [ ] Los nombres siguen convención snake\_case  
- [ ] El charset y collation son utf8mb4\_unicode\_ci  
- [ ] El motor es InnoDB  
- [ ] La migración sigue convenciones de Laravel 11  
- [ ] Los timestamps están incluidos automáticamente

\#\#\# Prompt para Generar Modelo Eloquent

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Eloquent ORM especializado en el Sistema SIGC con arquitectura multi-tenant.

# TAREA ESPECÍFICA

Genera el modelo Eloquent para la tabla \[NOMBRE\_TABLA\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Illuminate\\Database\\Eloquent\\Model  
- Incluir propiedad $table con nombre de tabla  
- Incluir propiedad $fillable con campos asignables masivamente  
- Incluir propiedad $casts para casts de tipos (array, decimal, boolean, datetime)  
- Incluir propiedad $dates o $casts para columnas de fecha  
- Incluir relaciones belongsTo, hasMany, hasOne, belongsToMany según corresponda  
- Incluir Global Scope ParishScope para multi-tenancy (si aplica)  
- Incluir boot() method para observers si aplica  
- Incluir accessors y mutators si aplica  
- Incluir scopes locales para consultas frecuentes

# CONVENCIONES A SEGUIR

- Nombre del modelo en singular PascalCase (ej. Student, Parish, Sacrament)  
- Namespace App\\Models  
- Usar tipos estrictos (declare(strict\_types=1))  
- Usar type hints en parámetros y return types  
- Incluir PHPDoc para clases y métodos públicos  
- Seguir PSR-12 para estilo de código  
- Relaciones con type hints de retorno (BelongsTo, HasMany, etc.)

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/DATABASE\_SCHEMA.md  
- docs/04-DATABASE/ER\_DIAGRAM.md  
- app/Models/Student.php (ejemplo existente)  
- app/Scopes/ParishScope.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Models;

use App\\Scopes\\ParishScope;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;

use Illuminate\\Database\\Eloquent\\Model;

use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

use Illuminate\\Database\\Eloquent\\Relations\\HasOne;

use Illuminate\\Database\\Eloquent\\SoftDeletes;

class Student extends Model

{

    use HasFactory, SoftDeletes;

    /\*\*

     \* Nombre de la tabla asociada al modelo.

     \*

     \* @var string

     \*/

    protected $table \= 'students';

    /\*\*

     \* Los atributos que son asignables masivamente.

     \*

     \* @var array\<int, string\>

     \*/

    protected $fillable \= \[

        'parish\_id',

        'qr\_code',

        'first\_name',

        'last\_name',

        'birth\_date',

        'gender',

        'address',

        'blood\_type',

        'allergies',

        'medical\_conditions',

        'photo\_path',

        'current\_level',

        'status',

    \];

    /\*\*

     \* Los atributos que deben ser ocultados para arrays.

     \*

     \* @var array\<int, string\>

     \*/

    protected $hidden \= \[

        // Agregar campos sensibles si aplica

    \];

    /\*\*

     \* Los atributos que deben ser convertidos a tipos nativos.

     \*

     \* @var array\<string, string\>

     \*/

    protected $casts \= \[

        'birth\_date' \=\> 'date',

        'current\_level' \=\> 'integer',

        'created\_at' \=\> 'datetime',

        'updated\_at' \=\> 'datetime',

        'deleted\_at' \=\> 'datetime',

    \];

    /\*\*

     \* Boot del modelo para registrar scopes y observers.

     \*/

    protected static function booted(): void

    {

        // Aplicar Global Scope para multi-tenancy

        static::addGlobalScope(new ParishScope());

        // Registrar Observer para auditoría

        static::observe(StudentObserver::class);

    }

    /\*\*

     \* Obtener la parroquia del estudiante.

     \*/

    public function parish(): BelongsTo

    {

        return $this-\>belongsTo(Parish::class, 'parish\_id');

    }

    /\*\*

     \* Obtener los contactos familiares del estudiante.

     \*/

    public function contacts(): HasMany

    {

        return $this-\>hasMany(FamilyContact::class, 'student\_id');

    }

    /\*\*

     \* Obtener los documentos del estudiante.

     \*/

    public function documents(): HasMany

    {

        return $this-\>hasMany(Document::class, 'student\_id');

    }

    /\*\*

     \* Obtener las inscripciones del estudiante.

     \*/

    public function enrollments(): HasMany

    {

        return $this-\>hasMany(Enrollment::class, 'student\_id');

    }

    /\*\*

     \* Obtener los sacramentos del estudiante.

     \*/

    public function sacraments(): HasMany

    {

        return $this-\>hasMany(Sacrament::class, 'student\_id');

    }

    /\*\*

     \* Obtener el contacto principal del estudiante.

     \*/

    public function primaryContact(): HasOne

    {

        return $this-\>hasOne(FamilyContact::class, 'student\_id')-\>where('is\_primary', true);

    }

    /\*\*

     \* Obtener la última inscripción del estudiante.

     \*/

    public function latestEnrollment(): HasOne

    {

        return $this-\>hasOne(Enrollment::class, 'student\_id')-\>ofMany('academic\_year', 'max');

    }

    /\*\*

     \* Scope para filtrar estudiantes activos.

     \*/

    public function scopeActive($query)

    {

        return $query-\>where('status', 'active');

    }

    /\*\*

     \* Scope para filtrar estudiantes por nivel.

     \*/

    public function scopeLevel($query, int $level)

    {

        return $query-\>where('current\_level', $level);

    }

    /\*\*

     \* Scope para filtrar estudiantes por parroquia.

     \*/

    public function scopeParish($query, int $parishId)

    {

        return $query-\>where('parish\_id', $parishId);

    }

    /\*\*

     \* Accessor para obtener el nombre completo.

     \*/

    public function getFullNameAttribute(): string

    {

        return "{$this-\>first\_name} {$this-\>last\_name}";

    }

    /\*\*

     \* Accessor para obtener la edad del estudiante.

     \*/

    public function getAgeAttribute(): int

    {

        return $this-\>birth\_date-\>age;

    }

    /\*\*

     \* Accessor para obtener el código QR completo.

     \*/

    public function getQrCodeUrlAttribute(): string

    {

        return asset("storage/qr/{$this-\>qr\_code}.png");

    }

    /\*\*

     \* Verificar si el estudiante es elegible para sacramento.

     \*/

    public function isEligibleForSacrament(string $sacramentType): bool

    {

        // Lógica de elegibilidad según tipo de sacramento

        $minAge \= $sacramentType \=== 'first\_communion' ? 9 : 12;

        return $this-\>age \>= $minAge && $this-\>status \=== 'active';

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] El modelo tiene todos los campos de la tabla en $fillable  
- [ ] Los casts de tipos son correctos según DATABASE\_SCHEMA.md  
- [ ] Las relaciones están definidas correctamente con type hints  
- [ ] El Global Scope ParishScope está aplicado en booted()  
- [ ] Los accessors/mutators siguen convenciones de Laravel  
- [ ] Los scopes locales están implementados para consultas frecuentes  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo  
- [ ] Los PHPDoc están completos para métodos públicos

\#\#\# Prompt para Generar Seeder

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Seeders especializado en el Sistema SIGC con datos iniciales para parroquias, usuarios, niveles académicos, y datos de prueba.

# TAREA ESPECÍFICA

Genera el seeder para \[ENTIDAD\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Illuminate\\Database\\Seeder  
- Implementar método run() con lógica de poblado  
- Usar factories para generación de datos si aplica  
- Usar firstOrCreate para evitar duplicados en re-ejecución  
- Ser idempotente (puede ejecutarse múltiples veces sin errores)  
- Incluir mensajes de consola con $this-\>command-\>info()  
- Seguir orden de dependencias (tablas padre antes que hijas)

# CONVENCIONES A SEGUIR

- Nombre del seeder en singular PascalCase con sufijo Seeder (ej. StudentSeeder)  
- Namespace Database\\Seeders  
- Usar datos realistas en español de México  
- Incluir comentarios para datos críticos  
- Seguir PSR-12 para estilo de código

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/SEEDERS\_GUIDE.md  
- docs/08-MODULES/\[MODULO\].md  
- database/seeders/ParishSeeder.php (ejemplo existente)  
- database/factories/\[Model\]Factory.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace Database\\Seeders;

use App\\Models\\Parish;

use App\\Models\\Student;

use App\\Models\\FamilyContact;

use Illuminate\\Database\\Seeder;

use Illuminate\\Support\\Str;

class StudentSeeder extends Seeder

{

    /\*\*

     \* Ejecutar los seeds de la base de datos.

     \*/

    public function run(): void

    {

        $this-\>command-\>info('Iniciando seeder de estudiantes...');

        // Obtener todas las parroquias activas

        $parishes \= Parish::where('is\_active', true)-\>get();

        if ($parishes-\>isEmpty()) {

            $this-\>command-\>error('No hay parroquias activas. Ejecuta ParishSeeder primero.');

            return;

        }

        $totalStudents \= 0;

        foreach ($parishes as $parish) {

            $this-\>command-\>info("Creando estudiantes para parroquia: {$parish-\>name}");

            // Crear 30 estudiantes de prueba por parroquia

            for ($i \= 1; $i \<= 30; $i++) {

                $birthDate \= now()-\>subYears(rand(4, 15))-\>subDays(rand(0, 365));

                $age \= now()-\>diffInYears($birthDate);

                // Determinar nivel basado en edad

                $level \= match (true) {

                    $age \>= 12 \=\> 9,

                    $age \>= 10 \=\> 7,

                    $age \>= 9 \=\> 5,

                    $age \>= 7 \=\> 2,

                    default \=\> 0,

                };

                $student \= Student::firstOrCreate(

                    \[

                        'parish\_id' \=\> $parish-\>id,

                        'qr\_code' \=\> 'QR-' . $parish-\>code . '-' . str\_pad((string) $i, 4, '0', STR\_PAD\_LEFT) . '-' . Str::random(8),

                    \],

                    \[

                        'first\_name' \=\> fake()-\>firstName(),

                        'last\_name' \=\> fake()-\>lastName() . ' ' . fake()-\>lastName(),

                        'birth\_date' \=\> $birthDate,

                        'gender' \=\> fake()-\>randomElement(\['M', 'F'\]),

                        'address' \=\> fake()-\>address(),

                        'blood\_type' \=\> fake()-\>randomElement(\['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'\]),

                        'allergies' \=\> fake()-\>randomElement(\[null, 'Ninguna', 'Penicilina', 'Nueces', 'Lácteos'\]),

                        'medical\_conditions' \=\> fake()-\>randomElement(\[null, 'Ninguna', 'Asma', 'Diabetes', 'Hipertensión'\]),

                        'current\_level' \=\> $level,

                        'status' \=\> 'active',

                    \]

                );

                // Crear contactos familiares para el estudiante

                $this-\>createFamilyContacts($student);

                $totalStudents++;

            }

        }

        $this-\>command-\>info("Total de estudiantes creados: {$totalStudents}");

        $this-\>command-\>info('Seeder de estudiantes completado exitosamente.');

    }

    /\*\*

     \* Crear contactos familiares para un estudiante.

     \*/

    private function createFamilyContacts(Student $student): void

    {

        $relationships \= \['father', 'mother', 'godfather', 'godmother'\];

        foreach ($relationships as $index \=\> $relationship) {

            FamilyContact::firstOrCreate(

                \[

                    'student\_id' \=\> $student-\>id,

                    'relationship' \=\> $relationship,

                \],

                \[

                    'full\_name' \=\> fake()-\>name(),

                    'phone' \=\> fake()-\>phoneNumber(),

                    'whatsapp\_enabled' \=\> fake()-\>boolean(80),

                    'email' \=\> fake()-\>safeEmail(),

                    'address' \=\> fake()-\>address(),

                    'is\_primary' \=\> $index \=== 0, // Primer contacto es primario

                \]

            );

        }

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] El seeder es idempotente (usa firstOrCreate)  
- [ ] Los datos son realistas en español de México  
- [ ] Incluye mensajes de consola informativos  
- [ ] Verifica dependencias (parroquias existen antes de estudiantes)  
- [ ] Sigue el orden correcto de ejecución  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\#\# Prompt para Generar Factory

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Factories especializado en el Sistema SIGC para generación de datos de prueba en testing.

# TAREA ESPECÍFICA

Genera la factory para el modelo \[NOMBRE\_MODELO\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Illuminate\\Database\\Eloquent\\Factories\\Factory  
- Definir propiedad $model con la clase del modelo  
- Implementar método definition() con datos fake  
- Usar Faker con locale es\_MX para datos en español  
- Incluir estados (states) para variaciones comunes  
- Incluir secuencias (sequences) para datos variados  
- Ser compatible con testing (RefreshDatabase)

# CONVENCIONES A SEGUIR

- Nombre de la factory en singular PascalCase con sufijo Factory (ej. StudentFactory)  
- Namespace Database\\Factories  
- Usar fake()-\>firstName(), fake()-\>lastName() para datos personales  
- Usar datos coherentes (edad consistente con nivel académico)  
- Seguir PSR-12 para estilo de código

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/SEEDERS\_GUIDE.md  
- docs/10-TESTING/UNIT\_TESTS.md  
- database/factories/StudentFactory.php (ejemplo existente)  
- app/Models/\[Model\].php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace Database\\Factories;

use App\\Models\\Parish;

use App\\Models\\Student;

use Illuminate\\Database\\Eloquent\\Factories\\Factory;

use Illuminate\\Support\\Str;

/\*\*

 \* @extends \\Illuminate\\Database\\Eloquent\\Factories\\Factory\<\\App\\Models\\Student\>

 \*/

class StudentFactory extends Factory

{

    /\*\*

     \* El modelo asociado a la factory.

     \*

     \* @var class-string\<\\App\\Models\\Student\>

     \*/

    protected $model \= Student::class;

    /\*\*

     \* Definir el estado por defecto del modelo.

     \*

     \* @return array\<string, mixed\>

     \*/

    public function definition(): array

    {

        $birthDate \= fake()-\>dateTimeBetween('-15 years', '-4 years');

        $age \= now()-\>diffInYears($birthDate);

        // Determinar nivel basado en edad

        $level \= match (true) {

            $age \>= 12 \=\> 9,

            $age \>= 10 \=\> 7,

            $age \>= 9 \=\> 5,

            $age \>= 7 \=\> 2,

            default \=\> 0,

        };

        return \[

            'parish\_id' \=\> Parish::factory(),

            'qr\_code' \=\> 'QR-PAR' . fake()-\>unique()-\>numberBetween(1, 999\) . '-' . Str::random(12),

            'first\_name' \=\> fake()-\>firstName(),

            'last\_name' \=\> fake()-\>lastName() . ' ' . fake()-\>lastName(),

            'birth\_date' \=\> $birthDate,

            'gender' \=\> fake()-\>randomElement(\['M', 'F'\]),

            'address' \=\> fake()-\>address(),

            'blood\_type' \=\> fake()-\>randomElement(\['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'\]),

            'allergies' \=\> fake()-\>randomElement(\[null, 'Ninguna', 'Penicilina', 'Nueces', 'Lácteos'\]),

            'medical\_conditions' \=\> fake()-\>randomElement(\[null, 'Ninguna', 'Asma', 'Diabetes'\]),

            'photo\_path' \=\> null,

            'current\_level' \=\> $level,

            'status' \=\> 'active',

        \];

    }

    /\*\*

     \* Estado para estudiante activo.

     \*/

    public function active(): static

    {

        return $this-\>state(fn (array $attributes) \=\> \[

            'status' \=\> 'active',

        \]);

    }

    /\*\*

     \* Estado para estudiante graduado.

     \*/

    public function graduated(): static

    {

        return $this-\>state(fn (array $attributes) \=\> \[

            'status' \=\> 'graduated',

            'current\_level' \=\> 9,

        \]);

    }

    /\*\*

     \* Estado para estudiante transferido.

     \*/

    public function transferred(): static

    {

        return $this-\>state(fn (array $attributes) \=\> \[

            'status' \=\> 'transferred',

        \]);

    }

    /\*\*

     \* Estado para estudiante inactivo.

     \*/

    public function inactive(): static

    {

        return $this-\>state(fn (array $attributes) \=\> \[

            'status' \=\> 'inactive',

        \]);

    }

    /\*\*

     \* Estado para estudiante de nivel específico.

     \*/

    public function level(int $level): static

    {

        return $this-\>state(fn (array $attributes) \=\> \[

            'current\_level' \=\> $level,

        \]);

    }

    /\*\*

     \* Estado para estudiante de parroquia específica.

     \*/

    public function forParish(Parish $parish): static

    {

        return $this-\>state(fn (array $attributes) \=\> \[

            'parish\_id' \=\> $parish-\>id,

        \]);

    }

    /\*\*

     \* Configurar el modelo después de crearlo.

     \*/

    public function configure(): static

    {

        return $this-\>afterCreating(function (Student $student) {

            // Crear contactos familiares para el estudiante

            FamilyContact::factory()-\>count(2)-\>create(\[

                'student\_id' \=\> $student-\>id,

            \]);

        });

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] La factory tiene la propiedad $model definida correctamente  
- [ ] El método definition() retorna todos los campos requeridos  
- [ ] Los datos fake son realistas y coherentes  
- [ ] Los estados (states) están definidos para variaciones comunes  
- [ ] La factory es compatible con testing (RefreshDatabase)  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\#\# Prompt para Generar Query Builder Compleja

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Query Builder y Eloquent especializado en consultas optimizadas para el Sistema SIGC.

# TAREA ESPECÍFICA

Genera la consulta Query Builder/Eloquent para \[FUNCIONALIDAD\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Usar Eloquent ORM con relaciones apropiadas  
- Implementar eager loading con with() para prevenir N+1  
- Usar select() explícito para traer solo columnas necesarias  
- Implementar scopes para consultas reutilizables  
- Usar DB::raw() para expresiones SQL complejas si es necesario  
- Implementar paginación con paginate()  
- Optimizar con índices apropiados

# CONVENCIONES A SEGUIR

- Usar type hints para parámetros y return types  
- Incluir PHPDoc para métodos complejos  
- Usar nombres de variables descriptivos  
- Evitar consultas N+1 mediante eager loading  
- Seguir PSR-12 para estilo de código

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/DATABASE\_SCHEMA.md  
- docs/08-MODULES/\[MODULO\].md  
- app/Models/\[Model\].php  
- app/Scopes/ParishScope.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Services;

use App\\Models\\Student;

use App\\Models\\ComplianceResult;

use Illuminate\\Database\\Eloquent\\Collection;

use Illuminate\\Support\\Facades\\DB;

class StudentReportService

{

    /\*\*

     \* Obtener reporte de estudiantes con cumplimiento por nivel y año.

     \*

     \* @param int $parishId ID de la parroquia

     \* @param int $academicYear Año catequístico

     \* @param int|null $level Nivel académico (null para todos)

     \* @return Collection

     \*/

    public function getStudentsWithCompliance(

        int $parishId,

        int $academicYear,

        ?int $level \= null

    ): Collection {

        return Student::query()

            \-\>select(\[

                'students.id',

                'students.parish\_id',

                'students.first\_name',

                'students.last\_name',

                'students.birth\_date',

                'students.current\_level',

                'students.status',

                'students.created\_at',

            \])

            \-\>with(\[

                'parish:id,name,code',

                'contacts:id,student\_id,relationship,full\_name,phone,is\_primary',

                'enrollments:id,student\_id,level\_id,academic\_year,status',

                'sacraments:id,student\_id,sacrament\_type,sacrament\_date',

            \])

            \-\>withCount(\[

                'documents as documents\_count',

                'contacts as contacts\_count',

            \])

            \-\>when($level, function ($query) use ($level) {

                return $query-\>where('students.current\_level', $level);

            })

            \-\>where('students.parish\_id', $parishId)

            \-\>where('students.status', 'active')

            \-\>join('compliance\_results as cr', function ($join) use ($academicYear, $level) {

                $join-\>on('cr.student\_id', '=', 'students.id')

                     \-\>where('cr.academic\_year', '=', $academicYear)

                     \-\>where('cr.academic\_level', '=', DB::raw('students.current\_level'));

            })

            \-\>addSelect(\[

                'cr.total\_percentage',

                'cr.compliance\_status',

                'cr.sacrament\_eligible',

            \])

            \-\>orderBy('students.last\_name')

            \-\>orderBy('students.first\_name')

            \-\>get()

            \-\>map(function ($student) {

                // Agregar atributos calculados

                $student-\>setAttribute('full\_name', "{$student-\>first\_name} {$student-\>last\_name}");

                $student-\>setAttribute('age', $student-\>birth\_date-\>age);

                $student-\>setAttribute('primary\_contact', $student-\>contacts-\>where('is\_primary', true)-\>first());

                return $student;

            });

    }

    /\*\*

     \* Obtener estadísticas de estudiantes por nivel.

     \*

     \* @param int $parishId ID de la parroquia

     \* @param int $academicYear Año catequístico

     \* @return array

     \*/

    public function getStudentsByLevelStats(int $parishId, int $academicYear): array

    {

        return Student::query()

            \-\>selectRaw('

                current\_level,

                COUNT(\*) as total,

                SUM(CASE WHEN status \= "active" THEN 1 ELSE 0 END) as active,

                SUM(CASE WHEN status \= "graduated" THEN 1 ELSE 0 END) as graduated,

                SUM(CASE WHEN status \= "transferred" THEN 1 ELSE 0 END) as transferred,

                SUM(CASE WHEN status \= "inactive" THEN 1 ELSE 0 END) as inactive

            ')

            \-\>where('parish\_id', $parishId)

            \-\>groupBy('current\_level')

            \-\>orderBy('current\_level')

            \-\>get()

            \-\>toArray();

    }

    /\*\*

     \* Obtener estudiantes elegibles para sacramento.

     \*

     \* @param int $parishId ID de la parroquia

     \* @param string $sacramentType Tipo de sacramento (first\_communion, confirmation)

     \* @param int $academicYear Año catequístico

     \* @return Collection

     \*/

    public function getEligibleForSacrament(

        int $parishId,

        string $sacramentType,

        int $academicYear

    ): Collection {

        $targetLevel \= $sacramentType \=== 'first\_communion' ? 6 : 9;

        $minAge \= $sacramentType \=== 'first\_communion' ? 9 : 12;

        return Student::query()

            \-\>select(\[

                'students.\*',

                'cr.total\_percentage',

                'cr.sacrament\_eligible',

            \])

            \-\>with(\['sacraments' \=\> function ($query) use ($sacramentType) {

                $query-\>where('sacrament\_type', $sacramentType \=== 'confirmation' ? 'first\_communion' : null);

            }\])

            \-\>join('compliance\_results as cr', function ($join) use ($targetLevel, $academicYear) {

                $join-\>on('cr.student\_id', '=', 'students.id')

                     \-\>where('cr.academic\_level', '=', $targetLevel)

                     \-\>where('cr.academic\_year', '=', $academicYear);

            })

            \-\>where('students.parish\_id', $parishId)

            \-\>where('students.current\_level', $targetLevel)

            \-\>where('students.status', 'active')

            \-\>where('cr.sacrament\_eligible', true)

            \-\>whereRaw('TIMESTAMPDIFF(YEAR, students.birth\_date, CURDATE()) \>= ?', \[$minAge\])

            \-\>when($sacramentType \=== 'confirmation', function ($query) {

                // Para confirmación, verificar que tenga comunión previa

                $query-\>whereHas('sacraments', function ($q) {

                    $q-\>where('sacrament\_type', 'first\_communion');

                });

            })

            \-\>orderBy('students.last\_name')

            \-\>orderBy('students.first\_name')

            \-\>get();

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] Las consultas usan eager loading para prevenir N+1  
- [ ] Los select() son explícitos para traer solo columnas necesarias  
- [ ] Las consultas están optimizadas con índices apropiados  
- [ ] Los scopes están implementados para consultas reutilizables  
- [ ] La paginación está implementada para listas largas  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo  
- [ ] Los PHPDoc están completos para métodos públicos

\#\# PROMPTS PARA CASOS ESPECÍFICOS DE BASE DE DATOS

\#\#\# Prompt para Generar Stored Procedure

# ROL Y CONTEXTO

Eres un desarrollador experto en MySQL Stored Procedures especializado en el Sistema SIGC.

# TAREA ESPECÍFICA

Genera el stored procedure para \[FUNCIONALIDAD\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Usar sintaxis MySQL 8.0  
- Incluir manejo de errores con DECLARE HANDLER  
- Incluir transacciones con START TRANSACTION y COMMIT  
- Incluir registro de auditoría  
- Usar parámetros con prefijo p\_ para diferenciar de columnas  
- Usar variables locales con prefijo v\_

# CONVENCIONES A SEGUIR

- Nombre del procedure: sp\_\[nombre\_accion\]  
- Parámetros con prefijo p\_  
- Variables locales con prefijo v\_  
- Incluir comentarios en español  
- Incluir registro en audit\_logs

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/STORED\_PROCEDURES.md  
- docs/08-MODULES/\[MODULO\].md

# CRITERIOS DE ACEPTACIÓN

- [ ] El procedure es reversible (tiene DROP si existe)  
- [ ] El manejo de errores está implementado  
- [ ] Las transacciones están implementadas  
- [ ] El registro de auditoría está incluido  
- [ ] Los parámetros y variables siguen convención

\#\#\# Prompt para Generar Vista de Base de Datos

# ROL Y CONTEXTO

Eres un desarrollador experto en MySQL Views especializado en el Sistema SIGC.

# TAREA ESPECÍFICA

Genera la vista de base de datos para \[FUNCIONALIDAD\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Usar sintaxis MySQL 8.0  
- Incluir solo columnas necesarias para reportes  
- Usar JOINs apropiados para relaciones  
- Incluir filtros comunes para multi-tenancy  
- Optimizar para lectura no escritura

# CONVENCIONES A SEGUIR

- Nombre de la vista: v\_\[nombre\_vista\]  
- Incluir parish\_id para filtrado multi-tenant  
- Incluir comentarios en español

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/DATABASE\_SCHEMA.md  
- docs/08-MODULES/\[MODULO\].md

# CRITERIOS DE ACEPTACIÓN

- [ ] La vista es reversible (tiene DROP si existe)  
- [ ] Los JOINs están optimizados  
- [ ] El filtrado por parish\_id está incluido  
- [ ] Las columnas son las necesarias para reportes

\#\#\# Prompt para Generar Índice de Base de Datos

# ROL Y CONTEXTO

Eres un desarrollador experto en MySQL Indexing especializado en optimización de consultas para el Sistema SIGC.

# TAREA ESPECÍFICA

Genera los índices de base de datos para optimizar consultas de \[TABLA\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Usar sintaxis MySQL 8.0  
- Incluir índices simples para columnas de WHERE  
- Incluir índices compuestos para columnas de WHERE múltiples  
- Incluir índices para foreign keys  
- Considerar cardinalidad de columnas

# CONVENCIONES A SEGUIR

- Nombres de índices: idx\_tabla\_columna  
- Índices compuestos: idx\_tabla\_columna1\_columna2  
- Incluir comentarios explicando propósito de cada índice

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/DATABASE\_SCHEMA.md  
- docs/08-MODULES/\[MODULO\].md

# CRITERIOS DE ACEPTACIÓN

- [ ] Los índices cubren columnas de WHERE frecuentes  
- [ ] Los índices compuestos siguen orden de selectividad  
- [ ] Los foreign keys tienen índices  
- [ ] Los nombres siguen convención

\#\# CHECKLIST DE VALIDACIÓN DE CÓDIGO DE BASE DE DATOS GENERADO

Antes de aceptar código de base de datos generado por IA, verificar:

\#\#\# Validación Técnica

\- \[ \] El código sigue convenciones de nomenclatura de SIGC

\- \[ \] Los tipos de datos son correctos según DATABASE\_SCHEMA.md

\- \[ \] Los foreign keys están definidos correctamente

\- \[ \] Los índices están definidos para columnas de búsqueda

\- \[ \] El charset es utf8mb4 y collation utf8mb4\_unicode\_ci

\- \[ \] El motor es InnoDB

\#\#\# Validación de Multi-Tenancy

\- \[ \] parish\_id está incluido en tablas de negocio

\- \[ \] El Global Scope ParishScope está aplicado en modelos

\- \[ \] Las consultas filtran por parish\_id automáticamente

\- \[ \] No hay acceso cruzado entre parroquias

\#\#\# Validación de Integridad

\- \[ \] Las foreign keys tienen on delete apropiado

\- \[ \] Las constraints de unicidad están definidas

\- \[ \] Las constraints de check están implementadas

\- \[ \] Los valores default son apropiados

\#\#\# Validación de Performance

\- \[ \] Los índices están definidos para consultas frecuentes

\- \[ \] No hay consultas N+1 en modelos

\- \[ \] El eager loading está implementado

\- \[ \] Las consultas usan select() explícito

\#\#\# Validación de Seguridad

\- \[ \] Los datos sensibles están encriptados (casts encrypt)

\- \[ \] Los accesos se registran en audit\_logs

\- \[ \] No hay SQL injection (usar binding de parámetros)

\- \[ \] Los permisos están verificados en modelos

\#\#\# Validación de Testing

\- \[ \] Las factories están definidas para el modelo

\- \[ \] Los seeders son idempotentes

\- \[ \] Los tests de base de datos están implementados

\- \[ \] La migración es reversible (down method)

\#\# HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de prompts para base de datos de proyecto SIGC describiendo formato de prompts, prompts por tipo de componente (Migraciones, Modelos, Seeders, Factories, Queries), prompts para casos específicos (Stored Procedures, Views, Índices), y checklist de validación de código generado por IA para Laravel 11 con MySQL 8.0 incluyendo multi-tenancy con parish\_id y Global Scope.  

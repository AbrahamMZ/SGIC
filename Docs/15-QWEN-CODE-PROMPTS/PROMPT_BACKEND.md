## PROMPT\_BACKEND.md \- PROMPTS PARA BACKEND \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona prompts específicos y plantillas para generar código backend de Laravel con Qwen Code o asistentes de IA similares. Cada prompt incluye contexto, requisitos, ejemplos de código esperado, y archivos de referencia. Sirve como guía para desarrolladores que usan IA para acelerar el desarrollo del backend del sistema SIGC asegurando consistencia con la arquitectura, convenciones, y estándares del proyecto.

## ESTRUCTURA DE PROMPTS PARA BACKEND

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

### Prompt para Generar Modelo Eloquent

\# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel 11 especializado en el Sistema Integral de Gestión Catequística (SIGC). El sistema usa PHP 8.2+, MySQL 8.0, y sigue arquitectura multi-tenant con parish\_id.

\# TAREA ESPECÍFICA

Genera el modelo Eloquent para la tabla \[NOMBRE\_TABLA\] del módulo \[NOMBRE\_MÓDULO\].

\# REQUISITOS TÉCNICOS

\- Extender Illuminate\\Database\\Eloquent\\Model

\- Incluir propiedad $table con nombre de tabla

\- Incluir propiedad $fillable con campos asignables masivamente

\- Incluir propiedad $casts para casts de tipos (array, decimal, boolean, datetime)

\- Incluir relaciones belongsTo, hasMany, hasOne según corresponda

\- Incluir Global Scope ParishScope para multi-tenancy

\- Incluir boot() method para observers si aplica

\- Incluir validación de datos en mutators si aplica

\# CONVENCIONES A SEGUIR

\- Nombre del modelo en singular PascalCase (ej. Student, Parish, Sacrament)

\- Nombre de tabla en plural snake\_case (ej. students, parishes, sacraments)

\- Usar tipos estrictos (declare(strict\_types=1))

\- Usar type hints en parámetros y return types

\- Incluir PHPDoc para clases y métodos públicos

\- Seguir PSR-12 para estilo de código

\# ARCHIVOS DE REFERENCIA

\- docs/04-DATABASE/DATABASE\_SCHEMA.md

\- docs/04-DATABASE/ER\_DIAGRAM.md

\- app/Models/Student.php (ejemplo existente)

\- app/Scopes/ParishScope.php

\# EJEMPLO DE CÓDIGO ESPERADO

\`\`\`php

\<?php

declare(strict\_types=1);

namespace App\\Models;

use App\\Scopes\\ParishScope;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;

use Illuminate\\Database\\Eloquent\\Model;

use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class Student extends Model

{

    use HasFactory;

    protected $table \= 'students';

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

    protected $casts \= \[

        'birth\_date' \=\> 'date',

        'current\_level' \=\> 'integer',

        'created\_at' \=\> 'datetime',

        'updated\_at' \=\> 'datetime',

    \];

    protected static function booted(): void

    {

        static::addGlobalScope(new ParishScope());

        static::observe(StudentObserver::class);

    }

    public function parish(): BelongsTo

    {

        return $this-\>belongsTo(Parish::class);

    }

    public function contacts(): HasMany

    {

        return $this-\>hasMany(FamilyContact::class);

    }

    public function documents(): HasMany

    {

        return $this-\>hasMany(Document::class);

    }

    public function getFullNameAttribute(): string

    {

        return "{$this-\>first\_name} {$this-\>last\_name}";

    }

    public function getAgeAttribute(): int

    {

        return $this-\>birth\_date-\>age;

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] El modelo tiene todos los campos de la tabla en $fillable  
- [ ] Los casts de tipos son correctos según DATABASE\_SCHEMA.md  
- [ ] Las relaciones están definidas correctamente  
- [ ] El Global Scope ParishScope está aplicado  
- [ ] Los accessors/mutators siguen convenciones de Laravel  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\#\# Prompt para Generar Controlador

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel 11 especializado en el Sistema Integral de Gestión Catequística (SIGC). El sistema usa PHP 8.2+, MySQL 8.0, y sigue arquitectura MVC con controllers por módulo.

# TAREA ESPECÍFICA

Genera el controlador RESTful para el recurso \[NOMBRE\_RECURSO\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender App\\Http\\Controllers\\Controller  
- Implementar métodos CRUD completos (index, show, create, store, edit, update, destroy)  
- Usar Form Request para validación (crear request separado)  
- Usar Policy para autorización (crear policy separado)  
- Incluir manejo de errores con try-catch  
- Incluir registro en audit\_logs para acciones críticas  
- Usar recursos API para respuestas si es API  
- Incluir pagination para listados

# CONVENCIONES A SEGUIR

- Nombre del controlador en singular PascalCase con sufijo Controller (ej. StudentController)  
- Namespace App\\Http\\Controllers\[Modulo\]  
- Métodos con type hints y return types  
- Incluir PHPDoc para cada método público  
- Usar $this-\>authorize() para políticas  
- Usar redirect()-\>back()-\>with() para mensajes flash  
- Seguir PSR-12 para estilo de código

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/\[MODULO\].md  
- app/Http/Controllers/Students/StudentController.php (ejemplo existente)  
- app/Policies/StudentPolicy.php  
- app/Http/Requests/Students/StoreStudentRequest.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Http\\Controllers\\Students;

use App\\Http\\Controllers\\Controller;

use App\\Http\\Requests\\Students\\StoreStudentRequest;

use App\\Http\\Requests\\Students\\UpdateStudentRequest;

use App\\Models\\Student;

use App\\Services\\AuditService;

use Illuminate\\Http\\RedirectResponse;

use Illuminate\\Http\\Request;

use Illuminate\\View\\View;

class StudentController extends Controller

{

    public function \_\_construct(

        private AuditService $auditService

    ) {}

    public function index(Request $request): View

    {

        $this-\>authorize('viewAny', Student::class);

        $students \= Student::query()

            \-\>with(\['parish', 'contacts'\])

            \-\>filter($request-\>only(\['search', 'level', 'status'\]))

            \-\>paginate(15)

            \-\>withQueryString();

        return view('students.index', compact('students'));

    }

    public function show(Student $student): View

    {

        $this-\>authorize('view', $student);

        $student-\>load(\['contacts', 'documents', 'enrollments'\]);

        $this-\>auditService-\>log('student\_viewed', 'students', $student-\>id);

        return view('students.show', compact('student'));

    }

    public function create(): View

    {

        $this-\>authorize('create', Student::class);

        return view('students.create');

    }

    public function store(StoreStudentRequest $request): RedirectResponse

    {

        $this-\>authorize('create', Student::class);

        try {

            $student \= Student::create($request-\>validated());

            $this-\>auditService-\>log('student\_created', 'students', $student-\>id, \[

                'new\_values' \=\> $student-\>toArray(),

            \]);

            return redirect()

                \-\>route('students.show', $student)

                \-\>with('success', 'Estudiante registrado exitosamente');

        } catch (\\Exception $e) {

            return redirect()

                \-\>back()

                \-\>withInput()

                \-\>with('error', 'Error al registrar estudiante: ' . $e-\>getMessage());

        }

    }

    public function edit(Student $student): View

    {

        $this-\>authorize('update', $student);

        return view('students.edit', compact('student'));

    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse

    {

        $this-\>authorize('update', $student);

        try {

            $oldValues \= $student-\>toArray();

            $student-\>update($request-\>validated());

            $this-\>auditService-\>log('student\_updated', 'students', $student-\>id, \[

                'old\_values' \=\> $oldValues,

                'new\_values' \=\> $student-\>fresh()-\>toArray(),

            \]);

            return redirect()

                \-\>route('students.show', $student)

                \-\>with('success', 'Estudiante actualizado exitosamente');

        } catch (\\Exception $e) {

            return redirect()

                \-\>back()

                \-\>withInput()

                \-\>with('error', 'Error al actualizar estudiante: ' . $e-\>getMessage());

        }

    }

    public function destroy(Student $student): RedirectResponse

    {

        $this-\>authorize('delete', $student);

        try {

            $studentName \= $student-\>full\_name;

            $student-\>delete();

            $this-\>auditService-\>log('student\_deleted', 'students', $student-\>id, \[

                'student\_name' \=\> $studentName,

            \]);

            return redirect()

                \-\>route('students.index')

                \-\>with('success', 'Estudiante eliminado exitosamente');

        } catch (\\Exception $e) {

            return redirect()

                \-\>back()

                \-\>with('error', 'Error al eliminar estudiante: ' . $e-\>getMessage());

        }

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] Todos los métodos CRUD están implementados  
- [ ] La validación usa Form Request separado  
- [ ] La autorización usa Policy separado  
- [ ] Las acciones críticas se registran en audit\_logs  
- [ ] El manejo de errores es adecuado con try-catch  
- [ ] Los mensajes flash son informativos para el usuario  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\#\# Prompt para Generar Form Request

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel 11 especializado en validación de datos para el Sistema Integral de Gestión Catequística (SIGC).

# TAREA ESPECÍFICA

Genera el Form Request para \[ACCIÓN\] del recurso \[NOMBRE\_RECURSO\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Illuminate\\Foundation\\Http\\FormRequest  
- Implementar método authorize() para permisos  
- Implementar método rules() para reglas de validación  
- Implementar método messages() para mensajes personalizados en español  
- Implementar método attributes() para nombres de atributos en español  
- Incluir validaciones específicas de SIGC (edad mínima, parish\_id, etc.)  
- Usar reglas de validación de Laravel 11

# CONVENCIONES A SEGUIR

- Nombre del request en singular PascalCase con sufijo Request (ej. StoreStudentRequest)  
- Namespace App\\Http\\Requests\[Modulo\]  
- Mensajes de error en español de México  
- Nombres de atributos en español  
- Usar validaciones de Laravel 11 (ej. required, string, max, unique, etc.)

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/\[MODULO\].md  
- docs/04-DATABASE/DATABASE\_SCHEMA.md  
- app/Http/Requests/Students/StoreStudentRequest.php (ejemplo existente)  
- resources/lang/es/validation.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Http\\Requests\\Students;

use App\\Models\\Student;

use Illuminate\\Foundation\\Http\\FormRequest;

use Illuminate\\Validation\\Rule;

class StoreStudentRequest extends FormRequest

{

    public function authorize(): bool

    {

        return $this-\>user()-\>can('create', Student::class);

    }

    public function rules(): array

    {

        return \[

            'parish\_id' \=\> \['required', 'exists:parishes,id'\],

            'first\_name' \=\> \['required', 'string', 'max:100'\],

            'last\_name' \=\> \['required', 'string', 'max:100'\],

            'birth\_date' \=\> \[

                'required',

                'date',

                'before:' . now()-\>subYears(4)-\>format('Y-m-d'),

            \],

            'gender' \=\> \['nullable', Rule::in(\['M', 'F'\])\],

            'address' \=\> \['nullable', 'string', 'max:500'\],

            'blood\_type' \=\> \['nullable', 'string', 'max:10'\],

            'allergies' \=\> \['nullable', 'string'\],

            'medical\_conditions' \=\> \['nullable', 'string'\],

            'photo' \=\> \['nullable', 'image', 'max:2048'\],

            'contacts' \=\> \['required', 'array', 'min:1'\],

            'contacts.\*.relationship' \=\> \['required', Rule::in(\['father', 'mother', 'godfather', 'godmother', 'guardian'\])\],

            'contacts.\*.full\_name' \=\> \['required', 'string', 'max:255'\],

            'contacts.\*.phone' \=\> \['required', 'string', 'max:20'\],

            'contacts.\*.whatsapp\_enabled' \=\> \['boolean'\],

            'contacts.\*.email' \=\> \['nullable', 'email', 'max:255'\],

            'contacts.\*.is\_primary' \=\> \['boolean'\],

        \];

    }

    public function messages(): array

    {

        return \[

            'parish\_id.required' \=\> 'La parroquia es requerida.',

            'parish\_id.exists' \=\> 'La parroquia seleccionada no existe.',

            'first\_name.required' \=\> 'El nombre es requerido.',

            'first\_name.max' \=\> 'El nombre no debe exceder 100 caracteres.',

            'last\_name.required' \=\> 'Los apellidos son requeridos.',

            'birth\_date.required' \=\> 'La fecha de nacimiento es requerida.',

            'birth\_date.before' \=\> 'El estudiante debe tener al menos 4 años de edad.',

            'contacts.required' \=\> 'Debe registrar al menos un contacto familiar.',

            'contacts.\*.phone.required' \=\> 'El teléfono del contacto es requerido.',

            'contacts.\*.email.email' \=\> 'El email del contacto debe ser válido.',

        \];

    }

    public function attributes(): array

    {

        return \[

            'parish\_id' \=\> 'parroquia',

            'first\_name' \=\> 'nombre',

            'last\_name' \=\> 'apellidos',

            'birth\_date' \=\> 'fecha de nacimiento',

            'gender' \=\> 'género',

            'address' \=\> 'dirección',

            'blood\_type' \=\> 'tipo de sangre',

            'allergies' \=\> 'alergias',

            'medical\_conditions' \=\> 'condiciones médicas',

            'photo' \=\> 'fotografía',

            'contacts' \=\> 'contactos familiares',

            'contacts.\*.relationship' \=\> 'parentesco',

            'contacts.\*.full\_name' \=\> 'nombre completo',

            'contacts.\*.phone' \=\> 'teléfono',

            'contacts.\*.email' \=\> 'correo electrónico',

        \];

    }

    protected function prepareForValidation(): void

    {

        // Asignar parish\_id del usuario si no se proporciona

        if (\!$this-\>has('parish\_id') && $this-\>user()-\>parish\_id) {

            $this-\>merge(\['parish\_id' \=\> $this-\>user()-\>parish\_id\]);

        }

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] El método authorize() verifica permisos correctamente  
- [ ] Todas las reglas de validación están definidas  
- [ ] Los mensajes de error están en español de México  
- [ ] Los nombres de atributos están en español  
- [ ] Las validaciones específicas de SIGC están incluidas (edad, parish\_id)  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\#\# Prompt para Generar Policy

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel 11 especializado en autorización para el Sistema Integral de Gestión Catequística (SIGC).

# TAREA ESPECÍFICA

Genera la Policy para el recurso \[NOMBRE\_RECURSO\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Illuminate\\Auth\\Access\\Authorizable o usar trait Authorizable  
- Implementar métodos para cada acción (viewAny, view, create, update, delete)  
- Usar lógica de autorización basada en roles y parish\_id  
- Incluir comentarios PHPDoc para cada método  
- Seguir convenciones de nomenclatura de Laravel

# CONVENCIONES A SEGUIR

- Nombre de la policy en singular PascalCase con sufijo Policy (ej. StudentPolicy)  
- Namespace App\\Policies  
- Métodos con type hints para User y modelo correspondiente  
- Retornar booleano de cada método  
- Usar lógica de multi-tenancy (parish\_id) en autorización

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/\[MODULO\].md  
- config/permissions.php  
- app/Policies/StudentPolicy.php (ejemplo existente)  
- app/Models/User.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Policies;

use App\\Models\\Student;

use App\\Models\\User;

class StudentPolicy

{

    /\*\*

     \* Determinar si el usuario puede ver cualquier estudiante.

     \*/

    public function viewAny(User $user): bool

    {

        // Super admin y diocesan admin pueden ver todos

        if (in\_array($user-\>role, \['super\_admin', 'diocesan\_admin'\])) {

            return true;

        }

        // Parish admin, catechist, treasurer pueden ver de su parroquia

        if (in\_array($user-\>role, \['parish\_admin', 'catechist', 'treasurer'\])) {

            return $user-\>parish\_id \!== null;

        }

        // Parent solo puede ver sus hijos (se valida en view)

        return $user-\>role \=== 'parent';

    }

    /\*\*

     \* Determinar si el usuario puede ver un estudiante específico.

     \*/

    public function view(User $user, Student $student): bool

    {

        // Super admin puede ver todos

        if ($user-\>role \=== 'super\_admin') {

            return true;

        }

        // Diocesan admin puede ver todos en modo lectura

        if ($user-\>role \=== 'diocesan\_admin') {

            return true;

        }

        // Parish admin puede ver de su parroquia

        if ($user-\>role \=== 'parish\_admin') {

            return $user-\>parish\_id \=== $student-\>parish\_id;

        }

        // Catechist puede ver estudiantes de sus grupos

        if ($user-\>role \=== 'catechist') {

            return $user-\>parish\_id \=== $student-\>parish\_id;

        }

        // Treasurer puede ver para fines financieros

        if ($user-\>role \=== 'treasurer') {

            return $user-\>parish\_id \=== $student-\>parish\_id;

        }

        // Parent solo puede ver sus propios hijos

        if ($user-\>role \=== 'parent') {

            return $student-\>contacts()-\>where('user\_id', $user-\>id)-\>exists();

        }

        return false;

    }

    /\*\*

     \* Determinar si el usuario puede crear estudiantes.

     \*/

    public function create(User $user): bool

    {

        return in\_array($user-\>role, \['parish\_admin', 'catechist'\]);

    }

    /\*\*

     \* Determinar si el usuario puede actualizar un estudiante específico.

     \*/

    public function update(User $user, Student $student): bool

    {

        // Super admin puede actualizar todos

        if ($user-\>role \=== 'super\_admin') {

            return true;

        }

        // Parish admin puede actualizar de su parroquia

        if ($user-\>role \=== 'parish\_admin') {

            return $user-\>parish\_id \=== $student-\>parish\_id;

        }

        // Catechist puede actualizar estudiantes de sus grupos

        if ($user-\>role \=== 'catechist') {

            return $user-\>parish\_id \=== $student-\>parish\_id;

        }

        return false;

    }

    /\*\*

     \* Determinar si el usuario puede eliminar un estudiante específico.

     \*/

    public function delete(User $user, Student $student): bool

    {

        // Solo parish\_admin y super\_admin pueden eliminar

        return in\_array($user-\>role, \['parish\_admin', 'super\_admin'\])

            && $user-\>parish\_id \=== $student-\>parish\_id;

    }

    /\*\*

     \* Determinar si el usuario puede transferir un estudiante.

     \*/

    public function transfer(User $user, Student $student): bool

    {

        // Solo parish\_admin puede transferir estudiantes

        return $user-\>role \=== 'parish\_admin'

            && $user-\>parish\_id \=== $student-\>parish\_id;

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] Todos los métodos de policy están implementados (viewAny, view, create, update, delete)  
- [ ] La lógica de autorización considera todos los roles  
- [ ] La lógica de multi-tenancy (parish\_id) está implementada  
- [ ] Los métodos tienen PHPDoc completo  
- [ ] Los type hints son correctos  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\#\# Prompt para Generar Servicio de Dominio

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel 11 especializado en servicios de dominio para el Sistema Integral de Gestión Catequística (SIGC).

# TAREA ESPECÍFICA

Genera el servicio de dominio para \[FUNCIONALIDAD\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Clase PHP en namespace App\\Services  
- Métodos públicos para operaciones de negocio  
- Inyección de dependencias mediante constructor  
- Manejo de excepciones personalizado si aplica  
- Registro en audit\_logs para operaciones críticas  
- Retorno de tipos definidos (no mixed)

# CONVENCIONES A SEGUIR

- Nombre del servicio en singular PascalCase con sufijo Service (ej. ComplianceCalculationService)  
- Namespace App\\Services  
- Métodos con type hints y return types  
- Incluir PHPDoc para clase y métodos públicos  
- Usar exceptions personalizadas para errores de negocio  
- Seguir principio de responsabilidad única

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/\[MODULO\].md  
- app/Services/ComplianceCalculationService.php (ejemplo existente)  
- config/sigc.php (para umbrales y configuraciones)

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Services;

use App\\Models\\Student;

use App\\Models\\ComplianceResult;

use App\\Models\\Enrollment;

use App\\Services\\AuditService;

use Illuminate\\Support\\Facades\\DB;

use Exception;

class ComplianceCalculationService

{

    public function \_\_construct(

        private AuditService $auditService

    ) {}

    /\*\*

     \* Calcular cumplimiento de un estudiante para un nivel y año.

     \*

     \* @param Student $student Estudiante a calcular

     \* @param int $level Nivel académico

     \* @param int $year Año catequístico

     \* @return ComplianceResult Resultado del cálculo

     \* @throws Exception Si hay error en el cálculo

     \*/

    public function calculate(

        Student $student,

        int $level,

        int $year

    ): ComplianceResult {

        return DB::transaction(function () use ($student, $level, $year) {

            // Obtener inscripción del estudiante

            $enrollment \= Enrollment::where('student\_id', $student-\>id)

                \-\>where('level\_id', $level)

                \-\>where('academic\_year', $year)

                \-\>firstOrFail();

            // Calcular porcentajes por categoría

            $classScore \= $this-\>calculateClassScore($enrollment);

            $massScore \= $this-\>calculateMassScore($enrollment);

            $retreatScore \= $this-\>calculateRetreatScore($enrollment);

            // Calcular porcentaje total ponderado

            $totalPercentage \= $this-\>calculateTotalPercentage(

                $classScore,

                $massScore,

                $retreatScore

            );

            // Determinar estado de cumplimiento

            $complianceStatus \= $this-\>determineComplianceStatus($totalPercentage);

            // Determinar elegibilidad sacramental

            $sacramentEligible \= $complianceStatus \=== 'approved';

            // Crear o actualizar resultado

            $result \= ComplianceResult::updateOrCreate(

                \[

                    'student\_id' \=\> $student-\>id,

                    'academic\_level' \=\> $level,

                    'academic\_year' \=\> $year,

                \],

                \[

                    'parish\_id' \=\> $student-\>parish\_id,

                    'enrollment\_id' \=\> $enrollment-\>id,

                    'class\_score' \=\> $classScore\['earned'\],

                    'class\_max\_score' \=\> $classScore\['max'\],

                    'mass\_ordinary\_score' \=\> $massScore\['ordinary'\]\['earned'\],

                    'mass\_precept\_score' \=\> $massScore\['precept'\]\['earned'\],

                    'retreat\_score' \=\> $retreatScore\['earned'\],

                    'total\_percentage' \=\> $totalPercentage,

                    'compliance\_status' \=\> $complianceStatus,

                    'sacrament\_eligible' \=\> $sacramentEligible,

                    'calculated\_at' \=\> now(),

                \]

            );

            // Registrar en auditoría

            $this-\>auditService-\>log('compliance\_calculated', 'compliance\_results', $result-\>id, \[

                'student\_id' \=\> $student-\>id,

                'level' \=\> $level,

                'year' \=\> $year,

                'total\_percentage' \=\> $totalPercentage,

                'status' \=\> $complianceStatus,

            \]);

            return $result;

        });

    }

    /\*\*

     \* Calcular puntaje de clases.

     \*/

    private function calculateClassScore(Enrollment $enrollment): array

    {

        // Implementación específica

        return \['earned' \=\> 85.00, 'max' \=\> 100.00\];

    }

    /\*\*

     \* Calcular puntaje de misas.

     \*/

    private function calculateMassScore(Enrollment $enrollment): array

    {

        // Implementación específica

        return \[

            'ordinary' \=\> \['earned' \=\> 90.00, 'max' \=\> 100.00\],

            'precept' \=\> \['earned' \=\> 80.00, 'max' \=\> 100.00\],

        \];

    }

    /\*\*

     \* Calcular puntaje de retiros.

     \*/

    private function calculateRetreatScore(Enrollment $enrollment): array

    {

        // Implementación específica

        return \['earned' \=\> 95.00, 'max' \=\> 100.00\];

    }

    /\*\*

     \* Calcular porcentaje total ponderado.

     \*/

    private function calculateTotalPercentage(

        array $classScore,

        array $massScore,

        array $retreatScore

    ): float {

        // Pesos configurados en config/sigc.php

        $weights \= config('sigc.compliance.weights');

        $classPercentage \= ($classScore\['earned'\] / $classScore\['max'\]) \* $weights\['class'\];

        $massPercentage \= (($massScore\['ordinary'\]\['earned'\] \+ $massScore\['precept'\]\['earned'\]) / 200\) \* ($weights\['mass\_ordinary'\] \+ $weights\['mass\_precept'\]);

        $retreatPercentage \= ($retreatScore\['earned'\] / $retreatScore\['max'\]) \* $weights\['retreat'\];

        return round($classPercentage \+ $massPercentage \+ $retreatPercentage, 2);

    }

    /\*\*

     \* Determinar estado de cumplimiento basado en umbrales.

     \*/

    private function determineComplianceStatus(float $percentage): string

    {

        $thresholds \= config('sigc.compliance.thresholds');

        if ($percentage \>= $thresholds\['approved'\]) {

            return 'approved';

        }

        if ($percentage \>= $thresholds\['special\_review'\]) {

            return 'special\_review';

        }

        if ($percentage \>= $thresholds\['recovery'\]) {

            return 'recovery';

        }

        return 'failed';

    }

}

# CRITERIOS DE ACEPTACIÓN

- [ ] El servicio tiene una sola responsabilidad clara  
- [ ] Los métodos tienen type hints y return types  
- [ ] La inyección de dependencias está implementada  
- [ ] El manejo de transacciones es correcto  
- [ ] El registro en audit\_logs está implementado  
- [ ] Los métodos privados están bien encapsulados  
- [ ] El código pasa PHPStan nivel 5 sin errores  
- [ ] El código sigue PSR-12 de estilo

\#\# PROMPTS PARA CASOS ESPECÍFICOS

\#\#\# Prompt para Generar Migración con Foreign Keys

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Migrations especializado en el Sistema SIGC con arquitectura multi-tenant.

# TAREA ESPECÍFICA

Genera migración para crear la tabla \[NOMBRE\_TABLA\] con foreign keys apropiadas.

# REQUISITOS TÉCNICOS

- Usar Schema::create() con Blueprint  
- Incluir id como primary key  
- Incluir parish\_id como foreign key para multi-tenancy  
- Incluir timestamps (created\_at, updated\_at)  
- Definir foreign keys con on delete apropiado  
- Incluir índices para columnas frecuentes en WHERE  
- Usar tipos de datos correctos según DATABASE\_SCHEMA.md

# CONVENCIONES A SEGUIR

- Nombre de archivo: YYYY\_MM\_DD\_HHMMSS\_create\_\[tabla\]\_table.php  
- Nombre de clase: Create\[Tabla\]Table  
- Foreign keys con nombres explícitos (fk\_tabla\_columna\_referencia)  
- Índices con nombres explícitos (idx\_tabla\_columna)  
- Usar utf8mb4 charset y collation

# ARCHIVOS DE REFERENCIA

- docs/04-DATABASE/DATABASE\_SCHEMA.md  
- docs/04-DATABASE/ER\_DIAGRAM.md  
- database/migrations/2026\_08\_01\_000003\_create\_students\_table.php (ejemplo)

# CRITERIOS DE ACEPTACIÓN

- [ ] La migración es reversible (método down implementado)  
- [ ] Los foreign keys tienen on delete apropiado  
- [ ] Los índices están definidos para columnas de búsqueda  
- [ ] El charset y collation son utf8mb4\_unicode\_ci  
- [ ] La migración sigue convenciones de Laravel 11

\#\#\# Prompt para Generar Test Unitario

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Testing especializado en el Sistema SIGC.

# TAREA ESPECÍFICA

Genera test unitario para \[CLASE\_O\_METODO\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Tests\\TestCase  
- Usar RefreshDatabase trait para base de datos limpia  
- Usar factories para crear datos de prueba  
- Aserciones claras y específicas  
- Coverage de casos exitosos y de error  
- Seguir convenciones de nomenclatura de tests

# CONVENCIONES A SEGUIR

- Nombre de la clase de test: \[Clase\]Test  
- Namespace Tests\\Unit o Tests\\Feature según corresponda  
- Métodos de test con prefijo test\_ o atributo \#\[Test\]  
- Mensajes de aserción en español  
- Organizar tests en grupos (create, update, delete, etc.)

# ARCHIVOS DE REFERENCIA

- docs/10-TESTING/UNIT\_TESTS.md  
- tests/Unit/Models/StudentTest.php (ejemplo existente)  
- database/factories/StudentFactory.php

# CRITERIOS DE ACEPTACIÓN

- [ ] El test cubre caso exitoso  
- [ ] El test cubre casos de error  
- [ ] Las aserciones son claras y específicas  
- [ ] El test usa factories para datos  
- [ ] El test es independiente de otros tests  
- [ ] El nombre del test describe lo que prueba

\#\# CHECKLIST DE VALIDACIÓN DE CÓDIGO GENERADO

Antes de aceptar código generado por IA, verificar:

\#\#\# Validación Técnica

\- \[ \] El código sigue convenciones de nomenclatura de SIGC

\- \[ \] Los type hints están definidos correctamente

\- \[ \] Los return types están definidos

\- \[ \] El código pasa PHPStan nivel 5 sin errores

\- \[ \] El código sigue PSR-12 de estilo

\#\#\# Validación de Seguridad

\- \[ \] La validación de datos está implementada

\- \[ \] La autorización está implementada (Policy)

\- \[ \] Los datos sensibles están protegidos

\- \[ \] No hay credenciales hardcodeadas

\- \[ \] Las queries usan binding de parámetros (no concatenación)

\#\#\# Validación de Multi-Tenancy

\- \[ \] El Global Scope ParishScope está aplicado

\- \[ \] Las consultas filtran por parish\_id

\- \[ \] No hay acceso cruzado entre parroquias

\- \[ \] Los foreign keys incluyen parish\_id cuando corresponde

\#\#\# Validación de Auditoría

\- \[ \] Las acciones críticas se registran en audit\_logs

\- \[ \] Los old\_values y new\_values se capturan en updates

\- \[ \] El user\_id se registra correctamente

\- \[ \] El timestamp se registra correctamente

\#\#\# Validación de Testing

\- \[ \] El código tiene tests unitarios asociados

\- \[ \] La cobertura es mayor a 80% para código crítico

\- \[ \] Los tests pasan en ambiente de testing

\- \[ \] Los tests cubren casos de error

\#\# HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de prompts para backend de proyecto SIGC describiendo formato de prompts, prompts por tipo de componente (Modelo, Controlador, Form Request, Policy, Servicio), prompts para casos específicos (Migraciones, Tests), y checklist de validación de código generado por IA para Laravel 11 con MySQL 8.0.  

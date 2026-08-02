## CONTEXT\_GENERAL.md \- CONTEXTO GENERAL PARA QWEN CODE \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona el contexto general necesario para que Qwen Code o cualquier asistente de IA entienda el proyecto SIGC y pueda generar código consistente con la arquitectura, estándares, y requisitos del sistema. Sirve como punto de entrada principal para desarrollo asistido por IA asegurando que todo el código generado siga las convenciones, patrones de diseño, y reglas de negocio establecidas.

## VISIÓN GENERAL DEL PROYECTO

### Nombre del Sistema

Sistema Integral de Gestión Catequística (SIGC)

### Descripción

SIGC es una plataforma web multi-parroquia desarrollada con PHP Laravel 11 y MySQL 8.0 que digitaliza la gestión de formación catequística desde Kinder (4 años) hasta Confirmación (12 años). El sistema permite gestionar expedientes de catequizandos, control de asistencias con QR, evaluaciones académicas parametrizables, transparencia financiera, y portabilidad de expedientes entre las 84 parroquias de una Diócesis.

### Stack Tecnológico

| Componente | Tecnología | Versión |
| :---- | :---- | :---- |
| Backend | PHP | 8.2+ |
| Framework | Laravel | 11.x |
| Base de Datos | MySQL | 8.0+ |
| Frontend | Blade \+ Livewire | 3.x |
| Estilos | TailwindCSS | 3.x |
| JavaScript | Alpine.js | 3.x |
| Autenticación | Laravel Sanctum | 3.x |
| Caché | Redis | 6.0+ |
| Colas | Laravel Queues | Con Redis |
| PDFs | DomPDF | 2.x |
| QR Codes | Endroid/QR-Code | 4.x |

### Modelo Multi-Tenant

El sistema implementa multi-tenancy lógico mediante columna parish\_id en todas las tablas de datos de negocio. Cada parroquia es un tenant aislado mediante Laravel Global Scope que filtra automáticamente todas las consultas por parish\_id del usuario autenticado. Los super\_admin pueden omitir el scope para funciones administrativas.

## ARQUITECTURA DEL SISTEMA

### Patrón de Diseño

El sistema sigue el patrón Modelo-Vista-Controlador (MVC) de Laravel con las siguientes capas:

┌─────────────────────────────────────────────────────────────────┐

│                         PRESENTACIÓN                              │

│  Blade Templates \+ Livewire Components \+ TailwindCSS \+ Alpine.js │

└─────────────────────────────────────────────────────────────────┘

                              ↓

┌─────────────────────────────────────────────────────────────────┐

│                         APLICACIÓN                                │

│  Controllers \+ Form Requests \+ Services \+ Jobs \+ Events         │

└─────────────────────────────────────────────────────────────────┘

                              ↓

┌─────────────────────────────────────────────────────────────────┐

│                         DOMINIO                                   │

│  Models \+ Policies \+ Scopes \+ Rules \+ Validators                │

└─────────────────────────────────────────────────────────────────┘

                              ↓

┌─────────────────────────────────────────────────────────────────┐

│                         INFRAESTRUCTURA                           │

│  Database (MySQL) \+ Cache (Redis) \+ Storage (S3/Local)          │

└─────────────────────────────────────────────────────────────────┘

### Estructura de Carpetas

sigc/

├── app/

│   ├── Console/Commands/          \# Comandos Artisan personalizados

│   ├── Events/                    \# Eventos del sistema

│   ├── Exceptions/                \# Excepciones personalizadas

│   ├── Http/

│   │   ├── Controllers/           \# Controladores por módulo

│   │   │   ├── Auth/

│   │   │   ├── Parishes/

│   │   │   ├── Students/

│   │   │   ├── Academic/

│   │   │   ├── Attendance/

│   │   │   ├── Evaluations/

│   │   │   ├── Compliance/

│   │   │   ├── Sacraments/

│   │   │   ├── Finance/

│   │   │   ├── Inventory/

│   │   │   ├── Documents/

│   │   │   ├── Reports/

│   │   │   ├── Communication/

│   │   │   └── Audit/

│   │   ├── Middleware/            \# Middleware personalizado

│   │   ├── Requests/              \# Form Request Validation

│   │   └── Resources/             \# API Resources

│   ├── Listeners/                 \# Event Listeners

│   ├── Models/                    \# Modelos Eloquent

│   ├── Policies/                  \# Políticas de autorización

│   ├── Providers/                 \# Service Providers

│   ├── Rules/                     \# Reglas de validación personalizadas

│   ├── Scopes/                    \# Global Scopes (ParishScope)

│   └── Services/                  \# Servicios de dominio

├── bootstrap/

├── config/                        \# Archivos de configuración

├── database/

│   ├── factories/                 \# Factories para testing

│   ├── migrations/                \# Migraciones de base de datos

│   └── seeders/                   \# Seeders de datos iniciales

├── docs/                          \# Documentación del proyecto

├── public/

├── resources/

│   ├── css/

│   ├── js/

│   └── views/                     \# Vistas Blade

│       ├── auth/

│       ├── parishes/

│       ├── students/

│       ├── academic/

│       ├── attendance/

│       ├── evaluations/

│       ├── compliance/

│       ├── sacraments/

│       ├── finance/

│       ├── inventory/

│       ├── documents/

│       ├── reports/

│       ├── communication/

│       ├── audit/

│       └── layouts/

├── routes/

│   ├── api.php                    \# Rutas de API

│   ├── web.php                    \# Rutas web

│   └── console.php                \# Rutas de consola

├── storage/

├── tests/

│   ├── Feature/

│   └── Unit/

└── vendor/

## CONVENCIONES DE CÓDIGO

### Nomenclatura de Modelos

Los modelos siguen convención singular PascalCase coincidiendo con nombre de tabla en plural snake\_case:

// Modelo

app/Models/Student.php

// Tabla

students

// Uso

use App\\Models\\Student;

$students \= Student::where('parish\_id', $parishId)-\>get();

### Nomenclatura de Controladores

Los controladores siguen convención singular PascalCase con sufijo Controller:

// Controlador

app/Http/Controllers/Students/StudentController.php

// Rutas

Route::resource('students', StudentController::class);

// Métodos

index(), show(), create(), store(), edit(), update(), destroy()

### Nomenclatura de Vistas

Las vistas siguen estructura de carpetas por módulo con nombres snake\_case:

resources/views/students/index.blade.php

resources/views/students/show.blade.php

resources/views/students/create.blade.php

resources/views/students/edit.blade.php

### Nomenclatura de Migraciones

Las migraciones siguen formato YYYY\_MM\_DD\_HHMMSS\_description.php:

database/migrations/2026\_08\_01\_000001\_create\_parishes\_table.php

database/migrations/2026\_08\_01\_000002\_create\_users\_table.php

database/migrations/2026\_08\_01\_000003\_create\_students\_table.php

### Nomenclatura de Seeders

Los seeders siguen convención singular PascalCase con sufijo Seeder:

database/seeders/ParishSeeder.php

database/seeders/UserSeeder.php

database/seeders/StudentSeeder.php

database/seeders/AcademicLevelSeeder.php

## PATRONES DE DISEÑO IMPLEMENTADOS

### Repository Pattern (Opcional para Consultas Complejas)

interface StudentRepositoryInterface

{

    public function getAllByParish(int $parishId);

    public function findById(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

}

class EloquentStudentRepository implements StudentRepositoryInterface

{

    public function \_\_construct(private Student $model) {}

    

    public function getAllByParish(int $parishId)

    {

        return $this-\>model-\>where('parish\_id', $parishId)-\>get();

    }

}

### Service Layer (Para Lógica de Negocio Compleja)

class ComplianceCalculationService

{

    public function calculate(Student $student, int $level, int $year): ComplianceResult

    {

        // Lógica compleja de cálculo de cumplimiento

    }

}

### Observer Pattern (Para Auditoría Automática)

class StudentObserver

{

    public function created(Student $student)

    {

        AuditLog::create(\[

            'action' \=\> 'student\_created',

            'table\_name' \=\> 'students',

            'record\_id' \=\> $student-\>id,

            'new\_values' \=\> $student-\>toArray(),

        \]);

    }

}

### Policy Pattern (Para Autorización)

class StudentPolicy

{

    public function view(User $user, Student $student)

    {

        return $user-\>parish\_id \=== $student-\>parish\_id 

            || $user-\>role \=== 'super\_admin';

    }

    

    public function create(User $user)

    {

        return in\_array($user-\>role, \['parish\_admin', 'catechist'\]);

    }

}

## REGLAS DE NEGOCIO CRÍTICAS

### Estructura Académica

El sistema tiene 10 niveles académicos numerados del 0 al 9:

| Nivel | Nombre | Tipo | Edad Mínima | Sacramento |
| :---: | :---- | :---- | :---: | :---- |
| 0 | Kinder Catequético | kinder | 4 | No |
| 1-4 | Proceso | process | 7-9 | No |
| 5 | Pre-Comunión | process\_mandatory | 9 | Requisito para Comunión |
| 6 | Primera Comunión | sacrament | 9 | Primera Comunión |
| 7 | Post-Comunión | process | 10-12 | No |
| 8 | Pre-Confirmación | process\_mandatory | 12 | Requisito para Confirmación |
| 9 | Confirmación | sacrament | 12 | Confirmación |

### Umbrales de Cumplimiento

| Porcentaje | Estado | Acción |
| :---- | :---- | :---- |
| \< 50% | failed | No aprobado, debe repetir nivel |
| 50-70% | recovery | Proceso de recuperación automático |
| 70-90% | special\_review | Revisión especial por Párroco |
| ≥ 90% | approved | Aprobado automático, elegible para sacramento |

### Prerequisitos Sacramentales

- Primera Comunión requiere Nivel 5 aprobado con 90%+ de cumplimiento  
- Confirmación requiere Nivel 8 aprobado con 90%+ de cumplimiento  
- Confirmación requiere Primera Comunión recibida previamente (validado en sistema)  
- No se puede saltar niveles sacramentales (5, 6, 8, 9\)

### Protección de Datos de Menores

- Consentimiento parental obligatorio antes de registrar cualquier dato de menor  
- Todos los accesos a datos de menores se registran en audit\_access\_logs  
- Datos sensibles encriptados con AES-256 en base de datos  
- Retención de 5 años después de mayoría de edad o graduación  
- Datos sacramentales se retienen permanentemente por Derecho Canónico

## CONFIGURACIÓN DE ENTORNO

### Variables Críticas

\# Aplicación

APP\_NAME="SIGC Catequesis"

APP\_ENV=local

APP\_KEY=

APP\_URL=http://localhost:8000

APP\_DEBUG=true

\# Base de Datos

DB\_CONNECTION=mysql

DB\_HOST=127.0.0.1

DB\_PORT=3306

DB\_DATABASE=sigc\_local

DB\_USERNAME=sigc\_user

DB\_PASSWORD=

\# Caché

CACHE\_DRIVER=file

REDIS\_HOST=127.0.0.1

REDIS\_PORT=6379

\# Sesión

SESSION\_DRIVER=file

SESSION\_LIFETIME=1440

\# Colas

QUEUE\_CONNECTION=sync

\# Correo

MAIL\_MAILER=log

\# SIGC Específico

DIOCESIS\_NAME="Diócesis de San José"

DIOCESIS\_CODE=DIO001

AUDIT\_ENABLED=true

AUDIT\_RETENTION\_DAYS=365

## SEGURIDAD

### Autenticación

- Laravel Sanctum para autenticación API  
- Tokens expiran en 24 horas  
- Refresh token disponible  
- Bloqueo de cuenta después de 5 intentos fallidos

### Autorización

- Laravel Policies para autorización granular  
- Roles: super\_admin, diocesan\_admin, parish\_admin, catechist, treasurer, parent  
- Permisos configurados en config/permissions.php  
- Row Level Security mediante Global Scope por parish\_id

### Protección de Datos

- HTTPS obligatorio en producción  
- Datos sensibles encriptados con AES-256  
- Rate limiting: 60 peticiones/minuto por usuario  
- CSRF protection habilitado en todos los formularios  
- XSS protection mediante escape automático en Blade

## TESTING

### Estructura de Tests

tests/

├── Feature/

│   ├── Auth/

│   │   ├── LoginTest.php

│   │   └── RegisterTest.php

│   ├── Students/

│   │   ├── StudentCrudTest.php

│   │   └── StudentTransferTest.php

│   └── ...

└── Unit/

    ├── Models/

    │   └── StudentTest.php

    └── Services/

        └── ComplianceCalculationServiceTest.php

### Comandos de Testing

\# Ejecutar todos los tests

php artisan test

\# Ejecutar tests específicos

php artisan test \--filter StudentTest

\# Ejecutar con coverage

php artisan test \--coverage

\# Ejecutar tests en paralelo

php artisan test \--parallel

### Cobertura Mínima Requerida

- 80% en módulos críticos (Auth, Students, Sacraments, Finance)  
- 70% en módulos secundarios  
- 100% en reglas de negocio críticas (cálculo de cumplimiento, elegibilidad sacramental)

## DESPLIEGUE

### Ambientes

| Ambiente | URL | Propósito |
| :---- | :---- | :---- |
| Desarrollo | [http://localhost:8000](http://localhost:8000) | Desarrollo local |
| Staging | [https://staging.sigc.parroquia.mx](https://staging.sigc.parroquia.mx) | Pruebas antes de producción |
| Producción | [https://sigc.parroquia.mx](https://sigc.parroquia.mx) | Producción real |

### Pipeline CI/CD

1. Push a rama feature → Ejecuta tests unitarios  
2. Pull Request a develop → Ejecuta tests de integración  
3. Merge a staging → Deploy automático a staging  
4. Pull Request a main → Requiere 2 approvals \+ tests E2E  
5. Merge a main → Deploy automático a producción con aprobación manual

### Comandos de Deploy

\# Modo mantenimiento

php artisan down

\# Actualizar código

git pull origin main

\# Instalar dependencias

composer install \--no-dev \--optimize-autoloader

npm install && npm run build

\# Migraciones

php artisan migrate \--force

\# Caché

php artisan config:cache

php artisan route:cache

php artisan view:cache

\# Permisos

chown \-R www-data:www-data storage bootstrap/cache

chmod \-R 775 storage bootstrap/cache

\# Reiniciar servicios

systemctl restart php8.2-fpm

systemctl restart sigc-queue

\# Modo normal

php artisan up

## MÓDULOS DEL SISTEMA

### Lista de Módulos

| Módulo | Descripción | Estado |
| :---- | :---- | :---- |
| Auth | Autenticación y gestión de usuarios | ✅ Documentado |
| Parishes | Gestión multi-parroquia | ✅ Documentado |
| Students | Expedientes de catequizandos | ✅ Documentado |
| Academic | Niveles académicos e inscripciones | ✅ Documentado |
| Attendance | Control de asistencias con QR | ✅ Documentado |
| Evaluations | Evaluaciones académicas | ✅ Documentado |
| Compliance | Cálculo de elegibilidad sacramental | ✅ Documentado |
| Sacraments | Registro de sacramentos | ✅ Documentado |
| Finance | Gestión financiera | ✅ Documentado |
| Inventory | Inventario de cooperativa | ✅ Documentado |
| Documents | Generación de documentos PDF | ✅ Documentado |
| Reports | Reportes y dashboards | ✅ Documentado |
| Communication | Notificaciones WhatsApp/Email | ✅ Documentado |
| Audit | Auditoría y logs | ✅ Documentado |

## PROMPTS PARA QWEN CODE

### Para Generar Código Backend

Como desarrollador experto en Laravel 11, genera \[COMPONENTE\] para el módulo \[MÓDULO\] del sistema SIGC.

Requisitos:

\- Seguir convenciones de nomenclatura de SIGC

\- Implementar ParishScope para multi-tenancy

\- Incluir validación con Form Request

\- Registrar en audit\_logs

\- Seguir patrones de diseño establecidos

Archivos relacionados:

\- docs/08-MODULES/\[MÓDULO\].md

\- docs/04-DATABASE/DATABASE\_SCHEMA.md

\- config/permissions.php

### Para Generar Migraciones

Como desarrollador experto en Laravel Migrations, genera migración para \[TABLA\] del sistema SIGC.

Requisitos:

\- Incluir parish\_id para multi-tenancy

\- Incluir timestamps (created\_at, updated\_at)

\- Definir índices apropiados

\- Definir foreign keys con on delete apropiado

\- Seguir convención de nomenclatura snake\_case

Archivos relacionados:

\- docs/04-DATABASE/DATABASE\_SCHEMA.md

\- docs/04-DATABASE/ER\_DIAGRAM.md

### Para Generar Vistas

Como desarrollador experto en Blade \+ TailwindCSS, genera vista \[VISTA\] para el módulo \[MÓDULO\] del sistema SIGC.

Requisitos:

\- Extender layouts.app o layouts.guest

\- Ser responsivo mobile-first

\- Usar componentes Livewire si requiere interactividad

\- Incluir validación de errores con @error

\- Seguir paleta de colores institucional

Archivos relacionados:

\- docs/08-MODULES/\[MÓDULO\].md

\- resources/views/layouts/app.blade.php

\- tailwind.config.js

## RECURSOS ADICIONALES

### Documentación de Referencia

| Documento | Ubicación | Propósito |
| :---- | :---- | :---- |
| README.md | docs/01-PROJECT-OVERVIEW/ | Visión general del proyecto |
| PRD.md | docs/02-REQUIREMENTS/ | Requisitos funcionales y no funcionales |
| SDD.md | docs/03-ARCHITECTURE/ | Arquitectura de software |
| DATABASE\_SCHEMA.md | docs/04-DATABASE/ | Esquema completo de base de datos |
| API\_DOCUMENTATION.md | docs/05-API/ | Documentación de API REST |
| INSTALLATION\_GUIDE.md | docs/06-INSTALLATION/ | Guía de instalación |
| [MODULE\_\*.md](file:///c:/Users/juanp/OneDrive/Documentos/Proyectos/SIGC/docs/08-MODULES/MODULE_AUTH.md) | docs/08-MODULES/ | Documentación por módulo |
| SECURITY\_POLICY.md | docs/11-SECURITY/ | Política de seguridad |
| ENV\_EXAMPLE.md | docs/12-CONFIGURATION/ | Variables de entorno |

### Enlaces Externos

- Laravel Documentation: [https://laravel.com/docs/11.x](https://laravel.com/docs/11.x)  
- Laravel Sanctum: [https://laravel.com/docs/11.x/sanctum](https://laravel.com/docs/11.x/sanctum)  
- Laravel Livewire: [https://livewire.laravel.com/](https://livewire.laravel.com/)  
- TailwindCSS: [https://tailwindcss.com/docs](https://tailwindcss.com/docs)  
- MySQL 8.0 Documentation: [https://dev.mysql.com/doc/refman/8.0/en/](https://dev.mysql.com/doc/refman/8.0/en/)  
- OWASP Top 10: [https://owasp.org/www-project-top-ten/](https://owasp.org/www-project-top-ten/)  
- LFPDPPP México: [https://home.inai.org.mx/](https://home.inai.org.mx/)

## CONTACTO Y SOPORTE

Para dudas sobre desarrollo del sistema SIGC consultar:

- Documentación en carpeta docs/  
- Issues en repositorio de GitHub  
- Canal de Slack del equipo de desarrollo  
- Wiki del proyecto para preguntas frecuentes

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de contexto general para Qwen Code describiendo visión general del proyecto SIGC, stack tecnológico, arquitectura MVC, estructura de carpetas, convenciones de código, patrones de diseño, reglas de negocio críticas, configuración de entorno, seguridad, testing, despliegue, módulos del sistema, prompts para IA, y recursos adicionales para desarrollo asistido por IA con Laravel 11 y MySQL 8.0.  

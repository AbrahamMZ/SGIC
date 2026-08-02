# Checklist de Progreso - SIGC 1.0

Este documento rastrea el estado de desarrollo del Sistema de Gestión de Catequesis (SIGC).

## 📅 Última Actualización
- **Fecha:** 2026-08-01
- **Rama Actual:** `main` (sincronizada) / `pr-2` (local)

---

## ✅ Fase 1: Modelos de Datos (Eloquent)

Se han definido los 8 modelos principales requeridos para el sistema.

| # | Modelo | Archivo | Estado | Notas |
|---|--------|---------|--------|-------|
| 1 | **Parish** | `app/Models/Parish.php` | ✅ Completado | Fillable, Relaciones (5), Scope Active |
| 2 | **User** | `app/Models/User.php` | ✅ Completado | Extiende Authenticatable, MustVerifyEmail, Accessor FullName |
| 3 | **Student** | `app/Models/Student.php` | ✅ Completado | Accessors (FullName, Age), Scopes (Active, Baptized, Gender) |
| 4 | **FamilyContact** | `app/Models/FamilyContact.php` | ✅ Completado | Scopes (Primary, Emergency, Active) |
| 5 | **Document** | `app/Models/Document.php` | ✅ Completado | Scopes (Valid, Type, Expired) |
| 6 | **AcademicLevel** | `app/Models/AcademicLevel.php` | ✅ Completado | Scope Parish, Active |
| 7 | **Enrollment** | `app/Models/Enrollment.php` | ✅ Completado | Relaciones completas, Scopes (SchoolYear, Status) |
| 8 | **LiturgicalCalendar** | `app/Models/LiturgicalCalendar.php` | ✅ Completado | Scopes (Upcoming, EventType) |

**Verificación Técnica:**
- [x] Namespaces correctos (`App\Models`)
- [x] Trait `HasFactory` incluido
- [x] Propiedad `$timestamps = true`
- [x] Tipado estricto y PSR-12
- [x] Git merge realizado exitosamente desde `origin/main`

---

## 🚧 Fase 2: Migraciones de Base de Datos

Definición de la estructura de tablas en MySQL/MariaDB.

| # | Tabla | Migración | Estado | Notas |
|---|-------|-----------|--------|-------|
| 1 | `parishes` | `xxxx_xx_xx_create_parishes_table.php` | ⏳ Pendiente | |
| 2 | `users` | `xxxx_xx_xx_add_parish_id_to_users_table.php` | ⏳ Pendiente | Modificar migración existente o crear nueva |
| 3 | `students` | `xxxx_xx_xx_create_students_table.php` | ⏳ Pendiente | |
| 4 | `family_contacts` | `xxxx_xx_xx_create_family_contacts_table.php` | ⏳ Pendiente | |
| 5 | `documents` | `xxxx_xx_xx_create_documents_table.php` | ⏳ Pendiente | |
| 6 | `academic_levels` | `xxxx_xx_xx_create_academic_levels_table.php` | ⏳ Pendiente | |
| 7 | `enrollments` | `xxxx_xx_xx_create_enrollments_table.php` | ⏳ Pendiente | |
| 8 | `liturgical_calendars` | `xxxx_xx_xx_create_liturgical_calendars_table.php` | ⏳ Pendiente | |

**Tareas:**
- [ ] Crear archivos de migración para cada tabla.
- [ ] Definir tipos de datos correctos (dates, booleans, strings).
- [ ] Configurar llaves foráneas y restricciones de eliminación.
- [ ] Ejecutar `php artisan migrate` para verificar integridad.

---

## 🌱 Fase 3: Seeders y Factories

Datos de prueba para desarrollo.

| Elemento | Estado | Notas |
|----------|--------|-------|
| **Factories** | ⏳ Pendiente | Crear factory para cada modelo (8 archivos). |
| **Seeders** | ⏳ Pendiente | Crear seeders individuales y `DatabaseSeeder`. |
| **Datos Demo** | ⏳ Pendiente | Generar datos realistas (parroquias, usuarios, estudiantes). |

---

## 🎮 Fase 4: Controladores y Lógica de Negocio

Gestión de peticiones HTTP.

| Módulo | Controlador | Estado | Notas |
|--------|-------------|--------|-------|
| Parroquias | `ParishController` | ⏳ Pendiente | CRUD completo |
| Usuarios | `UserController` | ⏳ Pendiente | Roles y permisos |
| Estudiantes | `StudentController` | ⏳ Pendiente | Gestión de expedientes |
| Familias | `FamilyContactController` | ⏳ Pendiente | |
| Documentos | `DocumentController` | ⏳ Pendiente | Upload de archivos |
| Niveles | `AcademicLevelController` | ⏳ Pendiente | |
| Inscripciones | `EnrollmentController` | ⏳ Pendiente | Lógica de año escolar |
| Calendario | `LiturgicalCalendarController` | ⏳ Pendiente | Eventos recurrentes |

---

## 🎨 Fase 5: Vistas y Frontend

Interfaz de usuario (Blade / Livewire / Inertia).

- [ ] Layout principal (Sidebar, Navbar, Footer).
- [ ] Vistas de Dashboard.
- [ ] Formularios y Tablas para cada módulo.
- [ ] Integración con TailwindCSS o Bootstrap.

---

## 🔒 Fase 6: Autenticación y Autorización

- [ ] Configurar Laravel Breeze o Jetstream.
- [ ] Implementar Middleware por roles (Admin, Catequista, Secretario).
- [ ] Políticas de acceso (Policies) para cada modelo.

---

## 🧪 Fase 7: Pruebas (Testing)

- [ ] Tests Unitarios para Modelos.
- [ ] Tests de Feature para Controladores.
- [ ] Tests de Integración para flujos críticos (Inscripción).

---

## 🚀 Siguiente Paso Inmediato

**Objetivo:** Crear las migraciones de base de datos correspondientes a los 8 modelos.

1. Revisar los atributos `fillable` y `casts` de cada modelo.
2. Generar las migraciones usando `php artisan make:migration`.
3. Definir esquemas en los archivos de migración.
4. Ejecutar migraciones en entorno local.

---

> **Nota:** Este archivo debe actualizarse al finalizar cada fase o hito importante.

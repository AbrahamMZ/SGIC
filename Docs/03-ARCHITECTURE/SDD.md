# SDD — Software Design Document — SIGC v2.0

**Producto:** Sistema Integral de Gestión Catequística (SIGC)  
**Versión del documento:** 2.0.0  
**Fecha:** 2026-08-12  
**Estado:** Aprobado para revisión (sin implementación de código en esta entrega)  
**Rama:** `feature/escuela-catequistica-arquitectura`

---

## 1. Propósito

Este SDD describe la arquitectura técnica objetivo del SIGC para una **Escuela Catequística multi-parroquia**, alineada al código live (Laravel 13 + Inertia/Vue/Vuetify) y a las reglas de negocio bloqueadas en descubrimiento (agosto 2026). Sustituye al SDD v1.0 (Laravel 11 / Blade / Livewire / Tailwind / offline-first como núcleo).

Audiencia: equipo de desarrollo, revisores de arquitectura y stakeholders parroquiales técnicos.

---

## 2. Contexto técnico

### 2.1 Stack real (fuente de verdad)

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.4 · Laravel 13 · Sanctum · Ziggy · DomPDF |
| Web | Inertia.js 3 · Vue 3 · TypeScript · Vuetify 4 · PNPM · Vite 8 |
| Móvil (objetivo) | Flutter iOS/Android (repo separado), online-first |
| BD | MySQL 8 · Eloquent |
| Cache/colas | Redis (Docker Compose local) |
| Pruebas | PHPUnit |
| Infra local | Docker Compose (`sgic-app`, nginx, MySQL, Redis, Mailpit) |

### 2.2 Principio rector

> La web (Inertia) y Flutter presentan información y capturan acciones; **Laravel** conserva la autoridad sobre identidad, permisos, negocio, transacciones, datos, auditoría e integraciones.

Los controladores Web y API reutilizan las mismas **Actions / Services**. No hay llamadas HTTP internas Web→API.

### 2.3 Multi-tenancy

- Aislamiento lógico por `parish_id` en tablas de negocio.
- Hoy: filtrado **manual** en consultas (sin global scopes / RLS).
- Objetivo documentado: Policies/Gates + filtros consistentes por parroquia; scopes globales opcionales en fase de fundaciones.
- Soft-deactivate: `is_active = false` (sin SoftDeletes).

### 2.4 Repositorios

| Repo | Contenido |
|------|-----------|
| `SGIC` (este) | Laravel + Inertia web + API `/api/v1` |
| `sgic-mobile` (futuro) | Flutter iOS/Android |

---

## 3. Arquitectura lógica

```mermaid
flowchart TB
  Web[Web Inertia Vue Vuetify] --> WC[Web Controllers]
  Flutter[Flutter iOS Android] --> API["API REST /api/v1 Sanctum"]
  WC --> APP[Actions y Services]
  API --> APP
  APP --> POL[Policies Gates Permissions]
  APP --> ORM[Eloquent parish_id]
  ORM --> DB[(MySQL)]
  APP --> PAY[Payment Strategy cash online]
  APP --> QR[AttendanceQrToken Service]
  APP --> EVT[Events Jobs Notifications]
  EVT --> REDIS[(Redis)]
  EVT --> STORAGE[(Storage S3 o local)]
```

### Flujo de operación

```text
Request → Middleware → Form Request → Policy/Gate
  → Controller delgado → Action/Service → DB transaction
  → Event/Job → Inertia redirect | API Resource
```

### Patrones obligatorios

- Form Requests para validación.
- Actions para casos de uso; Services para orquestación.
- Strategy para cobro (`CashEnrollmentPayment` vs `OnlineEnrollmentPayment`).
- Transacciones DB en inscripción + pago + asignación de grupo.
- API Resources para JSON.
- Auditoría en operaciones sensibles (`AuditsActions` / `audit_logs`).
- Identificadores en inglés; mensajes de UI/validación en español.

---

## 4. Actores y permisos

### 4.1 Roles actuales (código)

`admin`, `secretario`, `catequista`, `tesorera`, `padre` (`User::ALLOWED_ROLES`). Autorización actual: middleware `role:`.

### 4.2 Evolución a permisos asignables

Se introduce un catálogo de permisos (tabla `permissions` + pivote `role_permission` y/o `user_permission`) sin romper roles. Autorización final vía Gates/Policies.

Permisos clave del dominio Escuela Catequística:

| Permiso | Uso |
|---------|-----|
| `enrollments.create` | Crear inscripción |
| `enrollments.late_authorize` | Autorizar inscripción extemporánea |
| `enrollments.view` | Ver inscripciones |
| `groups.manage` | CRUD grupos |
| `groups.assign` | Asignar estudiantes / catequistas |
| `attendance.scan` | Escanear QR / registrar asistencia |
| `evaluations.grade` | Calificar |
| `payments.record` | Registrar pago en caja |
| `payments.online.manage` | Configurar / conciliar pagos en línea |
| `school_years.manage` | Abrir/cerrar año lectivo y ventanas |
| `curriculum.manage` | Retícula / cronograma de eventos |

---

## 5. Reglas de negocio bloqueadas

| ID | Regla |
|----|--------|
| BR-PAY-01 | Pago de inscripción en **caja** y **en línea**. |
| BR-PAY-02 | Sin `Transaction` con `status=paid` del concepto inscripción, ligada a estudiante + nivel + año lectivo → **no** se activa inscripción. |
| BR-ENR-01 | Máximo **una** inscripción activa por estudiante. |
| BR-SY-01 | **Un solo** año lectivo con `is_current=true` por parroquia. |
| BR-SY-02 | Inscripciones solo al año `is_current`. |
| BR-WIN-01 | Ventana `enrollment_opens_at` / `enrollment_closes_at` por año/parroquia. |
| BR-WIN-02 | Fuera de ventana solo con permiso `enrollments.late_authorize`. |
| BR-GRP-01 | Un estudiante → **un grupo** por inscripción. |
| BR-GRP-02 | Grupo con cupo máximo; catequista **titular** obligatorio; auxiliares permitidos. |
| BR-GRP-03 | Asignación de grupo: admin, secretario o catequista (con `groups.assign`). |
| BR-EVT-01 | Eventos asignables a **grupos** y a **catequistas**. |
| BR-ATT-01 | QR de asistencia **temporal** (web o app). |
| BR-ATT-02 | Cualquier catequista con `attendance.scan` puede registrar; el sistema resuelve grupo vía inscripción. |
| BR-RET-01 | Retícula = **cronograma de eventos** por nivel + año lectivo. |
| BR-CRS-01 | Comunión → Confirmación **no** es secuencia obligatoria de cursos. |
| BR-EVA-01 | Escala cualitativa mapeada a score **1–100**; alerta si promedio ponderado **≤ 50**. |

---

## 6. Modelo de dominio (delta)

### 6.1 Entidades nuevas

#### `school_years`

- `parish_id`, `name` (ej. `2025-2026`), `starts_on`, `ends_on`
- `enrollment_opens_at`, `enrollment_closes_at`
- `is_current` (único true por parroquia), `is_active`

#### `groups`

- `parish_id`, `school_year_id`, `academic_level_id`
- `name`, `max_capacity`, `is_active`

#### `group_catechists`

- `group_id`, `user_id`, `role` ∈ {`titular`,`auxiliar`}
- Constraint: un solo `titular` por grupo

#### Extensión `enrollments`

- `school_year_id` (FK; migrar desde string `school_year`)
- `group_id` nullable hasta asignación
- `status` ∈ {`draft`,`pending_payment`,`late_pending`,`active`,`rejected`,`cancelled`,`completed`}
- `payment_transaction_id` nullable → `transactions.id`
- `late_authorized_by`, `late_authorized_at`

#### `online_payment_intents` (o campos en `transactions`)

- `provider`, `external_id`, `checkout_url`, `webhook_payload`, `status`
- Strategy enlaza intent → `Transaction` paid → activa enrollment

#### Pivotes de eventos

- `liturgical_calendar_group` (`event_id`, `group_id`)
- `liturgical_calendar_catechist` (`event_id`, `user_id`)
- Conservar `responsible_user_id` como responsable principal opcional

#### `attendance_qr_tokens`

- `student_id`, `token_hash`, `expires_at`, `used_at`, `created_by` (user familia/estudiante)
- TTL corto (ej. 2–5 minutos); un uso o ventana corta

#### `curriculum_schedules` (retícula)

- `parish_id`, `school_year_id`, `academic_level_id`
- `title`, `description`, `is_active`
- Hijos: `curriculum_schedule_items` (`scheduled_on`, `start_time`, `end_time`, `event_type`, `title`, `liturgical_calendar_id` nullable)

### 6.2 Entidades existentes relevantes

- `parishes`, `users`, `students`, `family_contacts`, `academic_levels`
- `enrollments`, `liturgical_calendars`, `attendances`
- `evaluations`, `evaluation_categories`, `evaluation_scores`
- `financial_concepts` (`INS001`), `transactions`, `cash_registers`
- `sacraments`, `sacrament_certificates`, `sacrament_eligibilities`
- `audit_logs`

### 6.3 Escala de evaluación cualitativa → numérica

| Etiqueta UI (ES) | Código | Rango score (1–100) | Valor por defecto sugerido |
|------------------|--------|---------------------|----------------------------|
| Ocupa atención | `needs_attention` | 1–50 | 40 |
| Regular | `regular` | 51–70 | 60 |
| Bueno | `good` | 71–85 | 80 |
| Excelente | `excellent` | 86–100 | 95 |

El promedio ponderado usa `EvaluationCategory.weight` y scores numéricos. Si promedio ≤ 50 → evento `StudentPerformanceAlert` → notificación familia + roles operativos.

---

## 7. Flujos de caso de uso

### 7.1 Inscripción con pago

```mermaid
sequenceDiagram
  participant U as Secretario_Familia
  participant C as Cliente_Web_o_App
  participant L as Laravel
  participant P as Caja_o_Gateway

  U->>C: Solicitar inscripción año actual y nivel
  C->>L: Validar año current, una activa, ventana
  alt Fuera de ventana
    L-->>C: Requiere late_authorize
    U->>L: Usuario con permiso autoriza
  end
  L->>L: Enrollment pending_payment
  L->>P: Cobro inscripción caja u online
  P-->>L: Transaction paid + recibo
  L->>L: status active + group opcional
  L-->>C: Confirmación
```

**Action sugerida:** `EnrollStudentAction`  
**Validaciones:** BR-SY-*, BR-WIN-*, BR-ENR-01, BR-PAY-02, cupo de grupo si se asigna en el mismo flujo.

### 7.2 Asistencia con QR temporal

1. Estudiante/familia (web o Flutter) → `IssueAttendanceQrTokenAction`.
2. Catequista escanea → `RecordAttendanceFromQrAction`.
3. Resolver: token válido → student → enrollment `active` del año current → `group_id` → evento (asignado a grupo o catequista, o parroquial).
4. Idempotencia: unique `(event_id, student_id)`.
5. Cualquier catequista con `attendance.scan` puede registrar (BR-ATT-02).

### 7.3 Evaluación y alerta

1. Catequista califica con etiqueta o score 1–100.
2. Al cerrar evaluación / al guardar scores: recalcular promedio ponderado.
3. Si ≤ 50: notificar vía `NotifiesFamily` (+ log; WhatsApp deferred).

---

## 8. Módulos funcionales (mapa)

| Módulo | Web | API Flutter | Estado código hoy |
|--------|-----|-------------|-------------------|
| Auth / Dashboard | Sí | Login `/me` | Parcial (web) |
| Parroquias / Usuarios | Sí | Lectura limitada | Sí |
| Estudiantes | Sí | Lectura / QR token | Sí |
| Años lectivos | Nuevo | Lectura current | No (string) |
| Inscripciones + pago | Extender | Alta / estado pago | Parcial |
| Grupos | Nuevo | Listas / asignación | No |
| Calendario + retícula | Extender | Eventos asignados | Parcial |
| Asistencias QR temporal | Extender | Emitir + scan | Parcial (QR fijo) |
| Evaluaciones cualitativas | Extender | Grade | Parcial (numérico) |
| Finanzas / online | Extender | Checkout / webhook | Caja sí; online no |
| Sacramentos / elegibilidad | Sí | Lectura | Sí |
| Auditoría | Backend | — | Parcial |

Detalle por módulo: `Docs/08-MODULES/` (ver `MODULE_GROUPS.md`, `MODULE_ENROLLMENTS.md`, actualizaciones de attendance/evaluations/finance/academic).

---

## 9. API REST (contrato preliminar)

Base: `/api/v1` · Auth: Sanctum Bearer · Fechas ISO 8601 UTC · Paginación obligatoria en colecciones.

Endpoints prioritarios para Flutter MVP:

- Auth: `POST login|logout|logout-all|forgot-password|reset-password`, `GET/PATCH me`
- `GET school-years/current`
- Enrollments: `POST /enrollments`, `GET /enrollments/{id}`, `POST /enrollments/{id}/authorize-late`
- Payments: `POST /enrollments/{id}/pay/cash` (staff), `POST /enrollments/{id}/pay/online`, `POST /webhooks/payments/{provider}`
- Groups: `GET /groups`, `GET /groups/{id}/roster`, `POST /groups/{id}/assign-student`
- Attendance: `POST /attendance/qr-tokens`, `POST /attendance/scan`
- Evaluations: `GET/POST /evaluations`, `PUT /evaluations/{id}/scores`
- Events: `GET /liturgical-calendar/mine` (por catequista/grupo)

Ver `Docs/05-API/API_ENDPOINTS.md` (addendum v2).

---

## 10. Seguridad

- Web: sesión cookie + CSRF; Flutter: Sanctum token por dispositivo.
- Autorización en servidor (Policies); UI solo oculta acciones.
- Tokens QR: hash en BD, TTL corto, rate limit emisión/scan.
- Webhooks de pago: firma del proveedor, idempotencia por `external_id`.
- Datos de menores: auditoría en lecturas/escrituras sensibles.
- HTTPS obligatorio en producción.

---

## 11. Fuera de alcance de esta entrega documental

- Implementación de migraciones, Actions, UI o Flutter.
- Offline-first completo / PWA sync (stub `attendance_sync_queue` permanece diferido).
- WhatsApp Cloud en producción (contrato existente, binding diferido).
- Multi-diócesis avanzado / bases por tenant.

---

## 12. Criterios de calidad (post-implementación)

- Feature tests para reglas BR-* (pago obligatorio, una inscripción activa, año único, ventana, cupo, QR, alerta ≤50).
- Pint en PHP modificado; PHPUnit para cambios de comportamiento.
- OpenAPI actualizado antes de release Flutter.

---

## 13. Historial

| Versión | Fecha | Cambios |
|---------|-------|---------|
| 1.0.0 | 2026-08-01 | SDD inicial (Laravel 11 / Livewire / offline-first) |
| 2.0.0 | 2026-08-12 | Reescritura: stack live, Escuela Catequística, pago online+caja, grupos, QR temporal, retícula, evaluaciones cualitativas, API/Flutter |

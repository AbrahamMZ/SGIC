# GAP_AND_ROADMAP.md — Gap código vs objetivo y roadmap post-SDD

**Versión:** 1.0.0 · **Fecha:** 2026-08-12  
**Rama documental:** `feature/escuela-catequistica-arquitectura`  
**Referencias:** [SDD v2](./SDD.md) · [PRD Addendum](../02-REQUIREMENTS/PRD_ADDENDUM_ESCUELA_CATEQUISTICA.md)

---

## 1. Propósito

Inventario explícito de lo que **ya existe** en el repositorio SIGC frente al diseño Escuela Catequística, y el orden sugerido de implementación **después** de aprobar esta documentación. Esta entrega **no** implementa código de negocio.

---

## 2. Gap analysis

| Capacidad | Código live | Objetivo SDD v2 | Gap |
|-----------|-------------|-----------------|-----|
| Stack Laravel 13 + Inertia/Vue/Vuetify | Sí | Sí | Ninguno |
| Multi-parroquia `parish_id` | Sí (filtro manual) | Sí (+ Policies) | Mejorar AuthZ |
| Roles middleware `role:` | Sí | Permisos asignables | Medio |
| Estudiantes / contactos / docs | Sí | Sí | Bajo |
| Niveles académicos | Sí | Sí + sin secuencia Comunión→Confirmación obligatoria | Regla de negocio |
| Año lectivo como entidad | No (string) | `school_years` + un current | **Alto** |
| Ventana inscripción / late auth | No | Fechas + permiso | **Alto** |
| Inscripción con estados + pago obligatorio | Parcial (CRUD) | Máquina estados + Transaction paid | **Alto** |
| Pago en línea | No | Intents + webhook | **Alto** |
| Pago caja / INS001 | Sí (finanzas) | Ligado a enrollment | Medio |
| Grupos + cupo + catequistas | No | Nuevo módulo | **Alto** |
| Listas de grupo | No | Roster | **Alto** |
| Retícula cronograma | No | `curriculum_schedules` | **Alto** |
| Eventos ↔ grupos/catequistas | Solo `responsible_user_id` | Pivotes N:M | Medio |
| Asistencias | Sí (QR fijo + GPS) | QR temporal + scan multi-catequista | **Alto** |
| Evaluaciones numéricas | Sí | + etiquetas cualitativas + alerta ≤50 | Medio |
| Sacramentos / elegibilidad / PDF | Sí | Mantener | Bajo |
| Sanctum | Instalado | API Flutter | Medio (rutas API dominio) |
| Flutter app | No | Repo separado | Fuera de este repo |
| Offline sync | Stub | Diferido | N/A MVP |
| WhatsApp prod | Stub | Diferido | N/A MVP |

---

## 3. Documentos entregados en esta rama

| Documento | Acción |
|-----------|--------|
| `Docs/03-ARCHITECTURE/SDD.md` | Reescritura v2 |
| `Docs/03-ARCHITECTURE/SYSTEM_ARCHITECTURE.md` | Reescritura v2 |
| `Docs/03-ARCHITECTURE/DATABASE_ARCHITECTURE.md` | Reescritura v2 + delta |
| `Docs/03-ARCHITECTURE/GAP_AND_ROADMAP.md` | Este archivo |
| `Docs/04-DATABASE/ER_DIAGRAM.md` | Reescritura v2 |
| `Docs/02-REQUIREMENTS/PRD_ADDENDUM_ESCUELA_CATEQUISTICA.md` | Nuevo |
| `Docs/08-MODULES/MODULE_GROUPS.md` | Nuevo |
| `Docs/08-MODULES/MODULE_ENROLLMENTS.md` | Nuevo |
| `Docs/08-MODULES/MODULE_CURRICULUM.md` | Nuevo |
| `Docs/08-MODULES/*_ADDENDUM_v2.md` | Attendance, Evaluations, Finance, Academic |
| `Docs/05-API/API_ENDPOINTS.md` | Addendum v2 al final |

---

## 4. Roadmap de implementación (post-aprobación)

Orden recomendado; cada fase debe cerrar con tests PHPUnit de las reglas BR-* afectadas.

### Fase 0 — Fundaciones

- Migraciones `school_years`, backfill desde `enrollments.school_year`.
- Catálogo `permissions` + Gates; mapear roles actuales.
- Policies mínimas por parroquia.

### Fase 1 — Inscripción + ventana + pago caja

- Extender `enrollments` (estados, FKs, late auth).
- `EnrollStudentAction` + bloqueo sin recibo paid.
- UI web inscripción / cobro caja.

### Fase 2 — Pago en línea

- `online_payment_intents` + adapter + webhook.
- Activación automática de enrollment.

### Fase 3 — Grupos

- Tablas groups / group_catechists.
- Cupo, roster, asignación desde inscripción.

### Fase 4 — Retícula y asignación de eventos

- Curriculum schedules.
- Pivotes event↔group / event↔catechist.

### Fase 5 — Asistencias QR temporal (Web)

- Tokens + scan web (reusar `/attendance/scan`).
- Resolución de grupo; idempotencia.

### Fase 6 — Evaluaciones cualitativas + alertas

- Mapeo etiquetas; notificación ≤50.

### Fase 7 — API `/api/v1` dominio + OpenAPI

- Controllers API reutilizando Actions.
- Contrato OpenAPI en CI.

### Fase 8 — Flutter MVP

- Repo móvil: auth, emitir QR, scan catequista, listas/eventos.

---

## 5. Criterios para dar por cerrada la revisión documental

- [x] Rama `feature/escuela-catequistica-arquitectura`
- [x] Reglas A–F del descubrimiento en SDD + PRD addendum
- [x] Diagramas arquitectura y ER delta
- [x] Gap código vs target
- [x] Roadmap post-SDD
- [x] Sin cambios de aplicación PHP/Vue en esta entrega

---

## 6. Siguiente paso sugerido tras aprobación

Abrir PR de solo documentación → revisión de stakeholders → ticket de implementación **Fase 0**.

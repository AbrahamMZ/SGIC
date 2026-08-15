# DATABASE_ARCHITECTURE.md — Arquitectura de base de datos SIGC v2

**Versión:** 2.0.0 · **Fecha:** 2026-08-12  
**Complementa:** [SDD.md](./SDD.md) · [ER_DIAGRAM.md](../04-DATABASE/ER_DIAGRAM.md)

---

## 1. Propósito

Define el esquema MySQL objetivo del SIGC, el delta respecto al esquema live y las reglas de integridad multi-parroquia.

---

## 2. Motor y convenciones

- MySQL 8 · InnoDB · `utf8mb4_unicode_ci`
- Timestamps de app en UTC; presentación local en UI
- Dinero: `DECIMAL(10,2)` — nunca float
- Soft-deactivate: `is_active` (sin `deleted_at`)
- Código en inglés; comentarios de negocio en español cuando aplique

---

## 3. Multi-tenant

- Columna `parish_id` en tablas de negocio
- Hoy: filtro manual en queries
- Objetivo: Policies + scopes consistentes; índices `(parish_id, …)`

---

## 4. Esquema live (resumen)

Tablas ya existentes en migraciones del repo:

`parishes`, `users`, `students`, `family_contacts`, `documents`, `academic_levels`, `enrollments`, `liturgical_calendars`, `attendances`, `attendance_sync_queue`, `evaluation_categories`, `evaluations`, `evaluation_scores`, `sacrament_eligibilities`, `recovery_processes`, `special_review_processes`, `sacraments`, `sacrament_certificates`, `financial_concepts`, `transactions`, `maintenance_payments`, `cash_registers`, `store_products`, `store_sales`, `store_sale_items`, `audit_logs`, `personal_access_tokens`, cache/jobs/sessions.

Notas live relevantes:

- `enrollments.school_year` es **string** (ej. `2025-2026`), sin entidad `school_years`.
- `transactions` ya tiene `student_id`, `enrollment_id`, `status`, `receipt_number`.
- Concepto inscripción sembrado: `INS001`.
- `students.qr_code` es identificador **persistente** (credencial); el check-in pasará a token temporal.
- `liturgical_calendars.responsible_user_id` existe; faltan pivotes grupo/catequista.

---

## 5. Delta de esquema (objetivo)

### 5.1 `school_years`

| Columna | Tipo | Notas |
|--------|------|-------|
| id | bigint PK | |
| parish_id | FK | |
| name | string(20) | `2025-2026` |
| starts_on / ends_on | date | |
| enrollment_opens_at / enrollment_closes_at | datetime | ventana |
| is_current | bool | **único true por parish** (índice único parcial o enforce en Action) |
| is_active | bool | |

### 5.2 `groups`

| Columna | Tipo | Notas |
|--------|------|-------|
| parish_id | FK | |
| school_year_id | FK | |
| academic_level_id | FK | |
| name | string | |
| max_capacity | unsigned int | > 0 |
| is_active | bool | |

### 5.3 `group_catechists`

| Columna | Tipo | Notas |
|--------|------|-------|
| group_id | FK | |
| user_id | FK | role catequista |
| role | enum titular\|auxiliar | un titular por group |

### 5.4 Alter `enrollments`

| Columna | Notas |
|--------|-------|
| school_year_id | FK nullable→required tras backfill |
| group_id | FK nullable |
| status | ampliar enum/string estados SDD |
| payment_transaction_id | FK transactions nullable |
| late_authorized_by / late_authorized_at | autorización extemporánea |

Reglas: una inscripción `active` por `student_id`; pago paid obligatorio para pasar a `active`.

### 5.5 Pagos online

Opción A (recomendada): tabla `online_payment_intents`

- `parish_id`, `enrollment_id`, `transaction_id` nullable
- `provider`, `external_id` unique, `amount`, `currency`, `status`, `checkout_url`
- `raw_request` / `raw_webhook` JSON

Opción B: columnas extra en `transactions` (`provider`, `external_id`). Preferir A para no mezclar caja e intents pendientes.

### 5.6 Pivotes de calendario

- `liturgical_calendar_group` (`liturgical_calendar_id`, `group_id`) unique pair
- `liturgical_calendar_catechist` (`liturgical_calendar_id`, `user_id`) unique pair

### 5.7 `attendance_qr_tokens`

| Columna | Notas |
|--------|-------|
| student_id | FK |
| token_hash | unique |
| expires_at | |
| used_at | nullable |
| created_by | FK users nullable |
| parish_id | FK |

### 5.8 Retícula

- `curriculum_schedules`: parish, school_year, academic_level, title, is_active
- `curriculum_schedule_items`: schedule_id, scheduled_on, times, event_type, title, liturgical_calendar_id nullable

### 5.9 Permisos

- `permissions` (`name` unique, `label`)
- `role_permissions` (`role`, `permission_id`)
- `user_permissions` opcional para overrides

### 5.10 Evaluaciones

Sin cambio de columna obligatorio: `evaluation_scores.score` decimal 1–100.  
Etiquetas cualitativas se mapean en capa de aplicación (ver SDD §6.3). Opcional: columna `qualitative_label` para auditoría de UI.

---

## 6. Índices críticos del delta

- `school_years (parish_id, is_current)`
- `groups (parish_id, school_year_id, academic_level_id)`
- `enrollments (student_id, status)` + unique parcial conceptual active
- `attendance_qr_tokens (token_hash)`, `(student_id, expires_at)`
- `online_payment_intents (external_id)` unique
- Pivotes event-group / event-catechist unique compuestos

---

## 7. Migraciones

- Una migración por agregado (school_years, groups, enrollment alters, pivotes, qr tokens, curriculum, permissions, online intents).
- Backfill: crear `school_years` desde valores distintos de `enrollments.school_year`; marcar current según helper existente `getCurrentSchoolYear()`.
- Reversibles cuando sea seguro; cambios destructivos requieren aprobación.

---

## 8. Historial

| Versión | Fecha | Cambios |
|---------|-------|---------|
| 1.0.0 | 2026-08-01 | Esquema aspiracional v1 |
| 2.0.0 | 2026-08-12 | Delta sobre esquema live + Escuela Catequística |

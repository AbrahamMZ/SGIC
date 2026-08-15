# ER_DIAGRAM.md — Diagrama entidad-relación SIGC v2

**Versión:** 2.0.0 · **Fecha:** 2026-08-12  
**Complementa:** [DATABASE_ARCHITECTURE.md](../03-ARCHITECTURE/DATABASE_ARCHITECTURE.md) · [SDD.md](../03-ARCHITECTURE/SDD.md)

---

## 1. Propósito

Describe entidades y relaciones del dominio Escuela Catequística (live + delta). El detalle de columnas vive en DATABASE_ARCHITECTURE; aquí la cardinalidad y reglas.

---

## 2. Diagrama (delta + núcleo)

```mermaid
erDiagram
  PARISHES ||--o{ SCHOOL_YEARS : has
  PARISHES ||--o{ GROUPS : has
  SCHOOL_YEARS ||--o{ GROUPS : contains
  ACADEMIC_LEVELS ||--o{ GROUPS : levels
  GROUPS ||--o{ GROUP_CATECHISTS : staffed_by
  USERS ||--o{ GROUP_CATECHISTS : assigned
  SCHOOL_YEARS ||--o{ ENROLLMENTS : opens
  STUDENTS ||--o{ ENROLLMENTS : enrolls
  ACADEMIC_LEVELS ||--o{ ENROLLMENTS : in_level
  GROUPS ||--o{ ENROLLMENTS : roster
  TRANSACTIONS ||--o| ENROLLMENTS : pays
  ENROLLMENTS ||--o{ ONLINE_PAYMENT_INTENTS : checkout
  LITURGICAL_CALENDARS ||--o{ EVENT_GROUPS : assigned
  GROUPS ||--o{ EVENT_GROUPS : events
  LITURGICAL_CALENDARS ||--o{ EVENT_CATECHISTS : assigned
  USERS ||--o{ EVENT_CATECHISTS : events
  STUDENTS ||--o{ ATTENDANCE_QR_TOKENS : issues
  LITURGICAL_CALENDARS ||--o{ ATTENDANCES : records
  STUDENTS ||--o{ ATTENDANCES : attends
  ENROLLMENTS ||--o{ ATTENDANCES : context
  SCHOOL_YEARS ||--o{ CURRICULUM_SCHEDULES : reticula
  ACADEMIC_LEVELS ||--o{ CURRICULUM_SCHEDULES : reticula
  CURRICULUM_SCHEDULES ||--o{ CURRICULUM_SCHEDULE_ITEMS : items
  CURRICULUM_SCHEDULE_ITEMS }o--o| LITURGICAL_CALENDARS : materializes
  STUDENTS ||--o{ EVALUATIONS : graded
  EVALUATIONS ||--o{ EVALUATION_SCORES : scores
```

---

## 3. Relaciones clave

| Relación | Cardinalidad | Regla |
|----------|--------------|-------|
| Parish → SchoolYear | 1:N | Solo un `is_current` |
| SchoolYear → Group | 1:N | Por nivel |
| Group → GroupCatechist | 1:N | Exactamente un titular |
| Enrollment → Group | N:1 | Máximo un grupo por inscripción |
| Student → Enrollment active | 1:0..1 | Una activa |
| Enrollment → Transaction (pago inscripción) | N:1 | Requerido para `active` |
| Event ↔ Group | N:M | Pivote |
| Event ↔ Catechist | N:M | Pivote |
| Student → AttendanceQrToken | 1:N | Tokens de corta vida |
| Level+Year → CurriculumSchedule | 1:0..1 | Retícula |
| ScheduleItem → LiturgicalCalendar | N:0..1 | Materialización opcional |

---

## 4. Entidades live (sin cambio estructural mayor)

- **Parish, User, Student, FamilyContact, Document**
- **AcademicLevel** — Comunión/Confirmación como niveles/cursos **sin** prerequisito de secuencia obligatoria entre sí (BR-CRS-01)
- **LiturgicalCalendar, Attendance**
- **Evaluation, EvaluationCategory, EvaluationScore**
- **FinancialConcept, Transaction, CashRegister, Store\***
- **Sacrament, SacramentCertificate, SacramentEligibility, Recovery, SpecialReview**
- **AuditLog**

---

## 5. Modelos Eloquent objetivo (nombres)

`SchoolYear`, `Group`, `GroupCatechist`, `OnlinePaymentIntent`, `AttendanceQrToken`, `CurriculumSchedule`, `CurriculumScheduleItem`, `Permission`  
Extender: `Enrollment`, `LiturgicalCalendar`, `Transaction`, `User`.

Convenciones del proyecto: `$casts` como propiedad; accessors legacy `getXxxAttribute`; desactivar con `is_active`.

---

## 6. Historial

| Versión | Fecha | Cambios |
|---------|-------|---------|
| 1.0.0 | 2026-08-01 | ER aspiracional v1 |
| 2.0.0 | 2026-08-12 | ER delta Escuela Catequística sobre esquema live |

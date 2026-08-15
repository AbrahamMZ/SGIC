# PRD_ADDENDUM_ESCUELA_CATEQUISTICA.md

**Versión:** 1.0.0 · **Fecha:** 2026-08-12  
**Tipo:** Addendum al [PRD.md](./PRD.md)  
**Estado:** Reglas bloqueadas para revisión de arquitectura/SDD  
**Referencia:** [SDD v2](../03-ARCHITECTURE/SDD.md)

---

## 1. Propósito

Congela los requisitos de negocio confirmados para la Escuela Catequística multi-parroquia. Donde este addendum contradice el PRD v1 (secuencia obligatoria Comunión→Confirmación, offline-first como núcleo, QR estático como único check-in, Livewire), **prevalece este addendum** y el SDD v2.

---

## 2. Producto

SIGC opera como plataforma SaaS lógica multi-parroquia para gestionar inscripción con pago, grupos, calendario/retícula, asistencias por QR temporal, evaluaciones con alerta de desempeño, sacramentos y finanzas — vía **Web (Inertia)** y **Flutter** consumiendo la misma API/Actions.

---

## 3. Requisitos funcionales nuevos / modificados

### 3.1 Año lectivo y ventana

- **RF-SY-001** Una parroquia tiene como máximo un año lectivo con `is_current=true`.
- **RF-SY-002** Las inscripciones nuevas solo apuntan al año current.
- **RF-SY-003** Cada año define `enrollment_opens_at` y `enrollment_closes_at`.
- **RF-SY-004** Fuera de ventana, la inscripción requiere permiso `enrollments.late_authorize` y queda auditada (`late_authorized_by/at`).

### 3.2 Inscripción y pago

- **RF-ENR-001** Un estudiante puede tener como máximo una inscripción en estado `active`.
- **RF-ENR-002** Estados: `draft`, `pending_payment`, `late_pending`, `active`, `rejected`, `cancelled`, `completed`.
- **RF-ENR-003** No se puede pasar a `active` sin `Transaction` `paid` del concepto inscripción (`INS001` o equivalente parroquial) vinculada a estudiante + nivel + año.
- **RF-ENR-004** Canales de pago: caja parroquial y pago en línea (gateway).
- **RF-ENR-005** La inscripción puede crearse en `pending_payment` y activarse al confirmar cobro (caja o webhook).

### 3.3 Grupos

- **RF-GRP-001** Cada nivel de un año lectivo puede tener uno o varios grupos.
- **RF-GRP-002** Cada grupo tiene `max_capacity`; no se asignan estudiantes por encima del cupo.
- **RF-GRP-003** Cada grupo tiene un catequista titular obligatorio y cero o más auxiliares.
- **RF-GRP-004** Una inscripción pertenece a un solo grupo.
- **RF-GRP-005** Asignación de estudiantes a grupos: usuarios con `groups.assign` (admin, secretario, catequista según matriz).
- **RF-GRP-006** El sistema expone listas de grupo (roster) para impresión/consulta.

### 3.4 Retícula (cronograma)

- **RF-RET-001** La retícula es un cronograma de eventos por nivel + año lectivo.
- **RF-RET-002** Los ítems pueden materializarse como eventos de calendario litúrgico.
- **RF-RET-003** Comunión y Confirmación existen como cursos/niveles; **no** hay prerequisito de secuencia obligatoria entre ambos (anula RF-ACA-002 del PRD v1 en ese punto).

### 3.5 Calendario y asistencias

- **RF-CAL-011** Un evento puede asignarse a uno o más grupos y/o catequistas.
- **RF-ATT-013** El estudiante/familia genera un QR **temporal** desde Web o App para el registro de asistencia.
- **RF-ATT-014** Cualquier catequista autorizado puede escanear; el backend resuelve grupo e inscripción activa.
- **RF-ATT-015** No se permiten dos asistencias para el mismo par evento-estudiante.
- **RF-ATT-016** El QR persistente de credencial (`students.qr_code`) no sustituye al token temporal de check-in.

### 3.6 Evaluaciones

- **RF-EVA-011** La UI permite criterios: Ocupa atención, Regular, Bueno, Excelente, mapeados a score 1–100 (rangos SDD).
- **RF-EVA-012** El promedio ponderado por categorías dispara alerta si **≤ 50**.
- **RF-EVA-013** La alerta notifica a familia y roles operativos configurados.

### 3.7 Clientes

- **RF-CLI-001** Web Inertia cubre operación administrativa y catequética.
- **RF-CLI-002** Flutter consume `/api/v1` para al menos: auth, QR temporal, scan de asistencia, consultas de grupos/eventos/evaluaciones prioritarias.

---

## 4. Requisitos no funcionales (delta)

- **RNF-ARC-001** Una sola capa de negocio para Web y API.
- **RNF-PAY-001** Webhooks de pago idempotentes y verificados por firma.
- **RNF-SEC-001** Tokens QR hasheados, TTL corto, rate-limited.
- **RNF-OFF-001** Offline-first completo **no** es requisito del MVP de esta arquitectura (aplaza RF-ATT-003 del PRD v1).

---

## 5. Matriz de permisos (mínima)

| Permiso | admin | secretario | catequista | tesorera | padre |
|---------|:-----:|:----------:|:----------:|:--------:|:-----:|
| enrollments.create | ✓ | ✓ | | | |
| enrollments.late_authorize | ✓ | ✓* | | | |
| groups.manage | ✓ | ✓ | | | |
| groups.assign | ✓ | ✓ | ✓ | | |
| attendance.scan | ✓ | ✓ | ✓ | | |
| evaluations.grade | ✓ | ✓ | ✓ | | |
| payments.record | ✓ | | | ✓ | |
| payments.online.manage | ✓ | | | ✓ | |
| school_years.manage | ✓ | ✓ | | | |

\* `late_authorize` también puede otorgarse a usuarios individuales aunque su rol base no lo incluya.

---

## 6. Historial

| Versión | Fecha | Cambios |
|---------|-------|---------|
| 1.0.0 | 2026-08-12 | Addendum inicial con reglas A–F del descubrimiento |

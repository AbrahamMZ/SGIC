# MODULE_ENROLLMENTS.md — Módulo de inscripciones

**Versión:** 1.0.0 · **Fecha:** 2026-08-12  
**SDD:** [SDD v2 §7.1](../03-ARCHITECTURE/SDD.md)  
**Código live:** `EnrollmentController`, modelo `Enrollment`, rutas `/enrollments`

---

## Objetivo

Inscribir estudiantes al año lectivo current con validación de ventana, pago (caja u online) y opcionalmente grupo.

## Gap vs live

| Live | Objetivo |
|------|----------|
| `school_year` string | FK `school_years` + un current |
| Sin ventana | `enrollment_opens_at/closes_at` + late auth |
| Sin bloqueo por recibo | Requiere `Transaction` paid inscripción |
| Status simple | Máquina de estados SDD |
| Sin `group_id` | Asignación a grupo con cupo |

## Estados

`draft` → `pending_payment` → `active`  
`late_pending` → (authorize) → `pending_payment`  
Terminales: `rejected`, `cancelled`, `completed`

## Reglas

- BR-ENR-*, BR-PAY-*, BR-SY-*, BR-WIN-*

## Actions

- `EnrollStudentAction`
- `AuthorizeLateEnrollmentAction`
- `ActivateEnrollmentAfterPaymentAction`
- `AssignEnrollmentGroupAction`

## Integración finanzas

- Concepto `INS001` (o parroquial).
- Caja: crea `Transaction` paid + recibo → activa.
- Online: `OnlinePaymentIntent` → webhook → `Transaction` paid → activa.

## Pantallas

Extender `/enrollments` create/show con: estado de pago, botón cobrar/checkout, autorización extemporánea, selector de grupo.

## API

- `POST /api/v1/enrollments`
- `GET /api/v1/enrollments/{id}`
- `POST /api/v1/enrollments/{id}/authorize-late`
- `POST /api/v1/enrollments/{id}/pay/cash`
- `POST /api/v1/enrollments/{id}/pay/online`

## Pruebas

- Sin pago → no `active`.
- Segunda inscripción active → 422.
- Fuera de ventana sin permiso → 403.
- Solo año current.

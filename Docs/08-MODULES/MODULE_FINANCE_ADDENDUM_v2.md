# MODULE_FINANCE_ADDENDUM_v2.md

**Fecha:** 2026-08-12 · **Complementa:** [MODULE_FINANCE.md](./MODULE_FINANCE.md)

## Delta inscripción

- El pago de inscripción es **prerrequisito** de `Enrollment` `active` (BR-PAY-02).
- Canales: **caja** (flujo live `/finance/transactions`) y **pago en línea** (nuevo).
- Concepto canónico: `INS001` (monto parroquial configurable).
- Validación: `Transaction` con `concept` inscripción, `student_id`, vínculo a nivel/año (vía `enrollment_id` o metadata), `status=paid`.

## Online payments

- Tabla `online_payment_intents`.
- Strategy `EnrollmentPaymentGateway` (provider configurable: Mercado Pago / Stripe / otro — decisión de implementación).
- Webhook firmado → crea/actualiza `Transaction` → `ActivateEnrollmentAfterPaymentAction`.
- Idempotencia por `external_id`.

## Permisos

- `payments.record` (caja): admin, tesorera
- `payments.online.manage`: admin, tesorera

## Pruebas

- Inscripción sin recibo paid → no activa.
- Webhook duplicado no duplica transaction ni enrollment.
- Recibo consecutivo INC-YEAR-SEQ (regla live).

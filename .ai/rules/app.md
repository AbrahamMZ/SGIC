---
paths:
  - 'app/**'
---

# App

## Español para usuario, inglés para código
Identificadores de código (clases, métodos, variables) en inglés. Mensajes al usuario, comentarios, validaciones y textos de interfaz en español.

## Cumplimiento / elegibilidad (ComputeEligibility)
`overall_pct = 50% attendance_pct + 50% evaluation_pct`. Pesos de asistencia: class 30%, mass_ordinary 15%, mass_precept 20%, mass_festivity 10%, holy_hour 10%, retreat 15%. Categorías sin eventos se excluyen y se renormalizan. No hay placeholder de asistencia.

## Sacramentos
No hard-delete (solo corrección). Confirmación requiere Primera Comunión; edades mínimas 9 (comunión) y 12 (confirmación). Certificados PDF con `barryvdh/laravel-dompdf`; verificación pública en `/certificates/verify` sin auth. Admin actúa como párroco para aprobación de revisión especial.

## Finanzas MVP
Rutas bajo `/finance/*` solo `admin` + `tesorera`. Conceptos default: inscripción $150 (`INS001`), mantenimiento $10 (`MNT001`). Recibos consecutivos `INC|EXP-{YEAR}-{SEQ}`. Caja calcula `expected_balance` / `balance_difference` en PHP (sin generated columns). Padre ↔ pagos de hijos aplazado (sin vínculo user–student).

## Auditoría y notificaciones
Trait `AuditsActions` en Attendance, Transaction, Sacrament escribe `audit_logs` en created/updated. `NotifiesFamily` bound a `LogFamilyNotifier`; WhatsApp (`WhatsAppCloudFamilyNotifier`) deferred.

## CurrentSchoolYear and hasPermission
Resolve the active school year with App\Support\CurrentSchoolYear (name/recordForParish), not by inferring from enrollments. Authorize with role: middleware plus User::hasPermission() (user override OR role_permissions). Do not add Policies, Gates, or Spatie.

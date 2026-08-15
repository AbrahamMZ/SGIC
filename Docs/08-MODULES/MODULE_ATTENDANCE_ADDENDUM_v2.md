# MODULE_ATTENDANCE_ADDENDUM_v2.md

**Fecha:** 2026-08-12 · **Complementa:** [MODULE_ATTENDANCE.md](./MODULE_ATTENDANCE.md) · [SDD v2](../03-ARCHITECTURE/SDD.md)

## Cambios respecto al módulo v1 / código live

| Tema | Antes | Objetivo v2 |
|------|-------|-------------|
| QR check-in | `students.qr_code` persistente | Token temporal `attendance_qr_tokens` (Web/App) |
| Quién registra | Catequista del evento | Cualquier catequista con `attendance.scan`; sistema resuelve grupo |
| Eventos | `responsible_user_id` | + pivotes grupos y catequistas |
| Offline | Requisito MVP | Diferido (cola stub permanece) |

## Flujos nuevos

1. `POST /attendance/qr-tokens` — familia/estudiante emite token (TTL 2–5 min).
2. `POST /attendance/scan` — body `{ token, event_id }` — Action valida token, enrollment active, registra asistencia.

## Actions

- `IssueAttendanceQrTokenAction`
- `RecordAttendanceFromQrAction`

## Pruebas

- Token expirado / reusado → 422.
- Doble asistencia mismo evento → 409.
- Catequista de otra parroquia → 403.
- Resolución de `group_id` desde enrollment.

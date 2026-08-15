# MODULE_CURRICULUM.md — Retícula / cronograma de eventos

**Versión:** 1.0.0 · **Fecha:** 2026-08-12

## Objetivo

Definir la **retícula** como cronograma de eventos por nivel académico y año lectivo (no temario libre de materias).

## Modelo

- `curriculum_schedules` (parish, school_year, academic_level, title)
- `curriculum_schedule_items` (fecha/hora, tipo, título, FK opcional a `liturgical_calendars`)

## Flujos

1. Secretario/admin crea retícula del año current para un nivel.
2. Ítems pueden generarse/vincularse a eventos del calendario.
3. Eventos resultantes se asignan a grupos y/o catequistas.

## Permiso

`curriculum.manage`

## API preliminar

- `GET/POST /api/v1/curriculum-schedules`
- `GET/POST /api/v1/curriculum-schedules/{id}/items`
- `POST /api/v1/curriculum-schedules/{id}/materialize` (crea eventos)

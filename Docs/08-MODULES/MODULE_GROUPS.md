# MODULE_GROUPS.md — Módulo de grupos

**Versión:** 1.0.0 · **Fecha:** 2026-08-12  
**SDD:** [SDD v2 §5–6](../03-ARCHITECTURE/SDD.md)

---

## Objetivo

Administrar grupos por nivel y año lectivo, con catequistas, cupo y listas (roster) de estudiantes inscritos.

## Alcance

- CRUD de grupos (`parish_id` + `school_year_id` + `academic_level_id`).
- Asignación de catequista titular (obligatorio) y auxiliares.
- Asignación de estudiantes (vía `enrollments.group_id`) respetando cupo.
- Listado e impresión de listas de grupo.
- Relación con eventos del calendario (N:M).

## Fuera de alcance (esta fase doc)

- Chat por grupo, mensajería masiva avanzada.

## Reglas

- BR-GRP-01..06 (addendum PRD).
- No asignar si `count(active enrollments in group) >= max_capacity`.
- Un solo titular; cambio de titular reemplaza el anterior.

## Modelo

`groups`, `group_catechists`, `enrollments.group_id`, pivote `liturgical_calendar_group`.

## Actions sugeridas

- `CreateGroupAction`, `AssignGroupCatechistAction`, `AssignStudentToGroupAction`, `ListGroupRosterQuery`.

## Pantallas Web (objetivo)

- `/groups` index/filtros por año y nivel
- `/groups/create|edit|{id}`
- `/groups/{id}/roster`

## API (preliminar)

- `GET /api/v1/groups`
- `POST /api/v1/groups`
- `GET /api/v1/groups/{id}/roster`
- `POST /api/v1/groups/{id}/assign-student`
- `POST /api/v1/groups/{id}/catechists`

## Roles

`groups.manage`, `groups.assign` — ver addendum PRD.

## Pruebas (cuando se implemente)

- Cupo excedido → 422.
- Segundo titular → rechazo o reemplazo controlado.
- Aislamiento por `parish_id`.

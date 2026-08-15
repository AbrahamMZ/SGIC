# MODULE_ACADEMIC_ADDENDUM_v2.md

**Fecha:** 2026-08-12 · **Complementa:** [MODULE_ACADEMIC.md](./MODULE_ACADEMIC.md)

## Cambios de negocio

- Entidad formal `school_years` (un `is_current` por parroquia) reemplaza el uso exclusivo de string `school_year`.
- Ventana de inscripción en el año lectivo.
- **BR-CRS-01:** Comunión → Confirmación **no** es secuencia obligatoria de cursos (anula prerequisito duro del PRD v1 entre ambos).
- Retícula = cronograma de eventos por nivel + año (`curriculum_schedules`) — ver SDD.
- Grupos por nivel/año — ver [MODULE_GROUPS.md](./MODULE_GROUPS.md).
- Inscripciones detalladas — ver [MODULE_ENROLLMENTS.md](./MODULE_ENROLLMENTS.md).

## Código live

- `AcademicLevel`: `level_name`, `level_code`, edades, `parish_id`.
- Inscripciones en `/enrollments` con `school_year` string y helper `getCurrentSchoolYear()`.

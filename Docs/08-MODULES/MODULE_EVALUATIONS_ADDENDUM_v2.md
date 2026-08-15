# MODULE_EVALUATIONS_ADDENDUM_v2.md

**Fecha:** 2026-08-12 · **Complementa:** [MODULE_EVALUATIONS.md](./MODULE_EVALUATIONS.md)

## Alineación al código live

El código usa `evaluations` + `evaluation_categories` + `evaluation_scores` (score decimal), no `academic_evaluations` del doc v1.

## Delta Escuela Catequística

- UI/API aceptan etiqueta: `needs_attention` | `regular` | `good` | `excellent`.
- Mapeo a score 1–100 (rangos SDD §6.3); se persiste el número.
- Promedio ponderado por `EvaluationCategory.weight`.
- Si promedio ≤ 50 → `StudentPerformanceAlert` + notificación familia.

## Actions

- `MapQualitativeScoreAction` (o helper de dominio)
- `CloseEvaluationAction` / listener que dispara alerta

## Pruebas

- Mapeo de etiquetas a rangos.
- Alerta disparada solo si ≤ 50.
- Pesos de categorías suman 100 (regla existente).

---
paths:
  - 'app/Http/Controllers/**'
  - app/Http/Controllers/EvaluationController.php
---

# Controllers

## Controladores responden web y JSON
Cada método responde para web (view/redirect) y para API (`response()->json(...)`) según `$request->wantsJson()`. Mantén ambas salidas en acciones nuevas.

## Aislamiento por parroquia manual en consultas
Filtra los listados con `where('parish_id', $user->parish_id)` cuando el usuario no es `admin`. No hay global scopes de tenant; aplica el filtro manualmente en cada consulta.

## destroy desactiva, forceDelete elimina
En `destroy` no llames a `delete()`: marca `is_active = false`. El borrado físico solo vive en `forceDelete`, protegido para rol admin.

## Qualitative scores and performance alert
UI labels map through App\Support\QualitativeScore (needs_attention 1-50 default 40, regular 51-70/60, good 71-85/80, excellent 86-100/95) and persist numeric score plus qualitative_label. After store/update, if weighted_average <= 50 dispatch StudentPerformanceAlert so NotifiesFamily (LogFamilyNotifier) runs. Do not notify above 50.

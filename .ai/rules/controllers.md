---
paths:
  - 'app/Http/Controllers/**'
---

# Controllers

## Controladores responden web y JSON
Cada método responde para web (view/redirect) y para API (`response()->json(...)`) según `$request->wantsJson()`. Mantén ambas salidas en acciones nuevas.

## Aislamiento por parroquia manual en consultas
Filtra los listados con `where('parish_id', $user->parish_id)` cuando el usuario no es `admin`. No hay global scopes de tenant; aplica el filtro manualmente en cada consulta.

## destroy desactiva, forceDelete elimina
En `destroy` no llames a `delete()`: marca `is_active = false`. El borrado físico solo vive en `forceDelete`, protegido para rol admin.

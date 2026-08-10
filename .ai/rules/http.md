---
paths:
  - 'app/Http/**'
---

# Http

## Autorización con middleware role:, sin Policies
La autorización se hace con el middleware `role:...` en las rutas y chequeos inline de `$user->role` en controladores. No uses Policies ni Gates; el `authorize()` de los Form Requests retorna true.

## Errores JSON en rutas web
En `bootstrap/app.php`, `shouldRenderJsonWhen` debe incluir `$request->expectsJson()` (además de `api/*`) para que Form Requests / `ValidationException` respondan 422 JSON en `postJson` y clientes que envían `Accept: application/json`.

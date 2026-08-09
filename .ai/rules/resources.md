---
paths:
  - 'resources/**'
---

# Resources

## Frontend nuevo: Inertia + Vue + Vuetify
Decisión de dirección: las pantallas nuevas se construyen con Inertia + Vue 3 + Vuetify 4 + TypeScript y diseño responsive. Las vistas Blade actuales quedan como están; no extender esa línea para funcionalidades nuevas.

## Convención de páginas Inertia
- Páginas en `resources/js/Pages/**`; layout compartido `resources/js/Layouts/AppLayout.vue` (drawer responsive, nav por rol).
- Props compartidas vía `HandleInertiaRequests`: `auth.user` (`id`, `name`, `last_name`, `email`, `role`, `parish_id`), `flash.success`/`flash.error`, `ziggy`.
- Tipado mínimo en `resources/js/types`. Entrada Vite: `resources/js/app.ts`. Root Blade Inertia: `resources/views/app.blade.php`.
- Enlaces a módulos aún en Blade: usar `<a href>` (navegación completa), no `Inertia Link`.
- Primary `#1e40af`; labels de UI en español. JS con PNPM únicamente.

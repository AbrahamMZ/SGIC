---
paths:
  - 'resources/**'
---

# Resources

## Frontend: Inertia + Vue + Vuetify (sin Tailwind)
Las pantallas se construyen con Inertia + Vue 3 + Vuetify 4 + TypeScript. No uses Tailwind ni utilidades CSS de ese ecosistema. Blade queda limitado al root Inertia `resources/views/app.blade.php` (y vistas de bienvenida opcionales sin uso en rutas de negocio).

## Convención de páginas Inertia
- Páginas en `resources/js/Pages/**`; layouts en `resources/js/Layouts/` (`AppLayout.vue` autenticado, `GuestLayout.vue` para login).
- Props compartidas vía `HandleInertiaRequests`: `auth.user` (`id`, `name`, `last_name`, `email`, `role`, `parish_id`), `flash.success`/`flash.error`, `ziggy`.
- Tipado mínimo en `resources/js/types`. Entrada Vite: `resources/js/app.ts`. Root Blade Inertia: `resources/views/app.blade.php`.
- Navegación interna con Inertia `Link` / `router` y `route()` (Ziggy). No uses `<a href>` para módulos de la app.
- Primary `#1e40af`; labels de UI en español. JS con PNPM únicamente.

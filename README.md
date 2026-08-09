# SIGC — Sistema de Gestión Parroquial

Aplicación Laravel para la gestión catequética y parroquial (estudiantes, inscripciones, calendario litúrgico).

## Stack

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.3 · Laravel 13 · Sanctum · Ziggy |
| Frontend nuevo | Inertia.js 3 · Vue 3 · Vuetify 4 · TypeScript |
| Frontend legado | Blade (+ CSS inline) · Tailwind 4 (assets) |
| Livewire | Instalado, sin componentes activos |
| JS tooling | **PNPM** · Vite 8 |
| Infra local | Docker Compose (app, nginx, MySQL 8, Redis, Mailpit) |

Las pantallas **nuevas** se construyen con Inertia + Vue + Vuetify. Las vistas Blade existentes se mantienen hasta migrarlas módulo a módulo. El **Dashboard** es el módulo piloto Inertia.

## Levantar con Docker

```bash
cp .env.docker.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

App: [http://localhost:8080](http://localhost:8080)  
Mailpit: [http://localhost:8025](http://localhost:8025)

### Frontend (PNPM)

En el host (o con el servicio `vite` del perfil `dev`):

```bash
pnpm install
pnpm run dev          # HMR
pnpm run build        # assets de producción
```

Con HMR en Docker:

```bash
docker compose --profile dev up -d
```

Si `public/build` está montado como volumen Docker (`build_data`), regenera el build en un contenedor que monte ese volumen, o copia el output al volumen después de `pnpm run build`.

## Credenciales de seed

| Rol | Email | Password |
|-----|-------|----------|
| Admin | `admin@sigc.local` | `admin123` |
| Secretario | `secretario@sigc.local` | `secretario123` |
| Catequista | `juan.perez@sigc.local` (y otros) | `catequista123` |

Tras el login, el Dashboard Inertia está en `/dashboard`.

## Convenciones rápidas

- Código en inglés; textos de UI y validación en español.
- Autorización con middleware `role:` (sin Policies).
- Aislamiento por `parish_id` manual en consultas (no global scopes).
- Soft-deactivate: `destroy` pone `is_active = false`.
- Detalle de reglas: `.ai/rules/`.

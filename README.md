# SIGC — Sistema de Gestión Parroquial

Aplicación Laravel para la gestión catequética y parroquial.

## Stack

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.3+ · Laravel 13 · Sanctum · Ziggy · DomPDF |
| Frontend | Inertia.js 3 · Vue 3 · Vuetify 4 · TypeScript (**sin Tailwind**) |
| JS tooling | **PNPM** · Vite 8 |
| Infra local | Docker Compose (`sgic-app`, nginx, MySQL 8, Redis, Mailpit) |

## Mapa de módulos (live)

| Módulo | Rutas | Roles | UI |
|--------|-------|-------|----|
| Auth / Dashboard | `/login`, `/dashboard` | autenticados | Inertia |
| Parroquias / Usuarios | `/parishes`, `/users` | admin | Inertia |
| Estudiantes | `/students` | admin, secretario, catequista | Inertia |
| Inscripciones | `/enrollments` | admin, secretario | Inertia |
| Calendario litúrgico | `/liturgical-calendar` | admin, secretario, catequista | Inertia |
| Asistencias QR (+ GPS) | `/attendance`, `/attendance/scan` | admin, secretario, catequista | Inertia |
| Evaluaciones / categorías | `/evaluations`, `/evaluation-categories` | admin, secretario (+ catequista en eval) | Inertia |
| Elegibilidad / recuperación / revisión | `/eligibility`, `/recovery`, `/special-review` | admin, secretario (+ catequista en recovery) | Inertia |
| Sacramentos + PDF / verificación pública | `/sacraments`, `/certificates/verify` | admin, secretario (verify público) | Inertia |
| **Finanzas MVP** | `/finance/concepts`, `/transactions`, `/maintenance`, `/cash-registers`, `/store` | **admin, tesorera** | Inertia |
| Auditoría | `audit_logs` (automática en attendance / transactions / sacraments) | — | backend |
| Notificación familiar | `NotifiesFamily` → `LogFamilyNotifier` (mail + log) | — | stub |

## Aplazado (fuera del MVP actual)

- Offline PWA completo / sync IndexedDB de asistencias (`attendance_sync_queue` solo stub)
- WhatsApp Cloud API de producción (`WhatsAppCloudFamilyNotifier` listo como contrato; no bound)
- Policies / Gates (se usa middleware `role:`)
- RLS / global scopes de tenant (filtro manual `parish_id`)
- Roles diocesanos / multi-diócesis avanzado
- **Padre: lectura de pagos de hijos** — aplazado: no existe vínculo `user` ↔ `student` en el esquema actual
- Inventario avanzado (transfers, waste, purchase orders)
- Conciliación bancaria / reportes financieros exportables completos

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

```bash
pnpm install
pnpm run dev          # HMR
pnpm run build        # assets de producción
```

Artisan / tests en Docker:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan test --compact --filter=FinanceAudit
```

## Credenciales de seed

| Rol | Email | Password |
|-----|-------|----------|
| Admin | `admin@sigc.local` | `admin123` |
| Secretario | `secretario@sigc.local` | `secretario123` |
| Catequista | `juan.perez@sigc.local` (y otros) | `catequista123` |
| Tesorera | `tesorera@sigc.local` | `tesorera123` |

Conceptos financieros globales sembrados: **Inscripción $150** (`INS001`), **Mantenimiento $10** (`MNT001`), venta cooperativa (`VEN001`).

## Convenciones rápidas

- Código en inglés; textos de UI y validación en español.
- Autorización con middleware `role:` (sin Policies).
- Aislamiento por `parish_id` manual en consultas (no global scopes).
- Soft-deactivate: `destroy` pone `is_active = false`.
- Detalle de reglas: `.ai/rules/`.

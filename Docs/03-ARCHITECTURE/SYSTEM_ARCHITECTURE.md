# SYSTEM_ARCHITECTURE.md — Arquitectura del sistema SIGC v2

**Versión:** 2.0.0 · **Fecha:** 2026-08-12  
**Complementa:** [SDD.md](./SDD.md)

---

## 1. Propósito

Describe la arquitectura lógica y de despliegue del SIGC alineada al código live y al objetivo Escuela Catequística (Web + API + Flutter).

---

## 2. Visión

SIGC es una plataforma **multi-parroquia** (tenant = `parish_id`) con:

1. **Aplicación web administrativa/operativa** (Inertia + Vue + Vuetify) en el mismo proceso Laravel.
2. **API REST `/api/v1`** (Sanctum) para Flutter.
3. **Una sola capa de negocio** (Actions/Services) compartida.

Paradigma de clientes: **online-first**. Offline completo queda fuera del núcleo (stub diferido).

---

## 3. Capas

| Capa | Responsabilidad | Tecnología |
|------|-----------------|------------|
| Presentación Web | UI, UX validation | Inertia pages Vue/Vuetify |
| Presentación Móvil | UI Flutter | Repo separado |
| Transporte API | JSON versionado | Controllers `Api/V1` + Resources |
| Aplicación | Casos de uso | Actions, Services, Form Requests |
| Autorización | Permisos | Gates/Policies (evolución desde `role:`) |
| Dominio/Persistencia | Modelos, invariantes | Eloquent + MySQL |
| Infraestructura | Colas, cache, archivos, pagos | Redis, Storage, Payment adapters |

```mermaid
flowchart LR
  subgraph clients [Clientes]
    W[Web Inertia]
    F[Flutter]
  end
  subgraph laravel [Laravel]
    WC[Web Controllers]
    AC[API Controllers]
    ACT[Actions Services]
    POL[Policies]
    M[Models]
  end
  W --> WC --> ACT
  F --> AC --> ACT
  ACT --> POL
  ACT --> M
  M --> DB[(MySQL)]
```

---

## 4. Despliegue físico (referencia)

- App: Nginx + PHP-FPM 8.4 (Laravel 13)
- MySQL 8 (InnoDB)
- Redis: cache, sesiones, colas
- Storage local → S3-compatible en producción
- Docker Compose para desarrollo local (`sgic-app`, nginx, MySQL, Redis, Mailpit)

---

## 5. Componentes por dominio

| Componente | Notas |
|------------|-------|
| Auth | Sesión web; Sanctum tokens móviles |
| SchoolYears | Un `is_current` por parroquia; ventanas de inscripción |
| Enrollments | Máquina de estados + pago obligatorio |
| Payments | Strategy caja vs online + webhooks |
| Groups | Cupo, titular/auxiliares, listas |
| LiturgicalCalendar | Eventos + pivotes grupo/catequista |
| CurriculumSchedule | Retícula = cronograma por nivel+año |
| Attendance | QR temporal + scan multi-catequista |
| Evaluations | Score 1–100 + etiquetas + alerta ≤50 |
| Sacraments / Eligibility | Existente; reglas canónicas en `.ai/rules` |
| Finance | Conceptos, transacciones, caja, tienda |
| Audit | `audit_logs` en mutaciones sensibles |
| Family notify | `NotifiesFamily` (log hoy; WhatsApp diferido) |

---

## 6. Flujo de datos típico (Web)

HTTPS → Nginx → Laravel route (`web.php`) → middleware auth/role → Form Request → Policy → Action → Eloquent (transacción) → redirect Inertia / flash.

## 7. Flujo de datos típico (Flutter)

HTTPS → `/api/v1/*` → Sanctum → Form Request → Policy → **misma Action** → API Resource JSON.

Operaciones sensibles (pago, asistencia): header `Idempotency-Key` recomendado.

---

## 8. Decisiones técnicas clave (v2)

| Decisión | Elección | Motivo |
|----------|----------|--------|
| Frontend web | Inertia + Vue + Vuetify 4 | Ya en producción del repo |
| Móvil | Flutter + Sanctum | Ciclo de release independiente |
| Negocio compartido | Actions/Services | Evitar duplicar reglas |
| Pagos | Strategy + adapters | Caja y gateway sin ramificar controllers |
| QR asistencia | Token temporal firmado/hasheado | Sustituye QR estático como único mecanismo de check-in |
| Multi-tenant | `parish_id` lógico | Costo y operación simple |
| Offline | Diferido | MVP online-first |
| AuthZ | Roles → permisos asignables | Necesario para `late_authorize` |

---

## 9. Patrones

- **Service Layer / Action** — casos de uso.
- **Strategy** — pagos; notifiers.
- **State / transitions explícitas** — enrollment status.
- **Adapter** — gateway de pago online.
- **Observer/Events** — auditoría, alertas de desempeño.
- **No Repository vacío** — Eloquent directo salvo queries complejas.

---

## 10. Escalabilidad y resiliencia

- App stateless (sesiones Redis) para escala horizontal.
- Jobs para PDF, webhooks, notificaciones.
- Índices con `parish_id` liderando compuestos.
- Rate limit en login, emisión QR y webhooks.

---

## 11. Historial

| Versión | Fecha | Cambios |
|---------|-------|---------|
| 1.0.0 | 2026-08-01 | Arquitectura Laravel 11 / Livewire / offline-first |
| 2.0.0 | 2026-08-12 | Alineación a Laravel 13 + Inertia + API/Flutter + dominio Escuela Catequística |

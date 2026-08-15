## API\_ENDPOINTS.md \- ENDPOINTS DE API \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento detalla todos los endpoints de la API REST del Sistema Integral de Gestión Catequística SIGC organizados por módulo funcional. Cada endpoint incluye método HTTP, URL completa, descripción, parámetros requeridos, parámetros opcionales, cuerpo de request, respuesta exitosa, respuesta de error, y ejemplo de uso. Sirve como referencia completa para desarrolladores frontend que consumirán la API y para desarrolladores backend que implementarán los controladores.

## ENDPOINTS DE AUTENTICACIÓN

POST /api/v1/auth/login autentica usuario y genera token de acceso. Parámetros requeridos: email string formato email válido, password string mínimo 8 caracteres. Parámetros opcionales: device\_name string para identificar dispositivo. Cuerpo de request: { email: [usuario@ejemplo.com](mailto:usuario@ejemplo.com), password: Contraseña123\!, device\_name: Chrome Windows }. Respuesta exitosa 200: { success: true, data: { token\_type: Bearer, expires\_in: 86400, access\_token: 1|abc123xyz..., user: { id: 1, name: Juan Pérez, email: [usuario@ejemplo.com](mailto:usuario@ejemplo.com), role: parish\_admin, parish\_id: 1 } } }. Respuesta error 401: { success: false, error: { code: invalid\_credentials, message: Credenciales inválidas } }. Respuesta error 422: { success: false, error: { code: validation\_error, message: Datos inválidos }, details: \[ { field: email, message: El campo email es requerido, rule: required } \] }.

POST /api/v1/auth/register registra nuevo usuario. Parámetros requeridos: name string, email string único, password string, password\_confirmation string, role string válido. Parámetros opcionales: parish\_id bigint, phone string. Cuerpo de request: { name: María González, email: [maria@ejemplo.com](mailto:maria@ejemplo.com), password: Contraseña123\!, password\_confirmation: Contraseña123\!, role: catechist, parish\_id: 1 }. Respuesta exitosa 201: { success: true, data: { user: { id: 5, name: María González, email: [maria@ejemplo.com](mailto:maria@ejemplo.com), role: catechist }, message: Usuario registrado exitosamente } }. Respuesta error 409: { success: false, error: { code: email\_exists, message: El email ya está registrado } }.

POST /api/v1/auth/logout cierra sesión actual. Parámetros requeridos: Authorization header con Bearer token. Parámetros opcionales: ninguno. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { message: Sesión cerrada exitosamente } }. Respuesta error 401: { success: false, error: { code: unauthorized, message: Token inválido o expirado } }.

POST /api/v1/auth/refresh renueva token de acceso. Parámetros requeridos: refresh\_token string. Parámetros opcionales: ninguno. Cuerpo de request: { refresh\_token: 1|abc123xyz... }. Respuesta exitosa 200: { success: true, data: { token\_type: Bearer, expires\_in: 86400, access\_token: 2|def456uvw... } }. Respuesta error 401: { success: false, error: { code: invalid\_refresh\_token, message: Token de refresco inválido o expirado } }.

POST /api/v1/auth/forgot-password solicita recuperación de contraseña. Parámetros requeridos: email string registrado. Parámetros opcionales: ninguno. Cuerpo de request: { email: [usuario@ejemplo.com](mailto:usuario@ejemplo.com) }. Respuesta exitosa 200: { success: true, data: { message: Enlace de recuperación enviado a tu email } }. Respuesta error 404: { success: false, error: { code: email\_not\_found, message: No se encontró una cuenta con ese email } }.

POST /api/v1/auth/reset-password restablece contraseña. Parámetros requeridos: token string, email string, password string, password\_confirmation string. Parámetros opcionales: ninguno. Cuerpo de request: { token: abc123..., email: [usuario@ejemplo.com](mailto:usuario@ejemplo.com), password: NuevaContraseña123\!, password\_confirmation: NuevaContraseña123\! }. Respuesta exitosa 200: { success: true, data: { message: Contraseña restablecida exitosamente } }. Respuesta error 400: { success: false, error: { code: invalid\_token, message: Token inválido o expirado } }.

GET /api/v1/auth/me obtiene usuario autenticado actual. Parámetros requeridos: Authorization header con Bearer token. Parámetros opcionales: ninguno. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { user: { id: 1, name: Juan Pérez, email: [usuario@ejemplo.com](mailto:usuario@ejemplo.com), role: parish\_admin, parish\_id: 1, phone: 555-1234, created\_at: 2026-01-01T00:00:00Z, last\_login\_at: 2026-08-01T10:30:00Z, permissions: \[students.view, students.create, attendances.record\] } } }. Respuesta error 401: { success: false, error: { code: unauthorized, message: Token inválido o expirado } }.

PUT /api/v1/auth/profile actualiza perfil de usuario. Parámetros requeridos: Authorization header con Bearer token. Parámetros opcionales: name string, phone string, photo file. Cuerpo de request: { name: Juan Carlos Pérez, phone: 555-5678 }. Respuesta exitosa 200: { success: true, data: { user: { id: 1, name: Juan Carlos Pérez, email: [usuario@ejemplo.com](mailto:usuario@ejemplo.com), phone: 555-5678 } } }. Respuesta error 422: { success: false, error: { code: validation\_error, message: Datos inválidos }, details: \[ { field: phone, message: El formato de teléfono no es válido, rule: regex } \] }.

PUT /api/v1/auth/password cambia contraseña. Parámetros requeridos: Authorization header, current\_password string, password string, password\_confirmation string. Parámetros opcionales: ninguno. Cuerpo de request: { current\_password: ContraseñaAntigua123\!, password: ContraseñaNueva123\!, password\_confirmation: ContraseñaNueva123\! }. Respuesta exitosa 200: { success: true, data: { message: Contraseña cambiada exitosamente } }. Respuesta error 400: { success: false, error: { code: wrong\_current\_password, message: La contraseña actual es incorrecta } }.

## ENDPOINTS DE PARROQUIAS

GET /api/v1/parishes lista parroquias. Parámetros requeridos: Authorization header. Parámetros opcionales: page integer, per\_page integer (default 15), search string, is\_active boolean. Query params: ?page=1\&per\_page=15\&search=San José\&is\_active=1. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: \[ { id: 1, name: Parroquia San José, code: PAR001, address: Calle Principal 123, phone: 555-1234, email: [contacto@sanjose.mx](mailto:contacto@sanjose.mx), is\_active: true, created\_at: 2026-01-01T00:00:00Z } \], meta: { page: 1, per\_page: 15, total: 3, last\_page: 1 } }. Respuesta error 403: { success: false, error: { code: forbidden, message: No tienes permisos para ver esta información } }.

GET /api/v1/parishes/{id} obtiene parroquia específica. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: ninguno. Query params: ninguno. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { id: 1, name: Parroquia San José, code: PAR001, address: Calle Principal 123, phone: 555-1234, email: [contacto@sanjose.mx](mailto:contacto@sanjose.mx), logo\_path: /storage/logos/parish1.png, configuration: { currency: MXN, timezone: America/Mexico\_City }, is\_active: true } }. Respuesta error 404: { success: false, error: { code: not\_found, message: Parroquia no encontrada } }.

POST /api/v1/parishes crea parroquia. Parámetros requeridos: Authorization header con rol super\_admin, name string, code string único. Parámetros opcionales: address string, phone string, email string, logo file. Cuerpo de request: { name: Parroquia Santa María, code: PAR002, address: Avenida Reforma 456, phone: 555-5678, email: [contacto@santamaria.mx](mailto:contacto@santamaria.mx) }. Respuesta exitosa 201: { success: true, data: { id: 2, name: Parroquia Santa María, code: PAR002, created\_at: 2026-08-01T12:00:00Z } }. Respuesta error 409: { success: false, error: { code: code\_exists, message: El código de parroquia ya existe } }.

PUT /api/v1/parishes/{id} actualiza parroquia. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: name string, address string, phone string, email string, configuration object. Cuerpo de request: { name: Parroquia San José Actualizado, configuration: { currency: MXN, timezone: America/Mexico\_City } }. Respuesta exitosa 200: { success: true, data: { id: 1, name: Parroquia San José Actualizado, updated\_at: 2026-08-01T14:00:00Z } }. Respuesta error 403: { success: false, error: { code: forbidden, message: No tienes permisos para editar esta parroquia } }.

DELETE /api/v1/parishes/{id} elimina parroquia. Parámetros requeridos: Authorization header con rol super\_admin, id bigint en URL. Parámetros opcionales: ninguno. Cuerpo de request: vacío. Respuesta exitosa 204: sin contenido. Respuesta error 409: { success: false, error: { code: has\_dependencies, message: No se puede eliminar porque tiene estudiantes registrados } }.

GET /api/v1/parishes/{id}/configuration obtiene configuración de parroquia. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: ninguno. Query params: ninguno. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { configuration: { currency: MXN, timezone: America/Mexico\_City, language: es, date\_format: DD/MM/YYYY, sacrament\_age\_communion: 9, sacrament\_age\_confirmation: 12 } } }. Respuesta error 404: { success: false, error: { code: not\_found, message: Configuración no encontrada } }.

PUT /api/v1/parishes/{id}/configuration actualiza configuración. Parámetros requeridos: Authorization header con rol parish\_admin, id bigint en URL. Parámetros opcionales: configuration object con todas las claves configurables. Cuerpo de request: { configuration: { currency: MXN, sacrament\_age\_communion: 9 } }. Respuesta exitosa 200: { success: true, data: { configuration: { currency: MXN, sacrament\_age\_communion: 9 }, updated\_at: 2026-08-01T15:00:00Z } }. Respuesta error 422: { success: false, error: { code: validation\_error, message: Configuración inválida } }.

## ENDPOINTS DE ESTUDIANTES

GET /api/v1/students lista estudiantes. Parámetros requeridos: Authorization header. Parámetros opcionales: page integer, per\_page integer, search string, parish\_id bigint, level integer, status string, birth\_date\_from date, birth\_date\_to date. Query params: ?page=1\&search=Juan\&level=5\&status=active. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: \[ { id: 1, parish\_id: 1, qr\_code: QR-PAR001-0001-abc123, first\_name: Juan, last\_name: Pérez García, birth\_date: 2017-05-15, gender: M, current\_level: 5, status: active, created\_at: 2026-01-15T00:00:00Z } \], meta: { page: 1, per\_page: 15, total: 45, last\_page: 3 } }. Respuesta error 403: { success: false, error: { code: forbidden, message: No tienes permisos para ver estudiantes de esta parroquia } }.

GET /api/v1/students/{id} obtiene estudiante específico. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: include string para relaciones (contacts, documents, enrollments, sacraments). Query params: ?include=contacts,documents,enrollments. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { id: 1, parish\_id: 1, qr\_code: QR-PAR001-0001-abc123, first\_name: Juan, last\_name: Pérez García, birth\_date: 2017-05-15, gender: M, address: Calle 123 Colonia Centro, blood\_type: O+, allergies: Ninguna, medical\_conditions: Ninguna, photo\_path: /storage/photos/student1.jpg, current\_level: 5, status: active, contacts: \[ { id: 1, relationship: father, full\_name: Carlos Pérez, phone: 555-1111, whatsapp\_enabled: true } \], documents: \[ { id: 1, document\_type: baptism\_certificate, file\_path: /storage/docs/bautismo1.pdf } \], enrollments: \[ { id: 1, level\_id: 5, academic\_year: 2026, status: active } \] } }. Respuesta error 404: { success: false, error: { code: not\_found, message: Estudiante no encontrado } }.

POST /api/v1/students crea estudiante. Parámetros requeridos: Authorization header con rol parish\_admin o catechist, parish\_id bigint, first\_name string, last\_name string, birth\_date date. Parámetros opcionales: gender string, address string, blood\_type string, allergies string, medical\_conditions string, contacts array, documents files. Cuerpo de request: { parish\_id: 1, first\_name: María, last\_name: González López, birth\_date: 2017-08-20, gender: F, blood\_type: A+, contacts: \[ { relationship: mother, full\_name: Laura López, phone: 555-2222, whatsapp\_enabled: true, is\_primary: true } \] }. Respuesta exitosa 201: { success: true, data: { id: 2, parish\_id: 1, qr\_code: QR-PAR001-0002-def456, first\_name: María, last\_name: González López, birth\_date: 2017-08-20, current\_level: 5, status: active, created\_at: 2026-08-01T16:00:00Z } }. Respuesta error 422: { success: false, error: { code: validation\_error, message: Datos inválidos }, details: \[ { field: birth\_date, message: El estudiante debe tener al menos 4 años, rule: min\_age } \] }.

PUT /api/v1/students/{id} actualiza estudiante. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: first\_name, last\_name, address, blood\_type, allergies, medical\_conditions, current\_level, status. birth\_date requiere aprobación especial. Cuerpo de request: { address: Nueva Dirección 456, blood\_type: A+, current\_level: 6 }. Respuesta exitosa 200: { success: true, data: { id: 1, first\_name: Juan, last\_name: Pérez García, address: Nueva Dirección 456, current\_level: 6, updated\_at: 2026-08-01T17:00:00Z } }. Respuesta error 403: { success: false, error: { code: forbidden, message: No puedes modificar la fecha de nacimiento sin aprobación especial } }.

DELETE /api/v1/students/{id} elimina estudiante. Parámetros requeridos: Authorization header con rol parish\_admin, id bigint en URL. Parámetros opcionales: ninguno. Cuerpo de request: vacío. Respuesta exitosa 204: sin contenido. Respuesta error 409: { success: false, error: { code: has\_sacraments, message: No se puede eliminar porque tiene sacramentos registrados } }.

POST /api/v1/students/{id}/documents sube documento. Parámetros requeridos: Authorization header, id bigint en URL, document\_type enum, file multipart. Parámetros opcionales: ninguno. Headers: Content-Type: multipart/form-data. Cuerpo de request: multipart con document\_type: baptism\_certificate y file: archivo PDF. Respuesta exitosa 201: { success: true, data: { id: 5, student\_id: 1, document\_type: baptism\_certificate, file\_path: /storage/docs/bautismo1.pdf, file\_name: bautismo.pdf, file\_size: 245678, uploaded\_by: 1, created\_at: 2026-08-01T18:00:00Z } }. Respuesta error 422: { success: false, error: { code: validation\_error, message: Archivo inválido }, details: \[ { field: file, message: El archivo no debe superar 5MB, rule: max:5120 } \] }.

DELETE /api/v1/students/{id}/documents/{documentId} elimina documento. Parámetros requeridos: Authorization header, id bigint en URL, documentId bigint en URL. Parámetros opcionales: ninguno. Cuerpo de request: vacío. Respuesta exitosa 204: sin contenido. Respuesta error 403: { success: false, error: { code: forbidden, message: No tienes permisos para eliminar este documento } }.

POST /api/v1/students/{id}/transfer inicia transferencia. Parámetros requeridos: Authorization header con rol parish\_admin, id bigint en URL, target\_parish\_id bigint. Parámetros opcionales: ninguno. Cuerpo de request: { target\_parish\_id: 2 }. Respuesta exitosa 200: { success: true, data: { transfer\_code: TRF-2026-00000001-abc12345, student\_id: 1, source\_parish\_id: 1, target\_parish\_id: 2, status: pending, created\_at: 2026-08-01T19:00:00Z } }. Respuesta error 400: { success: false, error: { code: has\_pending\_sacraments, message: El estudiante tiene sacramentos pendientes que deben completarse antes de transferir } }.

GET /api/v1/students/{id}/history obtiene historial académico. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: academic\_year integer. Query params: ?academic\_year=2026. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { student\_id: 1, enrollments: \[ { id: 1, level\_id: 5, level\_name: Pre-Comunión, academic\_year: 2026, status: active } \], attendances: { total: 45, present: 42, absent: 3, percentage: 93.33 }, evaluations: { total: 15, passed: 14, average: 92.5 }, sacraments: \[ { id: 1, type: baptism, date: 2017-06-01, parish\_name: Parroquia San José } \] } }. Respuesta error 404: { success: false, error: { code: not\_found, message: Estudiante no encontrado } }.

POST /api/v1/students/import importa estudiantes masivamente. Parámetros requeridos: Authorization header con rol parish\_admin, file multipart CSV o Excel. Parámetros opcionales: parish\_id bigint si es super\_admin importando para otra parroquia. Headers: Content-Type: multipart/form-data. Cuerpo de request: multipart con file: archivo CSV. Respuesta exitosa 200: { success: true, data: { total: 50, successes: 48, failures: 2, results: \[ { row: 1, status: success, student\_id: 10 }, { row: 2, status: success, student\_id: 11 }, { row: 3, status: failure, error: Email duplicado } \] } }. Respuesta error 422: { success: false, error: { code: invalid\_file, message: El archivo debe ser CSV o Excel } }.

## ENDPOINTS DE NIVELES ACADÉMICOS

GET /api/v1/academic-levels lista niveles académicos. Parámetros requeridos: Authorization header. Parámetros opcionales: parish\_id bigint, is\_active boolean, level\_type string. Query params: ?parish\_id=1\&is\_active=1. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: \[ { id: 1, parish\_id: 1, level\_number: 0, name: Kinder Catequético, code: K0, level\_type: kinder, sacrament\_type: null, min\_age: 4, max\_age: 6, recommended\_age: 5, is\_active: true, order\_index: 0 } \], meta: { total: 10 } }. Respuesta error 403: { success: false, error: { code: forbidden, message: No tienes permisos para ver esta información } }.

GET /api/v1/academic-levels/{id} obtiene nivel específico. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: ninguno. Query params: ninguno. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { id: 5, parish\_id: 1, level\_number: 5, name: Pre-Comunión, code: PC5, level\_type: process\_mandatory, sacrament\_type: null, min\_age: 9, max\_age: 10, recommended\_age: 9, requires\_previous\_level: 4, requires\_sacrament\_completion: null, min\_attendance\_percentage: 80.00, is\_active: true, configuration: { allow\_late\_entry: false, diagnostic\_exam\_required: true } } }. Respuesta error 404: { success: false, error: { code: not\_found, message: Nivel no encontrado } }.

POST /api/v1/academic-levels crea nivel académico. Parámetros requeridos: Authorization header con rol parish\_admin, parish\_id bigint, level\_number integer (0-9), name string, code string, level\_type enum. Parámetros opcionales: sacrament\_type, min\_age, max\_age, recommended\_age, requires\_previous\_level, requires\_sacrament\_completion, min\_attendance\_percentage, configuration. Cuerpo de request: { parish\_id: 1, level\_number: 5, name: Pre-Comunión, code: PC5, level\_type: process\_mandatory, min\_age: 9, max\_age: 10, requires\_previous\_level: 4, min\_attendance\_percentage: 80.00 }. Respuesta exitosa 201: { success: true, data: { id: 5, parish\_id: 1, level\_number: 5, name: Pre-Comunión, code: PC5, created\_at: 2026-08-01T20:00:00Z } }. Respuesta error 409: { success: false, error: { code: level\_exists, message: Ya existe un nivel con este número para esta parroquia } }.

PUT /api/v1/academic-levels/{id} actualiza nivel académico. Parámetros requeridos: Authorization header con rol parish\_admin, id bigint en URL. Parámetros opcionales: name, code, min\_age, max\_age, requires\_previous\_level, min\_attendance\_percentage, configuration. level\_number no es modificable si tiene enrollments. Cuerpo de request: { name: Pre-Comunión Actualizado, min\_attendance\_percentage: 85.00 }. Respuesta exitosa 200: { success: true, data: { id: 5, name: Pre-Comunión Actualizado, min\_attendance\_percentage: 85.00, updated\_at: 2026-08-01T21:00:00Z } }. Respuesta error 409: { success: false, error: { code: has\_enrollments, message: No se puede modificar el número de nivel porque tiene inscripciones activas } }.

DELETE /api/v1/academic-levels/{id} elimina nivel académico. Parámetros requeridos: Authorization header con rol parish\_admin, id bigint en URL. Parámetros opcionales: ninguno. Cuerpo de request: vacío. Respuesta exitosa 204: sin contenido. Respuesta error 409: { success: false, error: { code: has\_enrollments, message: No se puede eliminar porque tiene inscripciones activas } }.

GET /api/v1/academic-levels/{id}/prerequisites obtiene cadena de prerequisitos. Parámetros requeridos: Authorization header, id bigint en URL. Parámetros opcionales: ninguno. Query params: ninguno. Cuerpo de request: vacío. Respuesta exitosa 200: { success: true, data: { level\_id: 9, level\_name: Confirmación, prerequisites: \[ { level\_number: 8, level\_name: Pre-Confirmación, required: true }, { level\_number: 7, level\_name: Post-Comunión, required: false }, { level\_number: 6, level\_name: Primera Comunión, required: true, sacrament: true }, { level\_number: 5, level\_name: Pre-Comunión, required: true } \] } }. Respuesta error 404: { success: false, error: { code: not\_found, message: Nivel no encontrado } }.

POST /api/v1/academic-levels/check-eligibility verifica elegibilidad para nivel. Parámetros requeridos: Authorization header, student\_id bigint, target\_level integer. Parámetros opcionales: academic\_year integer. Cuerpo de request: { student\_id: 1, target\_level: 6, academic\_year: 2026 }. Respuesta exitosa 200: { success: true, data: { is\_eligible: true, student\_id: 1, student\_name: Juan Pérez, target\_level: 6, target\_level\_name: Primera Comunión, requirements\_met: { age\_check: true, previous\_level\_check: true, sacrament\_check: true, attendance\_check: true }, blocking\_reasons: \[\] } }. Respuesta exitosa 200 no elegible: { success: true, data: { is\_eligible: false, student\_id: 1, student\_name: Juan Pérez, target\_level: 6, target\_level\_name: Primera Comunión, requirements\_met: { age\_check: true, previous\_level\_check: false, sacrament\_check: true, attendance\_check: true }, blocking\_reasons: \[ Debe completar nivel 5 primero \] } }. Respuesta error 404: { success: false, error: { code: student\_not\_found, message: Estudiante no encontrado } }.

## ADDENDUM v2 — Escuela Catequística (2026-08-12)

Contrato preliminar para Flutter y clientes externos. Auth: Sanctum Bearer. Base: `/api/v1`. Roles/permisos según [PRD addendum](../02-REQUIREMENTS/PRD_ADDENDUM_ESCUELA_CATEQUISTICA.md).

### Año lectivo

- `GET /api/v1/school-years/current` — año `is_current` de la parroquia del usuario.
- `GET /api/v1/school-years` — listado (staff).
- `POST /api/v1/school-years` / `PATCH /api/v1/school-years/{id}` — `school_years.manage`.
- `POST /api/v1/school-years/{id}/activate` — marca current (desactiva el anterior).

### Inscripciones y pago

- `POST /api/v1/enrollments` — body: `student_id`, `academic_level_id`, `group_id?`. Crea `pending_payment` o `late_pending`.
- `GET /api/v1/enrollments/{id}`
- `POST /api/v1/enrollments/{id}/authorize-late` — requiere `enrollments.late_authorize`.
- `POST /api/v1/enrollments/{id}/pay/cash` — staff caja; crea Transaction paid + activa.
- `POST /api/v1/enrollments/{id}/pay/online` — responde `checkout_url` + `intent_id`.
- `POST /api/v1/webhooks/payments/{provider}` — sin sesión; firma del proveedor; idempotente.

Errores de dominio: `ENROLLMENT_REQUIRES_PAYMENT`, `ENROLLMENT_WINDOW_CLOSED`, `ENROLLMENT_ALREADY_ACTIVE`, `SCHOOL_YEAR_NOT_CURRENT`, `GROUP_CAPACITY_EXCEEDED`.

### Grupos

- `GET /api/v1/groups?school_year_id=&academic_level_id=`
- `POST /api/v1/groups` — `groups.manage`
- `GET /api/v1/groups/{id}/roster`
- `POST /api/v1/groups/{id}/assign-student` — `{ enrollment_id }`
- `POST /api/v1/groups/{id}/catechists` — `{ user_id, role: titular|auxiliar }`

### Asistencias QR temporal

- `POST /api/v1/attendance/qr-tokens` — `{ student_id }` (padre/estudiante autorizado). Respuesta: `{ token, expires_at, qr_payload }`.
- `POST /api/v1/attendance/scan` — `{ token, event_id, gps_lat?, gps_lng? }`. Cualquier catequista con `attendance.scan`.
- `GET /api/v1/liturgical-calendar/mine` — eventos asignados al catequista o a sus grupos.

### Retícula

- `GET/POST /api/v1/curriculum-schedules`
- `GET/POST /api/v1/curriculum-schedules/{id}/items`
- `POST /api/v1/curriculum-schedules/{id}/materialize`

### Evaluaciones

- `GET/POST /api/v1/evaluations`
- `PUT /api/v1/evaluations/{id}/scores` — scores numéricos y/o `qualitative_label` por categoría.
- Respuesta incluye `weighted_average` y `needs_attention` (true si ≤ 50).

### Convenciones

- Paginación: `page`, `per_page` (máx. server-side).
- Fechas ISO 8601 UTC.
- Idempotency-Key recomendado en pay/scan.
- OpenAPI se generará en la fase de implementación Flutter.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de documentación de endpoints de API para proyecto SIGC describiendo endpoints de autenticación, parroquias, estudiantes y niveles académicos con métodos HTTP, parámetros, requests, responses y ejemplos de uso para Laravel 11.

Versión 2.0.0 fecha 2026-08-12 addendum Escuela Catequística: school-years, enrollments+pago, groups, QR temporal, curriculum, evaluations cualitativas.

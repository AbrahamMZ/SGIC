## API\_RATE\_LIMITING.md \- LIMITACIÓN DE TASA DE API \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe los mecanismos de limitación de tasa (rate limiting) implementados en la API REST del Sistema Integral de Gestión Catequística SIGC. Define los límites por endpoint, por usuario, y por IP, las estrategias de throttling, las respuestas HTTP para límites excedidos, y las configuraciones personalizables. Sirve como referencia para desarrolladores que consumirán la API, para administradores que configurarán los límites, y para equipos de seguridad que auditarán las protecciones contra abuso.

## ESTRATEGIA DE RATE LIMITING

El sistema implementa limitación de tasa mediante Laravel RateLimiter configurado en app/Providers/RouteServiceProvider.php. La estrategia principal es sliding window que cuenta peticiones dentro de una ventana de tiempo deslizante. Los límites se aplican por combinación de usuario autenticado y dirección IP para prevenir evasión mediante múltiples cuentas. Los contadores de rate limiting se almacenan en cache (Redis o file) para acceso rápido y distribución entre múltiples servidores. Los límites se resetean automáticamente al finalizar la ventana de tiempo sin intervención manual. Las peticiones excedidas reciben respuesta HTTP 429 Too Many Requests con header Retry-After indicando segundos de espera.

## LÍMITES POR TIPO DE ENDPOINT

### Endpoints de Autenticación

Los endpoints de autenticación tienen límites estrictos por IP para prevenir ataques de fuerza bruta. POST /api/v1/auth/login tiene límite de 5 intentos por minuto por IP. POST /api/v1/auth/register tiene límite de 3 registros por hora por IP. POST /api/v1/auth/forgot-password tiene límite de 3 solicitudes por hora por IP. POST /api/v1/auth/reset-password tiene límite de 5 intentos por hora por IP. POST /api/v1/auth/logout no tiene límite (siempre permitido). GET /api/v1/auth/me tiene límite de 60 peticiones por minuto por usuario autenticado. PUT /api/v1/auth/profile tiene límite de 10 peticiones por minuto por usuario. PUT /api/v1/auth/password tiene límite de 5 intentos por minuto por usuario.

### Endpoints Públicos

Los endpoints públicos sin autenticación tienen límites moderados por IP. GET /api/v1/documents/verify/{folio} tiene límite de 30 verificaciones por minuto por IP. GET /api/v1/health tiene límite de 60 peticiones por minuto por IP. POST /api/v1/webhooks/whatsapp tiene límite de 100 webhooks por minuto por IP de Meta.

### Endpoints de Lectura con Autenticación

Los endpoints GET con autenticación tienen límites generosos por usuario. GET /api/v1/students tiene límite de 60 peticiones por minuto por usuario. GET /api/v1/attendance tiene límite de 60 peticiones por minuto por usuario. GET /api/v1/reports/\* tiene límite de 30 peticiones por minuto por usuario (reportes son pesados). GET /api/v1/audit/logs tiene límite de 30 peticiones por minuto por usuario.

### Endpoints de Escritura con Autenticación

Los endpoints POST, PUT, DELETE con autenticación tienen límites estrictos por usuario. POST /api/v1/students tiene límite de 30 creaciones por minuto por usuario. POST /api/v1/attendance tiene límite de 100 registros por minuto por usuario (para bulk). POST /api/v1/finance/transactions tiene límite de 60 transacciones por minuto por usuario. DELETE /api/v1/\* tiene límite de 30 eliminaciones por minuto por usuario.

### Endpoints de Archivos y PDFs

Los endpoints que generan o suben archivos tienen límites especiales por peso. POST /api/v1/students/{id}/documents tiene límite de 10 uploads por minuto por usuario y máximo 5MB por archivo. POST /api/v1/documents/*/certificate tiene límite de 20 generaciones por minuto por usuario (PDFs son pesados). POST /api/v1/reports/*/export/pdf tiene límite de 10 exportaciones por minuto por usuario. POST /api/v1/reports/\*/export/excel tiene límite de 10 exportaciones por minuto por usuario.

### Endpoints de Comunicación

Los endpoints que envían comunicaciones externas tienen límites muy estrictos por costo. POST /api/v1/communication/whatsapp tiene límite de 20 mensajes por minuto por usuario. POST /api/v1/communication/whatsapp/bulk tiene límite de 5 envíos masivos por hora por usuario y máximo 100 destinatarios por envío. POST /api/v1/communication/email tiene límite de 50 emails por hora por usuario.

## LÍMITES POR ROL DE USUARIO

### Super Admin

Los usuarios con rol super\_admin tienen límites elevados para operaciones administrativas. Límite base: 120 peticiones por minuto. Endpoints de auditoría: 60 peticiones por minuto. Endpoints de gestión de usuarios: 30 peticiones por minuto. Endpoints de configuración global: 20 peticiones por minuto. Excepción: Operaciones de prune y cleanup no tienen límite.

### Diocesan Admin

Los usuarios con rol diocesan\_admin tienen límites para consultas diocesanas. Límite base: 90 peticiones por minuto. Endpoints de reportes consolidados: 30 peticiones por minuto. Endpoints de lectura multi-parroquia: 60 peticiones por minuto. Endpoints de escritura: bloqueados (solo lectura).

### Parish Admin

Los usuarios con rol parish\_admin tienen límites estándar para gestión parroquial. Límite base: 60 peticiones por minuto. Endpoints de estudiantes: 60 peticiones por minuto. Endpoints de sacramentos: 30 peticiones por minuto. Endpoints financieros: 60 peticiones por minuto. Endpoints de documentos: 30 peticiones por minuto.

### Catechist

Los usuarios con rol catechist tienen límites para operación diaria en campo. Límite base: 60 peticiones por minuto. Endpoints de asistencias: 120 peticiones por minuto (alto por escaneo QR). Endpoints de evaluaciones: 60 peticiones por minuto. Endpoints de estudiantes: 30 peticiones por minuto (solo sus grupos). Endpoints de escritura: 60 peticiones por minuto.

### Treasurer

Los usuarios con rol treasurer tienen límites para operaciones financieras. Límite base: 60 peticiones por minuto. Endpoints de transacciones: 60 peticiones por minuto. Endpoints de reportes financieros: 30 peticiones por minuto. Endpoints de inventario: 60 peticiones por minuto. Endpoints de cierre de caja: 10 peticiones por día (solo un cierre diario válido).

### Parent

Los usuarios con rol parent tienen límites restringidos para consulta de hijos. Límite base: 30 peticiones por minuto. Endpoints de lectura de hijos: 30 peticiones por minuto. Endpoints de escritura: bloqueados (solo lectura). Endpoints de documentos: 10 descargas por hora.

## CONFIGURACIÓN EN LARAVEL

La configuración de rate limiting se define en app/Providers/RouteServiceProvider.php dentro del método boot. Se utiliza RateLimiter::for para definir limitadores personalizados. El limitador api se aplica a todas las rutas del grupo api mediante middleware throttle:api. El limitador auth se aplica específicamente a endpoints de autenticación mediante middleware throttle:auth. El limitador bulk se aplica a operaciones masivas mediante middleware throttle:bulk. El limitador documents se aplica a generación de documentos mediante middleware throttle:documents. El limitador communication se aplica a envíos de comunicación mediante middleware throttle:communication.

### Ejemplo de Configuración de Limitador

RateLimiter::for(api, function (Request $request) { return Limit::perMinute(60)-\>by($request-\>user()?-\>id ?: $request-\>ip()); }); RateLimiter::for(auth, function (Request $request) { return Limit::perMinute(5)-\>by($request-\>ip())-\>response(function ($headers) { return response({ success: false, error: { code: too\_many\_attempts, message: Demasiados intentos. Intente en 1 minuto } }, 429)-\>withHeaders($headers); }); }); RateLimiter::for(bulk, function (Request $request) { return Limit::perHour(5)-\>by($request-\>user()?-\>id); }); RateLimiter::for(documents, function (Request $request) { return Limit::perMinute(20)-\>by($request-\>user()?-\>id); }); RateLimiter::for(communication, function (Request $request) { return Limit::perMinute(20)-\>by($request-\>user()?-\>id)-\>response(function ($headers) { return response({ success: false, error: { code: communication\_limit\_exceeded, message: Límite de comunicaciones excedido } }, 429)-\>withHeaders($headers); }); });

## HEADERS DE RESPUESTA

Todas las respuestas de API incluyen headers de rate limiting para informar al cliente del estado actual. X-RateLimit-Limit indica el número máximo de peticiones permitidas en la ventana actual. X-RateLimit-Remaining indica el número de peticiones restantes antes de alcanzar el límite. X-RateLimit-Reset indica el timestamp Unix cuando el límite se resetea. Retry-After se incluye solo en respuestas 429 indicando segundos de espera antes de reintentar.

### Ejemplo de Headers en Respuesta Exitosa

HTTP/1.1 200 OK Content-Type: application/json X-RateLimit-Limit: 60 X-RateLimit-Remaining: 45 X-RateLimit-Reset: 1722520800 { success: true, data: {...} }

### Ejemplo de Headers en Respuesta 429

HTTP/1.1 429 Too Many Requests Content-Type: application/json X-RateLimit-Limit: 60 X-RateLimit-Remaining: 0 X-RateLimit-Reset: 1722520800 Retry-After: 45 { success: false, error: { code: rate\_limit\_exceeded, message: Demasiadas peticiones. Intente en 45 segundos } }

## MANEJO DE EXCESO DE LÍMITE

Cuando un usuario excede el límite de tasa, el sistema retorna respuesta HTTP 429 Too Many Requests. El cuerpo de la respuesta incluye campo success false, campo error con code rate\_limit\_exceeded y message descriptivo, y campo retry\_after con segundos de espera. El cliente debe esperar el tiempo indicado en header Retry-After antes de reintentar. Los reintentos antes del tiempo indicado resetean el contador y extienden el periodo de bloqueo. El logging registra todos los eventos de rate limit excedido para auditoría de seguridad. Las alertas se generan cuando un usuario excede límites 10 veces consecutivas indicando posible abuso.

### Ejemplo de Respuesta 429

{ success: false, error: { code: rate\_limit\_exceeded, message: Demasiadas peticiones. Intente nuevamente en 45 segundos., details: { limit: 60, window: 1 minute, retry\_after: 45 } } }

## EXCEPCIONES Y BYPASS

Ciertos usuarios y operaciones pueden estar exentos de rate limiting mediante configuración explícita. Los usuarios con rol super\_admin están exentos de límites en endpoints administrativos críticos mediante middleware skipThrottle. Las operaciones de sistema como jobs programados y webhooks verificados están exentos mediante bypass de rate limiter. Los endpoints de health check están exentos para permitir monitoreo externo continuo. Los endpoints de verificación pública de documentos tienen límites separados no compartidos con otros endpoints. El bypass se configura mediante método withoutMiddleware en controladores o mediante grupo de rutas especial.

## MONITOREO Y ALERTAS

El sistema monitorea eventos de rate limiting mediante logs en canal rate\_limit de Laravel. Los logs incluyen user\_id, IP, endpoint, limit\_exceeded, y timestamp. Las alertas se configuran en app/Exceptions/Handler.php para notificar cuando un usuario excede límites repetidamente. El dashboard de administración muestra métricas de rate limiting por endpoint y por usuario. Los reportes de seguridad incluyen conteo de eventos de rate limit excedido por periodo. Las tendencias de uso se analizan para ajustar límites según patrones reales de uso.

## RECOMENDACIONES PARA CLIENTES

Los clientes que consumen la API deben implementar las siguientes mejores prácticas para evitar exceder límites. Implementar retry con backoff exponencial cuando se recibe 429 esperando el tiempo de Retry-After. Agrupar peticiones cuando sea posible usando endpoints bulk en lugar de múltiples peticiones individuales. Cachear respuestas de endpoints de lectura que no cambian frecuentemente para reducir peticiones. Usar webhooks en lugar de polling para notificaciones de eventos. Monitorear headers X-RateLimit-Remaining para anticipar límites antes de excederlos. Implementar cola de peticiones en el cliente para distribuir carga uniformemente en el tiempo.

## AJUSTE DE LÍMITES

Los límites de tasa se pueden ajustar según necesidades operativas mediante configuración en RouteServiceProvider. Para aumentar límites editar el valor en Limit::perMinute(60) a valor mayor. Para disminuir límites editar el valor a valor menor para mayor protección. Para cambiar ventana de tiempo usar Limit::perHour en lugar de perMinute. Para cambiar clave de agrupación usar by($request-\>user()?-\>id) para por usuario o by($request-\>ip()) para por IP. Los cambios requieren deploy y afectan inmediatamente todas las peticiones subsiguientes. Se recomienda probar cambios en ambiente staging antes de producción.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de documentación de rate limiting para proyecto SIGC describiendo límites por endpoint, por rol, configuración en Laravel, headers de respuesta, manejo de exceso de límite, excepciones, monitoreo y recomendaciones para clientes para Laravel 11\.  

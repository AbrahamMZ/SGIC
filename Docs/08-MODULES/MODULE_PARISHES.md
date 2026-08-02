## MODULE\_PARISHES.md \- MÓDULO DE PARROQUIAS \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe el módulo de gestión de parroquias del Sistema Integral de Gestión Catequística SIGC. Define los modelos, controladores, vistas, reglas de negocio, y flujos de trabajo para la administración de parroquias en el sistema multi-tenant. Sirve como referencia para desarrolladores que implementarán este módulo y para equipos de testing que validarán su funcionamiento correcto.

## DESCRIPCIÓN DEL MÓDULO

El módulo de parroquias es el núcleo del sistema multi-tenant SIGC gestionando el aislamiento de datos entre las 84 parroquias de la Diócesis. Cada parroquia opera como un tenant independiente con sus propios usuarios, estudiantes, configuraciones, y datos. El módulo permite a super\_admin crear, editar, y gestionar todas las parroquias del sistema. Permite a parish\_admin gestionar solo su parroquia asignada. Implementa Row Level Security mediante Global Scope de Laravel filtrando todas las consultas por parish\_id. Incluye gestión de configuración parroquial, logos, horarios, parámetros de evaluación, y datos de contacto. La seguridad incluye validación de parish\_id en cada request, auditoría de todos los cambios, y prevención de acceso cruzado entre parroquias.

## MODELOS DE BASE DE DATOS

### Tabla parishes

La tabla parishes almacena la configuración de cada parroquia tenant con columnas id como bigint unsigned primary key auto\_increment, name como varchar(255) not null para nombre completo de la parroquia, code como varchar(50) unique not null para código único generado automáticamente (ej. PAR001, PAR002), address como text nullable para dirección física completa, phone como varchar(20) nullable para teléfono de contacto, email como varchar(255) nullable para correo electrónico institucional, logo\_path como varchar(500) nullable para ruta de archivo de logo parroquial, configuration\_json como json nullable para configuración personalizada en formato clave-valor incluyendo currency, timezone, language, date\_format, sacrament\_age\_communion, sacrament\_age\_confirmation, is\_active como tinyint(1) default 1 para indicar si la parroquia está activa en el sistema, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, unique index en code para validar unicidad, index en is\_active para filtrado de parroquias activas, y index en name para búsquedas. Las restricciones incluyen unique constraint en code previniendo duplicados, check constraint en is\_active aceptando solo valores 0 o 1, y foreign key relationships en tablas hijas con parish\_id.

### Tabla parish\_settings

La tabla parish\_settings almacena configuraciones avanzadas por parroquia con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned not null foreign key references parishes(id) on delete cascade, setting\_key como varchar(100) not null para clave de configuración, setting\_value como text nullable para valor de configuración, setting\_type como enum(string, number, boolean, json, file) not null para tipo de dato, is\_public como tinyint(1) default 0 para indicar si es visible en API pública, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en parish\_id, unique index en (parish\_id, setting\_key) para prevenir duplicados de configuración. Las restricciones incluyen foreign key constraint con cascade delete eliminando configuraciones al eliminar parroquia.

### Tabla parish\_admins

La tabla parish\_admins gestiona la relación entre usuarios y parroquias para administradores con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned not null foreign key references parishes(id) on delete cascade, user\_id como bigint unsigned not null foreign key references users(id) on delete cascade, role como varchar(50) not null con valores parish\_admin, vice\_parish\_admin, secretary, is\_primary como tinyint(1) default 0 para indicar administrador principal, assigned\_at como timestamp null, assigned\_by como bigint unsigned nullable foreign key references users(id), created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en parish\_id, foreign key en user\_id, unique index en (parish\_id, user\_id) para prevenir asignaciones duplicadas, e index en is\_primary para administrador principal. Las restricciones incluyen foreign key constraints con cascade delete, y validación de que solo un usuario tenga is\_primary true por parroquia.

### Tabla audit\_logs

La tabla audit\_logs registra todos los eventos de gestión de parroquias con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned nullable foreign key references parishes(id), user\_id como bigint unsigned nullable foreign key references users(id), action como varchar(100) not null con valores parish\_created, parish\_updated, parish\_activated, parish\_deactivated, parish\_deleted, configuration\_updated, admin\_assigned, admin\_removed, table\_name como varchar(100) not null, record\_id como bigint unsigned nullable, old\_values como json nullable, new\_values como json nullable, ip\_address como varchar(45) nullable, user\_agent como text nullable, y created\_at como timestamp default current\_timestamp. Los índices incluyen primary key en id, foreign key en parish\_id y user\_id, index en action, index en table\_name, index en created\_at, y composite index en (parish\_id, created\_at) para auditoría por parroquia.

## CONTROLADORES

### ParishController

El controlador ParishController gestiona la administración de parroquias extendiendo App/Http/Controllers/Controller con middleware auth y role super\_admin. El método index lista todas las parroquias con paginación filtrando por is\_active, search, y diocesan\_zone, retornando vista parishes/index con colección de parroquias incluyendo conteo de estudiantes, usuarios, y sacramentos por parroquia. El método show muestra detalles de parroquia específica incluyendo configuración completa, administradores asignados, estadísticas de uso, y actividad reciente, verificando permisos mediante ParishPolicy antes de retornar vista parishes/show. El método create muestra formulario de creación verificando permiso create mediante ParishPolicy. El método store valida datos con StoreParishRequest, crea parroquia con Parish::create, genera code único automáticamente, registra evento parish\_created en audit\_logs, y retorna redirect a parishes.index con mensaje de éxito. El método edit muestra formulario de edición verificando permiso update mediante ParishPolicy. El método update valida datos con UpdateParishRequest, actualiza parroquia con parish-\>update, registra cambios en audit\_logs con old\_values y new\_values, limpia caché de configuración, y retorna redirect a parishes.show con mensaje de éxito. El método activate activa parroquia desactivada con parish-\>update(\['is\_active' \=\> true\]), registra evento parish\_activated en audit\_logs, notifica a administradores asignados, y retorna redirect con mensaje de éxito. El método deactivate desactiva parroquia activa verificando que no tenga estudiantes activos, actualiza con parish-\>update(\['is\_active' \=\> false\]), registra evento parish\_deactivated en audit\_logs, invalida sesiones de usuarios de la parroquia, y retorna redirect con mensaje de éxito. El método delete elimina parroquia solo si no tiene datos (estudiantes, sacramentos, transacciones), ejecuta parish-\>delete() con cascade a tablas hijas, registra evento parish\_deleted en audit\_logs, y retorna redirect con mensaje de éxito. El método configuration muestra configuración de parroquia con todas las claves configurables. El método updateConfiguration actualiza configuración validando con ConfigurationRequest, actualiza configuration\_json con merge, registra evento configuration\_updated en audit\_logs, limpia caché de configuración con Config::clear(), y retorna redirect con mensaje de éxito. El method admins lista administradores de parroquia. El método assignAdmin asigna nuevo administrador validando que usuario existe y no está asignado a otra parroquia como primary, crea registro en parish\_admins, registra evento admin\_assigned en audit\_logs, envía email de notificación al administrador asignado, y retorna redirect con mensaje de éxito. El método removeAdmin remueve administrador verificando que no es el único primary, actualiza parish\_admins con delete o is\_active false, registra evento admin\_removed en audit\_logs, y retorna redirect con mensaje de éxito.

### ParishConfigController

El controlador ParishConfigController gestiona la configuración específica de cada parroquia extendiendo App/Http/Controllers/Controller con middleware auth y verified. El método edit muestra formulario de configuración para parish\_admin de su propia parroquia cargando todos los settings de parish\_settings. El método update valida datos con ParishConfigRequest, actualiza configuración con parish-\>configuration()-\>update(), actualiza settings individuales con ParishSetting::updateOrCreate(), registra cambios en audit\_logs, limpia caché con Config::clear(), y retorna redirect con mensaje de éxito. El método reset restaura configuración a valores default de la parroquia, registra evento configuration\_reset en audit\_logs, limpia caché, y retorna redirect con mensaje de confirmación.

## VISTAS

### parishes/index.blade.php

La vista parishes/index.blade.php extiende layouts.app con tabla de parroquias listadas. Incluye filtros por is\_active con dropdown (Todas, Activas, Inactivas), search por nombre o código, y diocesan\_zone si está configurado. Incluye tabla con columnas code, name, address, phone, email, students\_count, users\_count, status, created\_at, y actions. Incluye badges de estado (Activa en verde, Inactiva en rojo). Incluye acciones por fila (ver, editar, activar/desactivar, eliminar) visibles solo para super\_admin. Incluye botón de crear parroquia nueva visible solo para super\_admin. Incluye paginación en parte inferior. La tabla es ordenable por columnas y tiene búsqueda en tiempo real con DataTables.

### parishes/show.blade.php

La vista parishes/show.blade.php extiende layouts.app con detalles completos de parroquia. Incluye sección de información básica con code, name, address, phone, email, logo con preview. Incluye sección de configuración con valores de currency, timezone, language, date\_format, sacrament\_ages. Incluye sección de estadísticas con total estudiantes, total usuarios, total sacramentos, asistencias este mes, ingresos este mes. Incluye sección de administradores listando usuarios con rol en la parroquia. Incluye sección de actividad reciente con últimos 10 eventos de audit\_logs. Incluye botones de acción (editar, activar/desactivar, eliminar) visibles según permisos. Incluye gráficos de tendencias de estudiantes y sacramentos por año.

### parishes/create.blade.php

La vista parishes/create.blade.php extiende layouts.app con formulario de creación de parroquia. Incluye campo name requerido, campo code automático con botón de generar, campo address con textarea, campo phone con validación de formato, campo email con validación de formato, campo logo con upload y preview, sección de configuración inicial con currency dropdown (MXN, USD), timezone dropdown, language dropdown, sacrament\_age\_communion number (default 9), sacrament\_age\_confirmation number (default 12). Incluye checkbox de is\_active default true. Incluye botón submit con texto Crear Parroquia y botón cancel. La vista incluye validación en tiempo real con JavaScript y mensajes de error claros.

### parishes/edit.blade.php

La vista parishes/edit.blade.php extiende layouts.app con formulario de edición de parroquia. Precarga todos los campos con datos existentes de la parroquia. Campos editables incluyen name, address, phone, email, logo, is\_active. Campo code no editable (solo lectura) para preservar integridad. Sección de configuración editable con todos los parámetros. Incluye botón submit con texto Guardar Cambios y botón cancel. Incluye confirmación modal para cambios críticos como desactivar parroquia. La vista incluye validación en tiempo real y mensajes de éxito después de guardar.

### parishes/configuration.blade.php

La vista parishes/configuration.blade.php extiende layouts.app con formulario de configuración avanzada de parroquia. Incluye pestañas organizadas por categoría: General (currency, timezone, language, date\_format), Sacramentos (edades mínimas, requisitos, porcentajes de asistencia), Evaluaciones (pesos por categoría, umbrales de aprobación), Documentos (plantillas, logos, firmas), Notificaciones (emails, WhatsApp, templates), Finanzas (conceptos default, métodos de pago). Cada pestaña tiene campos relevantes con ayuda contextual. Incluye botón de guardar por pestaña y botón de guardar todo. Incluye botón de restaurar defaults con confirmación. La vista incluye validación en tiempo real y mensajes de éxito después de guardar.

### parishes/admins.blade.php

La vista parishes/admins.blade.php extiende layouts.app con gestión de administradores de parroquia. Incluye lista de administradores actuales con nombre, email, rol, fecha de asignación, asignado por, y estado (primario/secundario). Incluye botón de asignar nuevo administrador abriendo modal con búsqueda de usuarios. Incluye acciones por administrador (cambiar rol, hacer primario, remover) con confirmación. Incluye advertencia de no poder remover último administrador primario. Incluye historial de cambios de administradores con fechas y responsables. La vista incluye validación de permisos y mensajes de éxito después de cambios.

## REGLAS DE NEGOCIO

### RB-001 Creación de Parroquia

Solo usuarios con rol super\_admin pueden crear nuevas parroquias. El code de parroquia debe ser único en todo el sistema generado automáticamente con formato PAR seguido de número consecutivo de 3 dígitos. La parroquia se crea con is\_active true por defecto habilitando acceso inmediato. La configuración inicial se popula con valores default de la Diócesis. El creador de la parroquia se registra en audit\_logs con action parish\_created. Se asigna automáticamente un parish\_admin primary si se especifica durante creación.

### RB-002 Activación y Desactivación

Solo super\_admin puede activar o desactivar parroquias. La desactivación requiere que no haya estudiantes activos en la parroquia. La desactivación invalida todas las sesiones de usuarios de la parroquia inmediatamente. La desactivación no elimina datos históricos que permanecen accesibles en modo lectura. La activación restaura acceso completo a usuarios de la parroquia. Los eventos de activación/desactivación se registran en audit\_logs. Los administradores reciben email de notificación de cambio de estado.

### RB-003 Eliminación de Parroquia

Solo super\_admin puede eliminar parroquias permanentemente. La eliminación requiere que la parroquia no tenga datos (estudiantes, sacramentos, transacciones, usuarios). La eliminación ejecuta cascade delete en todas las tablas hijas mediante foreign keys. La eliminación es permanente e irreversible sin backup. El evento se registra en audit\_logs con action parish\_deleted. Se requiere confirmación explícita con checkbox de entendimiento de consecuencias. Se recomienda desactivar en lugar de eliminar para preservar historial.

### RB-004 Configuración de Parroquia

Cada parroquia tiene configuración independiente almacenada en column configuration\_json. Los cambios de configuración requieren rol parish\_admin o superior. Los cambios de configuración se registran en audit\_logs con old\_values y new\_values. Los cambios de configuración limpian caché de configuración automáticamente. Los cambios de edades sacramentales no afectan registros existentes solo nuevos. Los cambios de pesos de evaluación no afectan cálculos históricos solo futuros.

### RB-005 Administración de Parroquia

Cada parroquia debe tener al menos un administrador primario (parish\_admin con is\_primary true). Un usuario puede ser administrador en múltiples parroquias pero solo primario en una. El cambio de administrador primario requiere confirmación explícita. La remoción de administrador requiere que haya otro administrador disponible. Los eventos de asignación/remoción se registran en audit\_logs. Los administradores reciben email de notificación de cambios.

### RB-006 Aislamiento Multi-Tenant

Todas las consultas a datos de parroquia filtran automáticamente por parish\_id mediante Global Scope. Los usuarios de parroquia A no pueden acceder a datos de parroquia B en ninguna circunstancia. Los super\_admin pueden omitir el scope mediante withoutGlobalScope para funciones administrativas. Los diocesan\_admin pueden ver datos de todas las parroquias pero solo en modo lectura para reportes. El parish\_id se valida en cada request mediante middleware VerifyParishAccess. Los intentos de acceso cruzado se registran en audit\_logs como seguridad.

## FLUJOS DE TRABAJO

### Flujo de Creación de Parroquia

El super\_admin navega a /parishes desde menú de administración. El super\_admin hace click en crear parroquia nueva. El sistema muestra formulario de creación con campos requeridos. El super\_admin completa nombre, dirección, contacto, y configuración inicial. El sistema genera code automático PAR001, PAR002, etc. El super\_admin selecciona parish\_admin primary opcionalmente. El sistema valida datos con StoreParishRequest. El sistema crea parroquia con Parish::create. El sistema asigna administrador si se especificó. El sistema registra parish\_created en audit\_logs. El sistema envía email de bienvenida al administrador asignado. El sistema redirige a lista de parroquias con mensaje de éxito.

### Flujo de Configuración de Parroquia

El parish\_admin navega a /parish/configuration desde menú de su parroquia. El sistema carga configuración actual desde configuration\_json y parish\_settings. El parish\_admin modifica parámetros en pestañas organizadas. El sistema valida cambios en tiempo real con JavaScript. El parish\_admin hace click en guardar cambios. El sistema valida datos con ParishConfigRequest. El sistema actualiza configuration\_json con merge de cambios. El sistema actualiza parish\_settings individuales. El sistema registra configuration\_updated en audit\_logs con old y new values. El sistema limpia caché de configuración con Config::clear(). El sistema notifica a otros administradores de cambios críticos. El sistema redirige a configuración con mensaje de éxito.

### Flujo de Activación/Desactivación

El super\_admin navega a /parishes y filtra por is\_active. El super\_admin identifica parroquia a activar o desactivar. El super\_admin hace click en acción correspondiente. El sistema valida prerequisitos (no estudiantes activos para desactivar). El sistema muestra confirmación modal con consecuencias. El super\_admin confirma acción explícitamente. El sistema actualiza is\_active en parishes table. El sistema registra parish\_activated o parish\_deactivated en audit\_logs. El sistema invalida sesiones si es desactivación. El sistema envía emails de notificación a administradores. El sistema redirige a lista con mensaje de éxito.

### Flujo de Asignación de Administrador

El parish\_admin o super\_admin navega a /parishes/{id}/admins. El usuario hace click en asignar nuevo administrador. El sistema muestra modal con búsqueda de usuarios por email o nombre. El usuario selecciona usuario existente o crea nuevo. El usuario selecciona rol (parish\_admin, vice\_parish\_admin, secretary). El usuario marca is\_primary si es administrador principal. El sistema valida que usuario existe y no está asignado como primary en otra parroquia. El sistema crea registro en parish\_admins table. El sistema registra admin\_assigned en audit\_logs. El sistema envía email de notificación al administrador asignado. El sistema redirige a lista de administradores con mensaje de éxito.

## PERMISOS Y POLICIES

### ParishPolicy

La clase ParishPolicy define permisos para operaciones con parroquias extendiendo Illuminate/Auth/Access/Authorizable. El método viewAny verifica que usuario tiene rol super\_admin o diocesan\_admin para listar todas las parroquias, o parish\_admin para ver solo su parroquia. El método view verifica que usuario puede ver parroquia específica verificando mismo parish\_id o rol superior. El método create verifica que usuario tiene rol super\_admin para crear nuevas parroquias. El método update verifica que usuario puede editar parroquia verificando mismo parish\_id o rol super\_admin. El método delete verifica que usuario tiene rol super\_admin y parroquia no tiene datos. El método activate verifica que usuario tiene rol super\_admin para activar parroquias. El método deactivate verifica que usuario tiene rol super\_admin para desactivar parroquias. El método configure verifica que usuario tiene rol parish\_admin o superior para configurar su parroquia.

### RolePermissions

Los permisos por rol para módulo de parroquias se definen en config/permissions.php. super\_admin tiene permissions array con parishes:\* para acceso total a todas las parroquias. diocesan\_admin tiene permissions array con parishes:read para lectura de todas las parroquias. parish\_admin tiene permissions array con parishes:read, parishes:update, parishes:configure solo para su parish\_id. catechist, treasurer, y parent no tienen permisos al módulo de parroquias. Los permisos se verifican mediante middleware EnsureUserHasPermission en rutas protegidas.

## SEGURIDAD

### Aislamiento de Datos

Todos los modelos relacionados con parroquias incluyen Global Scope filtrando por parish\_id. El scope se aplica automáticamente en todas las consultas Eloquent previniendo acceso cruzado. Los super\_admin pueden omitir el scope mediante withoutGlobalScope() explícito. Los intentos de acceso sin parish\_id válido retornan 403 Forbidden. Las APIs incluyen validación de parish\_id en cada request mediante middleware. Los logs de auditoría registran todos los accesos con parish\_id para trazabilidad.

### Protección de Configuración

La configuración de parroquia se almacena encriptada en column configuration\_json. Las claves sensibles (API keys, contraseñas) se almacenan en tabla parish\_settings con encriptación adicional. Los cambios de configuración requieren autenticación renovada si son críticos. Los cambios de configuración se registran en audit\_logs con IP y user agent. Los exports de configuración requieren aprobación de super\_admin.

### Prevención de Eliminación Accidental

La eliminación de parroquias requiere verificación de datos existentes antes de permitir. La eliminación requiere confirmación explícita con checkbox de entendimiento. La eliminación requiere password de confirmación del super\_admin. La eliminación crea backup automático antes de ejecutar cascade delete. La eliminación se registra en audit\_logs con todos los detalles para recuperación si es necesario.

## PRUEBAS

### Unit Tests

El test ParishCreationTest verifica creación exitosa de parroquia con code único generado. El test ParishCreationTest verifica fallo de creación con code duplicado retornando error 409\. El test ParishActivationTest verifica activación de parroquia desactivada por super\_admin. El test ParishDeactivationTest verifica desactivación de parroquia sin estudiantes activos. El test ParishDeactivationTest verifica fallo de desactivación con estudiantes activos retornando error 409\. El test ParishDeletionTest verifica eliminación de parroquia vacía sin datos. El test ParishDeletionTest verifica fallo de eliminación con datos existentes retornando error 409\. El test ParishConfigurationTest verifica actualización de configuración con limpieza de caché. El test ParishAdminTest verifica asignación de administrador a parroquia. El test ParishAdminTest verifica fallo de asignación de administrador primario duplicado.

### Integration Tests

El test ParishFlowTest verifica flujo completo de creación, configuración, y activación de parroquia. El test MultiTenantIsolationTest verifica que usuarios de parroquia A no pueden acceder a datos de parroquia B. El test SuperAdminAccessTest verifica que super\_admin puede acceder a todas las parroquias. El test DiocesanAccessTest verifica que diocesan\_admin puede leer todas las parroquias pero no modificar. El test ParishConfigFlowTest verifica flujo completo de configuración de parroquia con validación de caché. El test AuditLogTest verifica que todos los eventos de parroquia se registran en audit\_logs correctamente.

### Security Tests

El test TenantIsolationTest verifica que Global Scope filtra correctamente por parish\_id en todas las consultas. El test BypassAttemptTest verifica que intentos de omitir scope sin permiso retornan 403\. El test SQLInjectionTest verifica que inputs de parroquia son sanitizados previniendo inyección SQL. El test XSSProtectionTest verifica que outputs de parroquia son escapados previniendo XSS. El test CSRFProtectionTest verifica que formularios POST de parroquia requieren token CSRF válido. El test RateLimitTest verifica que endpoints de parroquia tienen rate limiting configurado correctamente.

## CONFIGURACIÓN

### Config Parish

El archivo config/parish.php configura opciones globales de parroquias incluyendo default\_currency con valor MXN, default\_timezone con valor America/Mexico\_City, default\_language con valor es, code\_pattern con valor PAR000 para generación automática, min\_sacrament\_age\_communion con valor 9, min\_sacrament\_age\_confirmation con valor 12, default\_attendance\_percentage con valor 80.00, y allow\_multi\_parish\_admin con valor true.

### Config Multi-Tenant

El archivo config/multi-tenant.php configura aislamiento multi-tenant incluyendo scope\_class con valor App/Scopes/ParishScope, middleware con valor App/Http/Middleware/VerifyParishAccess, bypass\_roles array con super\_admin y diocesan\_admin, audit\_all\_accesses con valor true, y cache\_prefix con valor parish\_ para aislamiento de caché.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de documentación del módulo de parroquias para proyecto SIGC describiendo modelos, controladores, vistas, reglas de negocio, flujos de trabajo, permisos, policies, seguridad y pruebas para Laravel 11 con MySQL 8.0 y arquitectura multi-tenant.  

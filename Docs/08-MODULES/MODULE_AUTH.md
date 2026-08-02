## MODULE\_AUTH.md \- MÓDULO DE AUTENTICACIÓN \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe el módulo de autenticación y gestión de usuarios del Sistema Integral de Gestión Catequística SIGC. Define los modelos, controladores, vistas, reglas de negocio, y flujos de trabajo para el registro, login, recuperación de contraseña, y gestión de roles de usuario. Sirve como referencia para desarrolladores que implementarán este módulo y para equipos de testing que validarán su funcionamiento correcto.

## DESCRIPCIÓN DEL MÓDULO

El módulo de autenticación es el punto de entrada principal al sistema SIGC gestionando la identidad y acceso de todos los usuarios. Implementa autenticación mediante Laravel Sanctum con tokens de acceso que expiran en 24 horas. Soporta seis roles de usuario con permisos diferenciados: super\_admin, diocesan\_admin, parish\_admin, catechist, treasurer, y parent. El módulo incluye registro de usuarios con aprobación de administrador, login con email y contraseña, recuperación de contraseña mediante email, gestión de perfil de usuario, y registro de auditoría de todos los accesos. La seguridad incluye encriptación de contraseñas con bcrypt, rate limiting para prevenir fuerza bruta, y Row Level Security para aislamiento de datos por parroquia.

## MODELOS DE BASE DE DATOS

### Tabla users

La tabla users almacena todas las credenciales y perfiles de usuario con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned nullable foreign key references parishes(id), name como varchar(255) not null, email como varchar(255) unique not null, password como varchar(255) not null, role como enum con valores super\_admin, diocesan\_admin, parish\_admin, catechist, treasurer, parent not null, phone como varchar(20) nullable, is\_active como tinyint(1) default 1, last\_login\_at como timestamp nullable, last\_login\_ip como varchar(45) nullable, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en parish\_id, unique index en email, index en role, index en is\_active, y composite index en parish\_id y role. Las restricciones incluyen unique constraint en email previniendo cuentas duplicadas, foreign key constraint con on delete set null permitiendo que super\_admin no tenga parish\_id, y check constraint en is\_active aceptando solo 0 o 1\.

### Tabla password\_reset\_tokens

La tabla password\_reset\_tokens almacena tokens de recuperación de contraseña con columnas email como varchar(255) primary key, token como varchar(255) not null, y created\_at como timestamp null. Los índices incluyen primary key en email e index en created\_at para purga de tokens expirados. Las restricciones incluyen que los tokens expiran automáticamente después de 1 hora mediante job programado.

### Tabla personal\_access\_tokens

La tabla personal\_access\_tokens de Laravel Sanctum almacena tokens de acceso API con columnas id como bigint unsigned primary key auto\_increment, tokenable\_type como varchar(255) not null, tokenable\_id como bigint unsigned not null, name como varchar(255) not null, token como varchar(64) unique not null, abilities como text nullable, last\_used\_at como timestamp nullable, expires\_at como timestamp nullable, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, unique index en token, e index en tokenable\_type y tokenable\_id para relaciones polimórficas.

### Tabla audit\_logs

La tabla audit\_logs registra todos los eventos de autenticación con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned nullable, user\_id como bigint unsigned nullable, action como varchar(100) not null con valores login\_success, login\_failed, logout, password\_reset\_requested, password\_reset\_success, profile\_updated, password\_changed, table\_name como varchar(100) not null, record\_id como bigint unsigned nullable, old\_values como json nullable, new\_values como json nullable, ip\_address como varchar(45) nullable, user\_agent como text nullable, y created\_at como timestamp default current\_timestamp. Los índices incluyen primary key en id, foreign key en parish\_id y user\_id, index en action, index en table\_name, index en created\_at, y composite index en user\_id y created\_at.

## CONTROLADORES

### AuthController

El controlador AuthController gestiona todos los endpoints de autenticación extendiendo App/Http/Controllers/Controller. El método showLoginForm retorna vista de login para usuarios no autenticados. El método login procesa credenciales de email y password validando con Auth::attempt, registrando evento en audit\_logs, actualizando last\_login\_at y last\_login\_ip en tabla users, generando token Sanctum con createToken, y retornando redirect al dashboard según rol del usuario. El método logout invalida token actual con auth()-\>user()-\>currentAccessToken()-\>delete(), registrando evento logout en audit\_logs, y retornando redirect a login. El método register muestra formulario de registro para nuevos usuarios. El método store procesa registro validando datos con RegisterRequest, creando usuario con User::create con password hasheado, enviando email de verificación, registrando evento en audit\_logs, y retornando redirect a login con mensaje de aprobación pendiente. El método forgotPassword muestra formulario de recuperación. El método sendResetLink valida email, genera token con Password::createToken, envía email con ResetPassword notification, registra evento en audit\_logs, y retorna back con mensaje de éxito. El método showResetForm muestra formulario de reset con token válido. El método reset valida token y password, actualiza contraseña con user-\>forceFill y save, invalida todos los tokens existentes, registra evento en audit\_logs, y retorna redirect a login.

### UserController

El controlador UserController gestiona la administración de usuarios extendiendo App/Http/Controllers/Controller con middleware auth y role. El método index lista usuarios con paginación filtrando por parish\_id del usuario autenticado mediante scope global, retornando vista users/index con colección de usuarios. El método show muestra detalles de usuario específico verificando permisos mediante UserPolicy antes de retornar vista users/show. El método create muestra formulario de creación verificando permiso create mediante UserPolicy. El método store valida datos con StoreUserRequest, crea usuario con User::create, asigna rol y parish\_id, registra evento en audit\_logs, y retorna redirect a users.index con mensaje de éxito. El método edit muestra formulario de edición verificando permiso update mediante UserPolicy. El método update valida datos con UpdateUserRequest, actualiza usuario con user-\>update, registra cambios en audit\_logs con old\_values y new\_values, y retorna redirect a users.show con mensaje de éxito. El método delete desactiva usuario con user-\>update(\['is\_active' \=\> false\]) en lugar de eliminar para preservar historía, registra evento en audit\_logs, y retorna redirect a users.index con mensaje de éxito. El método profile muestra perfil del usuario autenticado. El método updateProfile actualiza perfil del usuario autenticado validando datos, actualizando con auth()-\>user()-\>update, y registrando evento en audit\_logs. El método changePassword actualiza contraseña del usuario autenticado validando current\_password, actualizando con auth()-\>user()-\>update(\['password' \=\> Hash::make($newPassword)\]), invalidando tokens existentes, y registrando evento en audit\_logs.

## VISTAS

### login.blade.php

La vista login.blade.php extiende layouts.guest con formulario de autenticación. Incluye logo de la parroquia desde configuración, campo email con tipo email requerido y autofocus, campo password con tipo password requerido y toggle de visibilidad, checkbox de remember me opcional, enlace a forgot password, enlace a register para nuevos usuarios, y botón submit con texto Ingresar. La vista incluye validación de errores con @error directives mostrando mensajes en rojo debajo de cada campo. La vista es responsiva con TailwindCSS funcionando en móviles y desktop.

### register.blade.php

La vista register.blade.php extiende layouts.guest con formulario de registro de usuario. Incluye campo name requerido, campo email requerido con validación de formato, campo password requerido con indicador de fortaleza, campo password\_confirmation requerido, select de role con opciones limitadas (solo catechist, treasurer, parent para auto-registro), select de parish\_id opcional cargado desde base de datos, checkbox de términos y privacidad requerido, y botón submit con texto Registrarse. La vista incluye validación en tiempo real con JavaScript y mensajes de error claros.

### dashboard.blade.php

La vista dashboard.blade.php extiende layouts.app con contenido dinámico según rol del usuario. Para super\_admin muestra métricas globales de todas las parroquias. Para diocesan\_admin muestra reportes consolidados diocesanos. Para parish\_admin muestra métricas de su parroquia con accesos rápidos a módulos principales. Para catechist muestra sus grupos asignados y asistencias recientes. Para treasurer muestra resumen financiero y cobros pendientes. Para parent muestra información de sus hijos con accesos rápidos a calificaciones y asistencias. La vista incluye menú de navegación lateral colapsable en móviles, barra superior con perfil de usuario y notificaciones, y widgets de métricas clave.

### users/index.blade.php

La vista users/index.blade.php extiende layouts.app con tabla de usuarios listados. Incluye filtros por role, parish\_id, y is\_active con dropdowns, tabla con columnas name, email, role, parish, last\_login, status, y actions, paginación en parte inferior, botón de crear usuario nuevo visible solo para usuarios con permiso create, y acciones por fila (ver, editar, desactivar) visibles según permisos de UserPolicy. La tabla es ordenable por columnas y tiene búsqueda en tiempo real.

### users/show.blade.php

La vista users/show.blade.php extiende layouts.app con detalles completos de usuario. Incluye sección de información personal con name, email, phone, role, parish, fecha de creación, y último login. Incluye sección de estadísticas de uso con total de logins, últimos 5 accesos con IP y user agent, y acciones recientes en audit\_logs. Incluye sección de permisos mostrando capacidades del rol en formato de badges. Incluye botones de acción (editar, desactivar) visibles según permisos.

### profile.blade.php

La vista profile.blade.php extiende layouts.app con formulario de perfil de usuario autenticado. Incluye sección de información personal con campos editables name, phone, photo upload con preview. Incluye sección de seguridad con cambio de contraseña requiriendo current\_password, new password, y confirmation. Incluye sección de preferencias con timezone, language, y notificaciones. Incluye botón de guardar cambios y botón de cancelar. La vista incluye validación en tiempo real y mensajes de éxito después de guardar.

## REGLAS DE NEGOCIO

### RB-001 Registro de Usuario

Los usuarios pueden auto-registrarse solo con roles catechist, treasurer, o parent. Los roles super\_admin, diocesan\_admin, y parish\_admin solo pueden ser creados por otro super\_admin mediante interfaz de administración. El registro requiere email único verificado mediante enlace de confirmación. El registro requiere password con mínimo 8 caracteres, una mayúscula, un número, y un carácter especial. El registro requiere aceptación de términos y privacidad. Los usuarios registrados quedan en estado pending\_approval hasta que un parish\_admin o super\_admin los active. El registro se registra en audit\_logs con IP y user agent.

### RB-002 Login de Usuario

El login requiere email registrado y contraseña válida verificada con bcrypt. El login falla después de 5 intentos incorrectos bloqueando cuenta por 30 minutos. El login exitoso actualiza last\_login\_at y last\_login\_ip en tabla users. El login exitoso genera token Sanctum con expiración de 24 horas. El login exitoso se registra en audit\_logs con acción login\_success. El login fallido se registra en audit\_logs con acción login\_failed sin revelar si email existe. El login desde nuevo dispositivo requiere verificación de email opcional configurada por parroquia.

### RB-003 Recuperación de Contraseña

La recuperación de contraseña requiere email registrado válido. El token de recuperación expira después de 1 hora de generado. El token es de un solo uso invalidándose después de usar. El email de recuperación no revela si el email existe en el sistema por seguridad. El reset exitoso invalida todos los tokens existentes del usuario forzando logout en todos los dispositivos. El reset exitoso se registra en audit\_logs con acción password\_reset\_success. El reset fallido se registra en audit\_logs sin revelar razón específica.

### RB-004 Gestión de Roles

El rol super\_admin tiene acceso total a todas las parroquias y funciones del sistema. El rol diocesan\_admin tiene acceso de lectura a todas las parroquias para reportes diocesanos. El rol parish\_admin tiene acceso total solo a su parish\_id asignado. El rol catechist tiene acceso limitado a sus grupos asignados dentro de su parish\_id. El rol treasurer tiene acceso solo al módulo financiero de su parish\_id. El rol parent tiene acceso de solo lectura a datos de sus hijos dentro de su parish\_id. El cambio de rol requiere aprobación de super\_admin y se registra en audit\_logs.

### RB-005 Aislamiento Multi-Tenant

Los usuarios con parish\_id solo pueden ver y modificar datos de su parish\_id mediante Global Scope de Laravel. Los usuarios super\_admin pueden omitir el scope mediante withoutGlobalScope para funciones administrativas. Los usuarios diocesan\_admin pueden ver datos de todas las parroquias pero no modificar mediante Policy de solo lectura. El parish\_id se valida en cada request mediante middleware VerifyParishAccess. El cambio de parish\_id para un usuario requiere aprobación de super\_admin y se registra en audit\_logs.

### RB-006 Auditoría de Accesos

Todos los eventos de autenticación se registran en audit\_logs incluyendo login, logout, reset de password, y cambio de perfil. Los logs incluyen user\_id, parish\_id, action, ip\_address, user\_agent, y timestamp. Los logs de acceso a datos sensibles (expedientes de menores) se registran obligatoriamente. Los logs se retienen por mínimo 12 meses mediante política de purga programada. Las alertas se generan cuando un usuario accede a más de 50 expedientes en un día o realiza más de 100 acciones en una hora. Los logs son inmutables sin permisos de UPDATE o DELETE para usuarios de aplicación.

## FLUJOS DE TRABAJO

### Flujo de Registro de Usuario

El usuario navega a /register desde página de login. El usuario completa formulario con name, email, password, password\_confirmation, role, y parish\_id opcional. El sistema valida datos en frontend con JavaScript y backend con StoreUserRequest. El sistema verifica que email no existe previamente en base de datos. El sistema hashea password con bcrypt costo 12\. El sistema crea usuario con is\_active false pendiente de aprobación. El sistema envía email de verificación con token único. El sistema registra evento register en audit\_logs con IP y user agent. El sistema muestra mensaje de aprobación pendiente al usuario. El parish\_admin recibe notificación de nuevo usuario pendiente. El parish\_admin revisa y aprueba usuario cambiando is\_active a true. El usuario recibe email de aprobación y puede hacer login.

### Flujo de Login de Usuario

El usuario navega a /login desde cualquier página protegida. El usuario ingresa email y password en formulario. El sistema valida datos en frontend y backend con LoginRequest. El sistema busca usuario por email verificando is\_active true. El sistema verifica password con Hash::check contra hash almacenado. El sistema incrementa contador de intentos fallidos en cache si password incorrecto. El sistema bloquea cuenta después de 5 intentos fallidos por 30 minutos. El sistema genera token Sanctum con createToken si credentials válidas. El sistema actualiza last\_login\_at y last\_login\_ip en users. El sistema registra login\_success en audit\_logs. El sistema redirige a dashboard según rol del usuario.

### Flujo de Recuperación de Contraseña

El usuario navega a /forgot-password desde página de login. El usuario ingresa email en formulario. El sistema valida formato de email sin revelar si existe. El sistema genera token aleatorio de 60 caracteres. El sistema almacena token en password\_reset\_tokens con created\_at timestamp. El sistema envía email con ResetPassword notification incluyendo enlace con token. El sistema registra password\_reset\_requested en audit\_logs. El usuario recibe email y hace click en enlace. El sistema valida token existente y no expirado (menos de 1 hora). El sistema muestra formulario de reset con password y confirmation. El usuario ingresa nueva contraseña. El sistema valida password cumpliendo requisitos de fortaleza. El sistema actualiza password con Hash::make. El sistema invalida todos los personal\_access\_tokens del usuario. El sistema elimina token de password\_reset\_tokens. El sistema registra password\_reset\_success en audit\_logs. El sistema redirige a login con mensaje de éxito.

### Flujo de Gestión de Usuarios

El parish\_admin navega a /users desde menú de administración. El sistema lista usuarios de su parish\_id con paginación y filtros. El parish\_admin hace click en crear usuario nuevo. El sistema muestra formulario de creación con campos requeridos. El parish\_admin completa formulario y envía. El sistema valida datos con StoreUserRequest. El sistema crea usuario con User::create. El sistema asigna rol y parish\_id automáticamente. El sistema registra user\_created en audit\_logs. El sistema redirige a lista de usuarios con mensaje de éxito. Para editar el parish\_admin hace click en usuario específico. El sistema muestra detalles y formulario de edición. El parish\_admin modifica campos permitidos. El sistema valida cambios con UpdateUserRequest. El sistema actualiza usuario con user-\>update. El sistema registra cambios en audit\_logs con old\_values y new\_values. El sistema redirige a detalles con mensaje de éxito. Para desactivar el parish\_admin hace click en desactivar. El sistema actualiza is\_active false sin eliminar registro. El sistema registra user\_deactivated en audit\_logs. El sistema invalida tokens activos del usuario desactivado. El sistema redirige a lista con mensaje de éxito.

## PERMISOS Y POLICIES

### UserPolicy

La clase UserPolicy define permisos para operaciones con usuarios extendiendo Illuminate/Auth/Access/Authorizable. El método viewAny verifica que usuario tiene rol parish\_admin o superior para listar usuarios de su parroquia. El método view verifica que usuario puede ver perfil específico verificando mismo parish\_id o rol superior. El método create verifica que usuario tiene rol parish\_admin o super\_admin para crear nuevos usuarios. El método update verifica que usuario puede editar otro usuario verificando parish\_id y que no está modificando a alguien con rol superior. El método delete verifica que usuario tiene rol parish\_admin y no está eliminando a otro parish\_admin o rol superior. El método restore no está permitido (los usuarios no se eliminan solo desactivan). El método forceDelete no está permitido nunca.

### RolePermissions

Los permisos por rol se definen en config/permissions.php como array asociativo. super\_admin tiene permissions array con wildcard \* para acceso total. diocesan\_admin tiene permissions array con suffijo :read para todas las recursos. parish\_admin tiene permissions array con CRUD completo para su parish\_id. catechist tiene permissions array limitados a students, attendances, evaluations con sufijo :create y :update. treasurer tiene permissions array limitados a finance, inventory con CRUD completo. parent tiene permissions array limitados a students con sufijo :read solo para sus hijos. Los permisos se verifican mediante middleware EnsureUserHasPermission en rutas protegidas.

## SEGURIDAD

### Encriptación de Contraseñas

Las contraseñas se hashean con bcrypt usando Hash::make con costo 12 configurado en config/hashing.php. Las contraseñas nunca se almacenan en texto plano en base de datos. Las contraseñas nunca se muestran en interfaces ni se envían por email. Las contraseñas se verifican con Hash::check comparando hash sin exponer valor original. Las contraseñas se actualizan solo mediante flujo de changePassword con validación de current\_password.

### Protección de Sesiones

Las sesiones usan tokens Sanctum almacenados en tabla personal\_access\_tokens con hash SHA-256. Los tokens expiran automáticamente después de 24 horas configurado en config/sanctum.php. Los tokens se invalidan al logout eliminando registro de la base de datos. Los tokens se regeneran en cada login previniendo session fixation. Los tokens incluyen nombre de dispositivo para identificación y revocación selectiva. Las sesiones concurrentes están limitadas a 3 dispositivos por usuario configurado en middleware.

### Protección de Datos

Los datos de usuarios se protegen con Row Level Security mediante Global Scope filtrando por parish\_id. Los emails de usuarios no se muestran públicamente solo a administradores autorizados. Los logs de auditoría con IP y user agent se retienen por 12 meses mínimo. Los datos sensibles como phone se pueden encriptar opcionalmente con cast encrypt en modelo User. Los exports de datos de usuarios requieren aprobación de parish\_admin y se registran en audit\_logs.

## PRUEBAS

### Unit Tests

El test LoginTest verifica login exitoso con credenciales válidas retornando token y redirección correcta. El test LoginTest verifica login fallido con credenciales inválidas retornando error 401\. El test LoginTest verifica bloqueo de cuenta después de 5 intentos fallidos. El test RegisterTest verifica registro exitoso creando usuario con is\_active false. El test RegisterTest verifica registro fallido con email duplicado retornando error 409\. El test PasswordResetTest verifica solicitud de reset enviando email con token. El test PasswordResetTest verifica reset exitoso actualizando contraseña e invalidando tokens. El test LogoutTest verifica logout invalidando token actual. El test UserRoleTest verifica que cada rol tiene acceso solo a rutas permitidas. El test UserPolicyTest verifica que UserPolicy retorna correcto para cada combinación de usuario y recurso.

### Integration Tests

El test RegisterFlowTest verifica flujo completo de registro desde formulario hasta aprobación de admin. El test LoginFlowTest verifica flujo completo de login con redirección a dashboard según rol. El test PasswordResetFlowTest verifica flujo completo de recuperación de contraseña desde solicitud hasta reset exitoso. El test UserManagementTest verifica CRUD completo de usuarios por parish\_admin. El test MultiTenantTest verifica que usuarios de parroquia A no pueden acceder a datos de parroquia B. El test AuditLogTest verifica que todos los eventos de autenticación se registran en audit\_logs correctamente.

### Security Tests

El test BruteForceTest verifica que cuenta se bloquea después de 5 intentos fallidos de login. El test TokenExpirationTest verifica que token expira después de 24 horas requiriendo nuevo login. El test SQLInjectionTest verifica que inputs de login son sanitizados previniendo inyección SQL. El test XSSProtectionTest verifica que outputs de usuario son escapados previniendo XSS. El test CSRFProtectionTest verifica que formularios POST requieren token CSRF válido. El test RateLimitTest verifica que endpoints de autenticación tienen rate limiting configurado correctamente.

## CONFIGURACIÓN

### Config Auth

El archivo config/auth.php configura providers con users usando eloquent y model App/Models/User. Configura guards con web usando session provider y api usando sanctum provider. Configura passwords con users table password\_reset\_tokens y expire 60 minutos. Configura password\_timeout con 900 segundos para re-autenticación de operaciones sensibles.

### Config Sanctum

El archivo config/sanctum.php configura expiration en 1440 minutos (24 horas). Configura prefix como personal-access-token para tabla de tokens. Configura middleware con auth:sanctum para protección de rutas API. Configura stateful domains para autenticación desde frontend en mismos dominios.

### Config Permissions

El archivo config/permissions.php define array de permisos por rol con formato resource:action. Incluye permisos para todos los módulos del sistema (students, attendances, evaluations, sacraments, finance, etc.). Incluye wildcard \* para super\_admin acceso total. Incluye suffijos :read, :create, :update, :delete para acciones específicas.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de documentación del módulo de autenticación para proyecto SIGC describiendo modelos, controladores, vistas, reglas de negocio, flujos de trabajo, permisos, policies, seguridad y pruebas para Laravel 11 con Sanctum y MySQL 8.0.  

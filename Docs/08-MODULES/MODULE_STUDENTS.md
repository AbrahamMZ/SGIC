## MODULE\_STUDENTS.md \- MÓDULO DE ESTUDIANTES \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe el módulo de gestión de estudiantes del Sistema Integral de Gestión Catequística SIGC. Define los modelos, controladores, vistas, reglas de negocio, y flujos de trabajo para el registro, administración, y seguimiento de catequizandos en el sistema. Sirve como referencia para desarrolladores que implementarán este módulo y para equipos de testing que validarán su funcionamiento correcto.

## DESCRIPCIÓN DEL MÓDULO

El módulo de estudiantes es el núcleo operativo del sistema SIGC gestionando todo el ciclo de vida del catequizando desde inscripción hasta graduación. Permite registrar datos personales completos, documentos de respaldo, contactos familiares, historial académico, y sacramentos recibidos. Implementa generación automática de códigos QR únicos para credenciales y asistencias. Soporta transferencia de estudiantes entre parroquias manteniendo historial completo. Incluye búsqueda avanzada, filtros por nivel y estado, y reportes de progreso. La seguridad incluye protección de datos de menores conforme a ley mexicana, auditoría de todos los accesos a expedientes, y validación de permisos por rol para visualizar o modificar datos.

## MODELOS DE BASE DE DATOS

### Tabla students

La tabla students almacena todos los datos personales de catequizandos con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned not null foreign key references parishes(id) on delete restrict, qr\_code como varchar(255) unique not null para código QR único generado automáticamente, first\_name como varchar(100) not null para nombre del estudiante, last\_name como varchar(100) not null para apellidos completos, birth\_date como date not null para fecha de nacimiento usada en validación de edad sacramental, gender como enum('M', 'F') nullable para género del estudiante, address como text nullable para domicilio completo, blood\_type como varchar(10) nullable para tipo de sangre en caso de emergencia médica, allergies como text nullable para registrar alergias conocidas, medical\_conditions como text nullable para condiciones médicas relevantes, photo\_path como varchar(500) nullable para ruta de foto de credencial, current\_level como int default 0 para nivel académico actual del estudiante (0-9), status como enum('active', 'graduated', 'transferred', 'inactive') default 'active' para estado del estudiante en el sistema, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en parish\_id, unique index en qr\_code para validar unicidad de credencial, index en birth\_date para validación de edad, index en current\_level para filtrado por nivel, index en status para estudiantes activos, y composite index en (parish\_id, status) para consultas multi-tenant frecuentes. Las restricciones incluyen foreign key constraint con restrict delete previniendo eliminación de parroquia con estudiantes activos, unique constraint en qr\_code generado mediante función hash única, y check constraint en current\_level entre 0 y 9\.

### Tabla family\_contacts

La tabla family\_contacts almacena información de padres, madres, padrinos y tutores legales de cada catequizando con columnas id como bigint unsigned primary key auto\_increment, student\_id como bigint unsigned not null foreign key references students(id) on delete cascade para vincular contacto con estudiante, relationship como enum('father', 'mother', 'godfather', 'godmother', 'guardian') not null para tipo de relación familiar, full\_name como varchar(255) not null para nombre completo del contacto, phone como varchar(20) not null para teléfono principal, whatsapp\_enabled como tinyint(1) default 0 para indicar si recibe notificaciones WhatsApp, email como varchar(255) nullable para correo electrónico, address como text nullable para dirección del contacto, ine\_path como varchar(500) nullable para ruta de identificación oficial escaneada, is\_primary como tinyint(1) default 0 para marcar contacto principal del estudiante, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en student\_id con cascade delete, index en relationship para filtrado por tipo de familiar, index en whatsapp\_enabled para contactos con notificaciones activas, index en is\_primary para contacto principal, y composite index en (student\_id, is\_primary) para búsqueda de contacto principal. Las restricciones incluyen foreign key constraint con cascade delete eliminando contactos al eliminar estudiante, y validación mediante trigger de máximo un contacto principal por estudiante.

### Tabla documents

La tabla documents almacena referencias a archivos digitales subidos al sistema como evidencias y respaldos con columnas id como bigint unsigned primary key auto\_increment, student\_id como bigint unsigned not null foreign key references students(id) on delete cascade para vincular documento con estudiante, document\_type como enum('baptism\_certificate', 'birth\_certificate', 'ine', 'address\_proof', 'godfather\_letter', 'photo', 'medical\_certificate') not null para categoría del documento, file\_path como varchar(500) not null para ruta de almacenamiento del archivo, file\_name como varchar(255) not null para nombre original del archivo, file\_size como int nullable para tamaño en bytes, mime\_type como varchar(100) nullable para tipo MIME del archivo, uploaded\_by como bigint unsigned not null foreign key references users(id) para registrar quién subió el documento, verified\_by como bigint unsigned nullable foreign key references users(id) para usuario que verificó el documento, verified\_at como timestamp nullable para fecha de verificación, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en student\_id con cascade delete, foreign key en uploaded\_by, foreign key en verified\_by con on delete set null, index en document\_type para filtrado por categoría, index en verified\_at para documentos pendientes de verificación, y composite index en (student\_id, document\_type) para búsqueda de documentos por estudiante. Las restricciones incluyen foreign key constraints validando existencia de estudiante y usuarios, y check constraint en file\_size limitando a máximo 5MB validado también en aplicación Laravel.

### Tabla student\_transfers

La tabla student\_transfers registra todas las transferencias de estudiantes entre parroquias con columnas id como bigint unsigned primary key auto\_increment, student\_id como bigint unsigned not null foreign key references students(id) para estudiante transferido, source\_parish\_id como bigint unsigned not null foreign key references parishes(id) para parroquia de origen, target\_parish\_id como bigint unsigned not null foreign key references parishes(id) para parroquia de destino, transfer\_code como varchar(100) unique not null para código único de transferencia, status como enum('pending', 'accepted', 'rejected', 'cancelled') default 'pending' para estado de transferencia, requested\_by como bigint unsigned not null foreign key references users(id) para usuario que solicitó, accepted\_by como bigint unsigned nullable foreign key references users(id) para usuario que aceptó, rejected\_reason como text nullable para motivo de rechazo, transferred\_at como timestamp nullable para fecha de transferencia completada, created\_at como timestamp null, y updated\_at como timestamp null. Los índices incluyen primary key en id, foreign key en student\_id, foreign key en source\_parish\_id, foreign key en target\_parish\_id, unique index en transfer\_code para validación, index en status para transferencias pendientes, e index en transferred\_at para reportes. Las restricciones incluyen foreign key constraints validando parroquias y usuarios, y unique constraint en transfer\_code previniendo duplicados.

### Tabla audit\_logs

La tabla audit\_logs registra todos los eventos de acceso y modificación de estudiantes con columnas id como bigint unsigned primary key auto\_increment, parish\_id como bigint unsigned nullable foreign key references parishes(id), user\_id como bigint unsigned nullable foreign key references users(id), action como varchar(100) not null con valores student\_created, student\_updated, student\_viewed, student\_deleted, student\_transferred, document\_uploaded, document\_verified, document\_deleted, contact\_added, contact\_updated, contact\_removed, table\_name como varchar(100) not null con valor students o relacionadas, record\_id como bigint unsigned nullable para ID del estudiante afectado, old\_values como json nullable para valores anteriores, new\_values como json nullable para valores nuevos, ip\_address como varchar(45) nullable, user\_agent como text nullable, y created\_at como timestamp default current\_timestamp. Los índices incluyen primary key en id, foreign key en parish\_id y user\_id, index en action, index en table\_name, index en record\_id para búsqueda por estudiante, index en created\_at, y composite index en (record\_id, created\_at) para historial de estudiante.

## CONTROLADORES

### StudentController

El controlador StudentController gestiona la administración de estudiantes extendiendo App/Http/Controllers/Controller con middleware auth y verified. El método index lista estudiantes con paginación filtrando por parish\_id del usuario autenticado mediante scope global, search por nombre o QR, level, status, y birth\_date range, retornando vista students/index con colección de estudiantes incluyendo contactos principales y nivel actual. El método show muestra detalles completos de estudiante específico incluyendo todos los datos personales, contactos familiares, documentos subidos, historial de inscripciones, asistencias, evaluaciones, y sacramentos, verificando permisos mediante StudentPolicy antes de retornar vista students/show, y registrando evento student\_viewed en audit\_logs. El método create muestra formulario de creación verificando permiso create mediante StudentPolicy. El método store valida datos con StoreStudentRequest, crea estudiante con Student::create, genera qr\_code único automáticamente, registra evento student\_created en audit\_logs, y retorna redirect a students.show con mensaje de éxito. El método edit muestra formulario de edición verificando permiso update mediante StudentPolicy. El método update valida datos con UpdateStudentRequest, actualiza estudiante con student-\>update excepto birth\_date que requiere aprobación especial, registra cambios en audit\_logs con old\_values y new\_values, limpia caché relacionada, y retorna redirect a students.show con mensaje de éxito. El método delete desactiva estudiante con student-\>update(\['status' \=\> 'inactive'\]) en lugar de eliminar para preservar historial, verifica que no tenga sacramentos registrados, registra evento student\_deactivated en audit\_logs, y retorna redirect a students.index con mensaje de éxito. El método search busca estudiantes por nombre, QR, o fecha de nacimiento retornando JSON para autocomplete. El método export exporta lista de estudiantes a Excel o PDF según filtros aplicados, registrando evento student\_exported en audit\_logs.

### DocumentController

El controlador DocumentController gestiona la subida y gestión de documentos de estudiantes extendiendo App/Http/Controllers/Controller con middleware auth. El método store sube documento validando archivo con UploadDocumentRequest, verificando tamaño máximo 5MB, verificando tipo MIME permitido, almacenando archivo en storage/app/students/{student\_id}/documents, creando registro en documents table, registrando evento document\_uploaded en audit\_logs, y retornando redirect con mensaje de éxito. El método show muestra o descarga documento verificando permisos mediante DocumentPolicy. El método verify marca documento como verificado con verified\_by y verified\_at, registrando evento document\_verified en audit\_logs. El método delete elimina documento verificando permisos, eliminando archivo físico de storage, eliminando registro de documents table, y registrando evento document\_deleted en audit\_logs.

### ContactController

El controlador ContactController gestiona contactos familiares de estudiantes extendiendo App/Http/Controllers/Controller con middleware auth. El método store crea nuevo contacto validando con StoreContactRequest, verificando que hay máximo un contacto primary por estudiante, creando registro con FamilyContact::create, registrando evento contact\_added en audit\_logs, y retornando redirect con mensaje de éxito. El método update actualiza contacto existente validando con UpdateContactRequest, registrando cambios en audit\_logs, y retornando redirect con mensaje de éxito. El método delete elimina contacto verificando que no es el único contacto del estudiante, ejecutando contact-\>delete(), registrando evento contact\_removed en audit\_logs, y retornando redirect con mensaje de éxito.

### TransferController

El controlador TransferController gestiona transferencias de estudiantes entre parroquias extendiendo App/Http/Controllers/Controller con middleware auth y role parish\_admin. El método initiate inicia transferencia validando que estudiante no tiene sacramentos pendientes, generando transfer\_code único, creando registro en student\_transfers table con status pending, actualizando student status a transferred, registrando evento student\_transfer\_initiated en audit\_logs, notificando a parroquia destino, y retornando redirect con código de transferencia. El método accept acepta transferencia verificando transfer\_code válido, actualizando student parish\_id a target\_parish\_id, actualizando transfer status a accepted, registrando evento student\_transfer\_accepted en audit\_logs, notificando a padres, y retornando redirect con mensaje de éxito. El método reject rechaza transferencia con motivo, actualizando transfer status a rejected, registrando evento student\_transfer\_rejected en audit\_logs, y retornando redirect con mensaje. El método history muestra historial de transferencias de estudiante con todas las parroquias donde ha estado.

## VISTAS

### students/index.blade.php

La vista students/index.blade.php extiende layouts.app con tabla de estudiantes listados. Incluye filtros por level (dropdown 0-9), status (active, graduated, transferred, inactive), search por nombre o QR, y birth\_date range. Incluye tabla con columnas QR code con imagen pequeña, nombre completo, fecha de nacimiento, edad calculada, nivel actual, status con badge de color, contacto principal con teléfono, y acciones. Incluye badges de estado (Activo en verde, Graduado en azul, Transferido en naranja, Inactivo en gris). Incluye acciones por fila (ver, editar, transferir, desactivar) visibles solo para usuarios con permisos. Incluye botón de crear estudiante nuevo visible solo para usuarios con permiso create. Incluye botón de exportar a Excel/PDF. Incluye paginación en parte inferior. La tabla es ordenable por columnas y tiene búsqueda en tiempo real con DataTables.

### students/show.blade.php

La vista students/show.blade.php extiende layouts.app con detalles completos de estudiante. Incluye sección de información personal con foto, QR code grande para imprimir, nombre completo, fecha de nacimiento, edad calculada, género, tipo de sangre, dirección, alergias, y condiciones médicas. Incluye sección de contactos familiares listando todos los contactos con relación, nombre, teléfono, WhatsApp enabled badge, email, y acciones (editar, eliminar). Incluye sección de documentos con lista de documentos subidos por tipo, fecha de subida, verificado por, fecha de verificación, y acciones (verificar, descargar, eliminar). Incluye sección de historial académico con niveles cursados, años, estado de inscripción, y calificaciones. Incluye sección de asistencias con porcentaje por categoría y eventos faltantes. Incluye sección de sacramentos recibidos con fechas y lugares. Incluye botones de acción (editar, transferir, desactivar, imprimir credencial) visibles según permisos. Incluye QR de verificación para documentos.

### students/create.blade.php

La vista students/create.blade.php extiende layouts.app con formulario de registro de estudiante. Incluye sección de datos personales con first\_name requerido, last\_name requerido, birth\_date requerido con validación de edad mínima 4 años, gender dropdown, blood\_type dropdown, address textarea, allergies textarea, medical\_conditions textarea, y photo upload con preview. Incluye sección de contactos familiares con formulario dinámico para agregar múltiples contactos con relationship dropdown, full\_name, phone, whatsapp\_enabled checkbox, email, address, ine upload, e is\_primary radio. Incluye sección de documentos con upload múltiple por tipo de documento. Incluye botón submit con texto Registrar Estudiante y botón cancel. La vista incluye validación en tiempo real con JavaScript y mensajes de error claros.

### students/edit.blade.php

La vista students/edit.blade.php extiende layouts.app con formulario de edición de estudiante. Precarga todos los campos con datos existentes del estudiante. Campos editables incluyen first\_name, last\_name, address, blood\_type, allergies, medical\_conditions, photo, current\_level, status. Campo birth\_date no editable (solo lectura) requiriendo aprobación especial para modificación. Incluye sección de contactos familiares editable con agregar, editar, eliminar contactos. Incluye sección de documentos con subir nuevos documentos. Incluye botón submit con texto Guardar Cambios y botón cancel. Incluye confirmación modal para cambios críticos como cambio de nivel o status. La vista incluye validación en tiempo real y mensajes de éxito después de guardar.

### students/transfer.blade.php

La vista students/transfer.blade.php extiende layouts.app con formulario de transferencia de estudiante. Incluye información del estudiante en lectura (nombre, nivel actual, parroquia actual). Incluye selección de parroquia destino con dropdown cargado desde base de datos. Incluye campo de motivo de transferencia opcional. Incluye advertencia de que sacramentos pendientes deben completarse antes de transferir. Incluye campo de código de transferencia para recibir transferencia (vista de parroquia destino). Incluye botón submit con texto Iniciar Transferencia y botón cancel. Incluye instrucciones paso a paso del proceso de transferencia. La vista incluye validación y mensajes de confirmación.

### students/credential.blade.php

La vista students/credential.blade.php extiende layouts.print con diseño de credencial imprimible. Incluye logo de parroquia en encabezado. Incluye foto del estudiante en tamaño credencial. Incluye QR code grande para escaneo. Incluye nombre completo del estudiante. Incluye nivel actual y año catequístico. Incluye parroquia y código de estudiante. Incluye fecha de vigencia. Incluye instrucciones de uso en reverso. La vista está optimizada para impresión en tamaño tarjeta de crédito con márgenes adecuados.

## REGLAS DE NEGOCIO

### RB-001 Registro de Estudiante

El registro de estudiante requiere datos personales completos incluyendo nombre, fecha de nacimiento, y al menos un contacto familiar. La fecha de nacimiento valida edad mínima de 4 años para nivel Kinder. El sistema genera qr\_code único automáticamente usando función fn\_generate\_qr\_code con formato QR-{parish\_id}-{student\_id}-{timestamp}-{random}. El estudiante se crea con status active por defecto. El current\_level se sugiere automáticamente basado en edad pero es editable por administrador. El registro requiere al menos un contacto familiar marcado como primary. El registro se registra en audit\_logs con action student\_created.

### RB-002 Gestión de Documentos

Los documentos se clasifican en tipos específicos (bautismo, nacimiento, INE, domicilio, cartas de padrinos, foto, médico). Cada tipo tiene requisitos de formato específicos (PDF para actas, JPG/PNG para fotos). El tamaño máximo por archivo es 5MB validado en frontend y backend. Los documentos se almacenan en storage/app/students/{student\_id}/documents con nombres encriptados. Los documentos sensibles (actas, INE) requieren verificación por parish\_admin antes de usarse. Los documentos verificados no pueden eliminarse sin registro de auditoría. Los documentos se pueden descargar solo por usuarios con permiso view del estudiante.

### RB-003 Contactos Familiares

Cada estudiante debe tener al menos un contacto familiar registrado. Máximo un contacto puede ser marcado como primary por estudiante. Los contactos incluyen teléfono obligatorio para notificaciones WhatsApp. El campo whatsapp\_enabled indica si el contacto recibe notificaciones por WhatsApp. Los contactos de padrinos requieren validación de sacramentos previos (bautismo, confirmación, comunión). Los cambios de contactos se registran en audit\_logs. Los contactos no se eliminan si son referenciados en sacramentos como padrinos.

### RB-004 Transferencia entre Parroquias

La transferencia requiere que el estudiante no tenga sacramentos pendientes de completar. La transferencia genera transfer\_code único válido por 30 días. La parroquia destino debe aceptar la transferencia explícitamente. El historial académico y sacramental se mantiene completo durante transferencia. El parish\_id del estudiante se actualiza solo después de aceptación. Los padres reciben notificación de transferencia completada. La transferencia se registra en audit\_logs en ambas parroquias (origen y destino).

### RB-005 Protección de Datos de Menores

Todos los accesos a expedientes de estudiantes se registran en audit\_logs obligatoriamente. Los datos sensibles (dirección, teléfono, documentos) se muestran solo a usuarios con permiso explícito. Los exports de datos de estudiantes requieren aprobación de parish\_admin. Los datos de estudiantes se retienen por 5 años después de graduación o último contacto. Los padres pueden solicitar acceso, rectificación, o eliminación de datos (derechos ARCO) mediante formulario. La eliminación de datos de menores requiere aprobación de parish\_admin y se registra en audit\_logs.

### RB-006 Estados de Estudiante

El status active indica estudiante cursando actualmente en la parroquia. El status graduated indica estudiante que completó todos los niveles hasta Confirmación. El status transferred indica estudiante en proceso de transferencia o transferido a otra parroquia. El status inactive indica estudiante que se retiró o no continúa sin completar. El cambio de status se registra en audit\_logs con motivo. El status graduated es irreversible sin aprobación de super\_admin. El status inactive no permite registro de asistencias o evaluaciones nuevas.

## FLUJOS DE TRABAJO

### Flujo de Registro de Estudiante

El usuario navega a /students desde menú principal. El usuario hace click en crear estudiante nuevo. El sistema muestra formulario de registro con secciones de datos personales, contactos, y documentos. El usuario completa datos personales requeridos. El sistema valida edad mínima de 4 años. El usuario agrega al menos un contacto familiar marcando uno como primary. El usuario sube documentos requeridos (bautismo, identificación). El sistema valida tamaño y tipo de archivos. El usuario envía formulario. El sistema valida datos con StoreStudentRequest. El sistema genera qr\_code único automáticamente. El sistema crea estudiante con Student::create. El sistema crea contactos familiares con FamilyContact::create. El sistema registra documentos con Document::create. El sistema registra student\_created en audit\_logs. El sistema envía email de confirmación a contactos con WhatsApp enabled. El sistema redirige a detalles de estudiante con mensaje de éxito.

### Flujo de Subida de Documentos

El usuario navega a /students/{id} desde lista de estudiantes. El usuario hace click en sección de documentos. El usuario hace click en subir nuevo documento. El sistema muestra modal con selección de tipo de documento y upload de archivo. El usuario selecciona tipo (ej. baptism\_certificate). El usuario selecciona archivo de su computadora. El sistema valida tamaño máximo 5MB. El sistema valida tipo MIME permitido. El usuario envía formulario. El sistema valida datos con UploadDocumentRequest. El sistema almacena archivo en storage/app/students/{id}/documents. El sistema crea registro en documents table. El sistema registra document\_uploaded en audit\_logs. El sistema notifica a parish\_admin si documento requiere verificación. El sistema actualiza UI mostrando documento en lista. El sistema muestra mensaje de éxito.

### Flujo de Transferencia de Estudiante

El parish\_admin navega a /students/{id} del estudiante a transferir. El parish\_admin verifica que no hay sacramentos pendientes. El parish\_admin hace click en transferir estudiante. El sistema muestra formulario de transferencia con selección de parroquia destino. El parish\_admin selecciona parroquia destino del dropdown. El parish\_admin ingresa motivo de transferencia opcional. El parish\_admin confirma transferencia. El sistema valida prerequisitos de transferencia. El sistema genera transfer\_code único. El sistema crea registro en student\_transfers con status pending. El sistema actualiza student status a transferred. El sistema registra student\_transfer\_initiated en audit\_logs. El sistema envía notificación a parroquia destino. El sistema muestra código de transferencia al parish\_admin. El parish\_admin comparte código con parroquia destino. La parroquia destino acepta transferencia con el código. El sistema actualiza student parish\_id a target\_parish\_id. El sistema actualiza transfer status a accepted. El sistema registra student\_transfer\_accepted en audit\_logs en ambas parroquias. El sistema envía notificación a padres de familia. El sistema redirige a detalles de estudiante con mensaje de éxito.

### Flujo de Búsqueda de Estudiante

El usuario navega a /students desde menú principal. El usuario usa barra de búsqueda en tiempo real. El usuario ingresa nombre parcial, QR code, o fecha de nacimiento. El sistema busca en tiempo real con debounce de 300ms. El sistema muestra resultados coincidentes con nombre, nivel, y parroquia. El usuario selecciona estudiante de resultados. El sistema redirige a /students/{id} con detalles completos. El sistema registra student\_viewed en audit\_logs. Si no hay resultados el sistema muestra mensaje sin resultados con opción de búsqueda avanzada.

## PERMISOS Y POLICIES

### StudentPolicy

La clase StudentPolicy define permisos para operaciones con estudiantes extendiendo Illuminate/Auth/Access/Authorizable. El método viewAny verifica que usuario tiene rol parish\_admin, catechist, o treasurer para listar estudiantes de su parroquia, o parent para ver solo sus hijos. El método view verifica que usuario puede ver estudiante específico verificando mismo parish\_id o que es padre del estudiante. El método create verifica que usuario tiene rol parish\_admin o catechist para crear nuevos estudiantes. El método update verifica que usuario puede editar estudiante verificando mismo parish\_id y rol parish\_admin o catechist asignado. El método delete verifica que usuario tiene rol parish\_admin y estudiante no tiene sacramentos registrados. El método transfer verifica que usuario tiene rol parish\_admin para iniciar transferencia. El método viewDocuments verifica que usuario tiene permiso para ver documentos del estudiante. El método uploadDocuments verifica que usuario tiene rol parish\_admin o catechist para subir documentos.

### RolePermissions

Los permisos por rol para módulo de estudiantes se definen en config/permissions.php. super\_admin tiene permissions array con students:\* para acceso total a todos los estudiantes. diocesan\_admin tiene permissions array con students:read para lectura de todos los estudiantes para reportes. parish\_admin tiene permissions array con students:read, students:create, students:update, students:transfer, students:delete para su parish\_id. catechist tiene permissions array con students:read, students:update solo para sus grupos asignados. treasurer tiene permissions array con students:read solo para ver datos de contactos para cobros. parent tiene permissions array con students:read solo para sus hijos mediante relación en family\_contacts. Los permisos se verifican mediante middleware EnsureUserHasPermission en rutas protegidas.

## SEGURIDAD

### Protección de Datos de Menores

Todos los datos de estudiantes menores de 18 años se clasifican como datos sensibles requiriendo protección reforzada. Los accesos a expedientes completos se registran obligatoriamente en audit\_logs. La visualización masiva de listados muestra solo información mínima (nombre y nivel) ocultando datos de contacto por defecto. Los exports de datos a Excel o PDF requieren aprobación de parish\_admin con justificación registrada. Los documentos sensibles (actas, INE) se almacenan encriptados en storage. Las APIs de estudiantes incluyen rate limiting estricto para prevenir scraping. Los intentos de acceso no autorizado se registran y alertan.

### Aislamiento Multi-Tenant

Todos los modelos de estudiantes incluyen Global Scope filtrando por parish\_id. El scope se aplica automáticamente en todas las consultas Eloquent previniendo acceso cruzado. Los super\_admin pueden omitir el scope mediante withoutGlobalScope() para funciones administrativas. Los intentos de acceso sin parish\_id válido retornan 403 Forbidden. Las transferencias entre parroquias usan código único verificado explícitamente. Los logs de auditoría registran parish\_id en todos los eventos de estudiantes.

### Validación de Documentos

Los documentos subidos se validan por tipo MIME real no solo extensión. Los archivos se escanean por malware antes de almacenar (integración con ClamAV opcional). Los documentos sensibles requieren verificación por parish\_admin antes de usarse para sacramentos. Los documentos verificados no pueden modificarse sin crear nueva versión con auditoría. Los documentos se almacenan con nombres encriptados no predecibles. Los links de descarga usan URLs firmadas temporales expirando en 1 hora.

## PRUEBAS

### Unit Tests

El test StudentCreationTest verifica creación exitosa de estudiante con qr\_code único generado. El test StudentCreationTest verifica fallo de creación con datos inválidos retornando error 422\. El test StudentAgeValidationTest verifica validación de edad mínima 4 años. El test DocumentUploadTest verifica subida exitosa de documento con validación de tipo y tamaño. El test DocumentUploadTest verifica fallo de subida con archivo mayor a 5MB. El test ContactCreationTest verifica creación de contacto familiar con validación de primary único. El test TransferInitiationTest verifica inicio de transferencia generando transfer\_code único. El test TransferAcceptanceTest verifica aceptación de transferencia actualizando parish\_id. El test StudentPolicyTest verifica que StudentPolicy retorna correcto para cada combinación de usuario y estudiante.

### Integration Tests

El test StudentFlowTest verifica flujo completo de registro, edición, y desactivación de estudiante. El test DocumentFlowTest verifica flujo completo de subida, verificación, y descarga de documentos. El test TransferFlowTest verifica flujo completo de transferencia entre parroquias con notificaciones. El test MultiTenantIsolationTest verifica que estudiantes de parroquia A no son accesibles desde usuarios de parroquia B. El test AuditLogTest verifica que todos los eventos de estudiantes se registran en audit\_logs correctamente. El test ParentAccessTest verifica que padres solo pueden ver datos de sus hijos mediante relación en family\_contacts.

### Security Tests

El test DataProtectionTest verifica que datos sensibles no se exponen en APIs públicas. El test AccessLoggingTest verifica que todos los accesos a expedientes se registran en audit\_logs. El test SQLInjectionTest verifica que inputs de estudiantes son sanitizados previniendo inyección SQL. El test XSSProtectionTest verifica que outputs de estudiantes son escapados previniendo XSS. El test CSRFProtectionTest verifica que formularios POST de estudiantes requieren token CSRF válido. El test RateLimitTest verifica que endpoints de estudiantes tienen rate limiting configurado correctamente. El test FileUploadTest verifica que archivos maliciosos son rechazados en subida de documentos.

## CONFIGURACIÓN

### Config Students

El archivo config/students.php configura opciones globales de estudiantes incluyendo min\_age con valor 4 para edad mínima de registro, max\_documents\_size con valor 5242880 (5MB) para tamaño máximo de documentos, allowed\_document\_types array con MIME types permitidos, qr\_code\_prefix con valor QR para generación de códigos, retention\_years con valor 5 para años de retención de datos después de graduación, y require\_parent\_consent con valor true para consentimiento parental obligatorio.

### Config Documents

El archivo config/documents.php configura opciones de documentos incluyendo storage\_path con valor students/documents, encryption\_enabled con valor true para encriptación de documentos sensibles, antivirus\_scan con valor false (habilitar si ClamAV instalado), verification\_required\_types array con tipos que requieren verificación (baptism\_certificate, birth\_certificate, ine), y download\_expiry\_minutes con valor 60 para expiración de URLs firmadas.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de documentación del módulo de estudiantes para proyecto SIGC describiendo modelos, controladores, vistas, reglas de negocio, flujos de trabajo, permisos, policies, seguridad y pruebas para Laravel 11 con MySQL 8.0 incluyendo protección de datos de menores conforme a ley mexicana.  

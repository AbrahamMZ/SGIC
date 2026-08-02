## TROUBLESHOOTING.md \- SOLUCIÓN DE PROBLEMAS \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe los problemas comunes que pueden surgir durante la instalación, configuración, desarrollo y operación del Sistema Integral de Gestión Catequística SIGC. Para cada problema incluye síntomas, causas probables, pasos de diagnóstico, solución detallada, y prevención futura. Sirve como referencia para desarrolladores, administradores de sistema, y equipos de soporte técnico que necesitan resolver incidentes de manera eficiente.

## PROBLEMAS DE INSTALACIÓN

### Error de Composer Memory Limit Exceeded

Síntomas: Durante composer install aparece error Fatal error: Allowed memory size of X bytes exhausted. Causas probables: Composer requiere más memoria de la configurada por defecto en PHP para resolver dependencias. Pasos de diagnóstico: Ejecutar php \-i | grep memory\_limit para verificar límite actual. Solución: Ejecutar COMPOSER\_MEMORY\_LIMIT=-1 composer install para permitir memoria ilimitada durante instalación. Alternativamente editar php.ini aumentando memory\_limit \= 2G. Prevención: Configurar memory\_limit adecuado en php.ini de desarrollo desde inicio.

### Error de Extensiones PHP Faltantes

Síntomas: Error al iniciar Laravel indicando extensiones requeridas no están habilitadas. Causas probables: Extensiones como mbstring, xml, curl, bcmath no están instaladas o habilitadas en php.ini. Pasos de diagnóstico: Ejecutar php \-m para listar extensiones cargadas. Buscar extensiones faltantes en lista. Solución: Instalar extensiones con sudo apt install php8.2-mbstring php8.2-xml php8.2-curl php8.2-bcmath \-y en Ubuntu. Habilitar en php.ini quitando punto y coma de líneas extension=mbstring, extension=xml, etc. Reiniciar servidor web o PHP-FPM. Prevención: Seguir guía de instalación verificando todas las extensiones antes de comenzar.

### Error de Permisos de Carpetas

Síntomas: Error Permission denied al acceder a storage o bootstrap/cache. Causas probables: Usuario de web server (www-data) no tiene permisos de escritura en carpetas requeridas. Pasos de diagnóstico: Ejecutar ls \-la storage para ver propietario y permisos actuales. Solución: Ejecutar sudo chown \-R www-data:www-data storage bootstrap/cache seguido de sudo chmod \-R 775 storage bootstrap/cache. En macOS usar sudo chown \-R $USER:staff storage bootstrap/cache. Prevención: Incluir configuración de permisos en script de instalación automatizado.

### Error de Key Generation

Síntomas: Error No application encryption key has been specified al acceder a la aplicación. Causas probables: APP\_KEY no está configurada en archivo .env o está vacía. Pasos de diagnóstico: Ejecutar grep APP\_KEY .env para verificar si existe y tiene valor. Solución: Ejecutar php artisan key:generate para generar nueva clave. Verificar que .env tiene permisos de escritura. Si el error persiste ejecutar php artisan config:clear para limpiar caché de configuración. Prevención: Incluir php artisan key:generate en script de instalación inicial.

## PROBLEMAS DE BASE DE DATOS

### Error de Conexión a MySQL

Síntomas: Error SQLSTATE\[HY000\] \[2002\] Connection refused o Access denied for user. Causas probables: MySQL no está corriendo, credenciales en .env son incorrectas, o usuario no tiene permisos. Pasos de diagnóstico: Ejecutar sudo systemctl status mysql para verificar estado del servicio. Intentar conexión manual con mysql \-u usuario \-p. Solución: Si MySQL no corre ejecutar sudo systemctl start mysql. Si credenciales incorrectas editar .env con DB\_USERNAME y DB\_PASSWORD correctos. Si usuario no existe crear con CREATE USER usuario IDENTIFIED BY password y GRANT ALL PRIVILEGES ON database.\* TO usuario. Prevención: Verificar conexión a base de datos inmediatamente después de configurar .env.

### Error de Migración Failed

Síntomas: Error durante php artisan migrate indicando migration failed o foreign key constraint failed. Causas probables: Migraciones en orden incorrecto, foreign keys referencian tablas que no existen, o datos inválidos. Pasos de diagnóstico: Ejecutar php artisan migrate:status para ver qué migraciones fallaron. Revisar logs en storage/logs/laravel.log para detalle del error. Solución: Si es orden incorrecto verificar timestamps de archivos de migración. Si es foreign key ejecutar migraciones de tablas padre primero. Si hay datos inválidos corregir migration y ejecutar php artisan migrate:rollback seguido de php artisan migrate. Prevención: Probar migraciones en ambiente de staging antes de producción. Usar nombres de tablas consistentes en todas las migraciones.

### Error de Duplicate Entry

Síntomas: Error Duplicate entry para clave única durante migración o seeder. Causas probables: Migración o seeder ya se ejecutó previamente, o hay datos existentes que conflictúan. Pasos de diagnóstico: Ejecutar php artisan migrate:status para ver migraciones ejecutadas. Consultar tabla para ver datos existentes. Solución: Si migración ya corrió ejecutar php artisan migrate:status y saltar esa migración. Si es seeder usar firstOrCreate en lugar de create para prevenir duplicados. Si hay datos corruptos limpiar tabla y reiniciar con php artisan migrate:fresh \--seed. Prevención: Usar métodos idempotentes en seeders que no fallen si se ejecutan múltiples veces.

### Error de Query Slow

Síntomas: Consultas toman más de 2 segundos, timeout en operaciones, o logs de slow query. Causas probables: Falta de índices en columnas usadas en WHERE, JOIN, o ORDER BY, queries N+1, o datos sin optimizar. Pasos de diagnóstico: Habilitar slow query log en MySQL con long\_query\_time \= 1\. Usar EXPLAIN en queries lentas para ver plan de ejecución. Usar Laravel Telescope o Debugbar para identificar queries N+1. Solución: Agregar índices en columnas frecuentes con ALTER TABLE tabla ADD INDEX idx\_columna (columna). Usar eager loading con with() en Eloquent para prevenir N+1. Optimizar queries complejas con joins apropiados. Prevención: Revisar queries con EXPLAIN antes de deploy a producción. Usar herramientas de profiling regularmente.

## PROBLEMAS DE AUTENTICACIÓN

### Error de Token Inválido

Síntomas: Error 401 Unauthorized con message Token inválido o expirado al consumir API. Causas probables: Token expiró (24 horas), token fue revocado, o formato de header Authorization es incorrecto. Pasos de diagnóstico: Verificar que header Authorization incluye Bearer seguido de espacio y token. Verificar timestamp de creación del token. Solución: Si token expiró ejecutar POST /api/v1/auth/refresh con refresh\_token o hacer login nuevamente. Si formato incorrecto asegurar que header es Authorization: Bearer {token} exactamente. Si token revocado hacer login nuevo para obtener token fresco. Prevención: Implementar refresh automático de tokens en cliente antes de expiración. Almacenar tokens en lugar seguro que persista entre sesiones.

### Error de Credenciales Inválidas

Síntomas: Error 401 Unauthorized con message Credenciales inválidas al hacer login. Causas probables: Email o password incorrectos, usuario está inactivo, o cuenta bloqueada por múltiples intentos. Pasos de diagnóstico: Verificar que email está escrito correctamente sin espacios. Verificar estado del usuario en tabla users con is\_active \= 1\. Revisar logs de intentos fallidos en audit\_logs. Solución: Si email incorrecto corregir y reintentar. Si password olvidado usar POST /api/v1/auth/forgot-password para recuperación. Si cuenta bloqueada esperar 30 minutos para desbloqueo automático o contactar administrador. Prevención: Implementar indicador de fortaleza de password en registro. Mostrar mensajes de error genéricos que no revelen si email existe.

### Error de Sesión Expirada

Síntomas: Usuario es logout automático durante uso, o error de sesión inválida. Causas probables: SESSION\_LIFETIME configurado muy corto, sesión fue eliminada del storage, o cookie de sesión expiró. Pasos de diagnóstico: Verificar SESSION\_LIFETIME en .env (debe ser 1440 mínimo para 24 horas). Revisar carpeta storage/framework/sessions para archivos de sesión. Verificar que cookies no están bloqueadas en navegador. Solución: Aumentar SESSION\_LIFETIME a 1440 o más en .env. Limpiar caché de sesiones con php artisan session:flush. Verificar que SESSION\_SECURE\_COOKIE es false en desarrollo HTTP. Prevención: Configurar SESSION\_LIFETIME apropiado desde instalación. Usar remember me para sesiones de larga duración cuando sea seguro.

## PROBLEMAS DE FRONTEND

### Error de Assets No Cargan

Síntomas: Página carga pero CSS y JavaScript no se aplican, errores 404 en consola para archivos en /build. Causas probables: Assets no fueron compilados, Vite no está corriendo, o ruta de assets es incorrecta. Pasos de diagnóstico: Abrir consola de navegador (F12) y ver errores de recursos faltantes. Verificar que directorio public/build existe con archivos. Solución: Ejecutar npm run build para compilar assets para producción. Para desarrollo ejecutar npm run dev para iniciar Vite con hot reload. Verificar que VITE\_APP\_URL en .env apunta a URL correcta. Ejecutar php artisan view:clear para limpiar caché de vistas. Prevención: Incluir npm run build en pipeline de deploy automático. Verificar assets después de cada deploy.

### Error de QR No Funciona

Síntomas: Lector de QR no inicia cámara, o no detecta códigos QR válidos. Causas probables: Permiso de cámara no concedido en navegador, HTTPS requerido pero no configurado, o librería de QR no cargada correctamente. Pasos de diagnóstico: Abrir consola de navegador y ver errores de permisos o scripts. Verificar que URL es HTTPS (requerido para cámara en mayoría de navegadores). Solución: Conceder permiso de cámara cuando navegador solicita. Configurar SSL incluso en desarrollo con certificado autofirmado. Verificar que librería html5-qrcode está cargada correctamente. Probar en navegador compatible (Chrome, Firefox, Safari actualizados). Prevención: Implementar fallback manual de entrada de código si cámara falla. Mostrar mensaje claro de requerimiento de HTTPS y cámara.

### Error de Offline No Sincroniza

Síntomas: Datos registrados offline no aparecen en servidor después de recuperar conexión. Causas probables: Service Worker no registrado, IndexedDB lleno, o lógica de sync tiene errores. Pasos de diagnóstico: Abrir DevTools de navegador, ir a Application tab, verificar Service Worker está activo. Verificar IndexedDB tiene datos pendientes. Revisar consola para errores de sync. Solución: Recargar página para registrar Service Worker correctamente. Limpiar IndexedDB si está corrupto con indexedDB.deleteDatabase(). Verificar que endpoint de sync está accesible. Revisar logs de servidor para errores de procesamiento de cola. Prevención: Implementar indicador visual de estado de sincronización en UI. Notificar al usuario cuando hay datos pendientes de sync por más de 1 hora.

## PROBLEMAS DE DOCUMENTOS PDF

### Error de Generación de PDF

Síntomas: Error al generar credenciales, certificados o recibos PDF. Causas probables: Librería DomPDF no instalada, fonts faltantes, o memoria insuficiente para PDFs grandes. Pasos de diagnóstico: Verificar que paquete barryvdh/laravel-dompdf está en composer.json. Revisar logs de errores en storage/logs/laravel.log. Solución: Ejecutar composer require barryvdh/laravel-dompdf si no está instalado. Aumentar memory\_limit en php.ini a 512M mínimo para PDFs. Verificar que vistas de PDF existen en resources/views/pdf. Limpiar caché de vistas con php artisan view:clear. Prevención: Probar generación de PDFs en staging antes de producción. Implementar queue para generación de PDFs pesados en background.

### Error de QR en PDF No Escanea

Síntomas: QR impreso en documentos no es legible por escáneres. Causas probables: QR generado con tamaño muy pequeño, baja resolución, o colores con bajo contraste. Pasos de diagnóstico: Imprimir documento de prueba y escanear con múltiples dispositivos. Verificar configuración de generación de QR en código. Solución: Aumentar tamaño de QR en plantilla PDF a mínimo 2x2 cm. Usar colores de alto contraste (negro sobre blanco). Generar QR con corrección de errores alta (nivel H). Probar impresión en diferentes calidades de impresora. Prevención: Incluir prueba de escaneo de QR en proceso de QA antes de deploy. Usar librerías de QR con validación de legibilidad.

## PROBLEMAS DE NOTIFICACIONES

### Error de WhatsApp No Envía

Síntomas: Notificaciones WhatsApp no se envían, o llegan con error. Causas probables: Token de WhatsApp API expirado o inválido, número no registrado en Meta Business, o plantilla no aprobada. Pasos de diagnóstico: Verificar WHATSAPP\_API\_KEY en .env es válida y no expiró. Revisar logs de envíos en tabla notification\_queue. Probar conexión a API de WhatsApp manualmente. Solución: Renovar token de WhatsApp API desde Meta Business Dashboard. Verificar que número de teléfono está verificado en Meta Business. Asegurar que plantilla de mensaje está aprobada por Meta. Verificar que números de destino tienen formato internacional correcto. Prevención: Implementar monitoreo de tasa de entrega de WhatsApp. Configurar alertas cuando tasa de fallo excede 10%.

### Error de Email No Llega

Síntomas: Emails de recuperación de contraseña o notificaciones no llegan a destinatarios. Causas probables: Configuración SMTP incorrecta, emails caen en spam, o servidor de correo bloquea envíos. Pasos de diagnóstico: Revisar logs de emails en storage/logs/laravel.log. Verificar configuración MAIL\_\* en .env es correcta. Probar envío manual desde servidor con comando mail. Solución: Verificar MAIL\_HOST, MAIL\_PORT, MAIL\_USERNAME, MAIL\_PASSWORD son correctos. Usar puertos 587 para TLS o 465 para SSL según proveedor. Configurar registros SPF y DKIM en dominio para prevenir spam. Usar servicio de email transaccional como SendGrid o Mailgun para producción. Prevención: Implementar email de prueba semanal para verificar configuración. Monitorear tasa de entrega y rebotes de emails.

## PROBLEMAS DE RENDIMIENTO

### Error de Página Lenta

Síntomas: Páginas toman más de 3 segundos en cargar, timeout en operaciones. Causas probables: Queries de base de datos no optimizadas, caché no configurado, o assets no comprimidos. Pasos de diagnóstico: Usar Laravel Telescope o Debugbar para identificar queries lentas. Ejecutar php artisan optimize:clear y luego php artisan optimize. Usar Lighthouse en navegador para medir performance. Solución: Agregar índices en base de datos para queries frecuentes. Habilitar caché de configuración con php artisan config:cache. Habilitar caché de rutas con php artisan route:cache. Compilar assets con npm run build para producción. Usar eager loading para prevenir queries N+1. Prevención: Establecer presupuesto de performance (páginas \< 3 segundos). Monitorear performance continuamente con herramientas automatizadas.

### Error de Memoria Excedida

Síntomas: Error Allowed memory size exhausted en operaciones de reportes o exportaciones. Causas probables: Operaciones procesan muchos datos en memoria sin paginación, o memory\_limit de PHP es muy bajo. Pasos de diagnóstico: Revisar logs de errores para ver cuánta memoria se requería. Identificar qué operación causó el error. Solución: Aumentar memory\_limit en php.ini a 512M o 1G para operaciones pesadas. Implementar paginación o chunking para procesar datos en lotes. Usar queues para operaciones pesadas en background en lugar de request síncrono. Optimizar queries para traer solo datos necesarios. Prevención: Implementar límites de registros por exportación. Usar streaming para exportaciones grandes en lugar de cargar todo en memoria.

## PROBLEMAS DE SEGURIDAD

### Error de Acceso No Autorizado

Síntomas: Usuarios pueden acceder a datos de otras parroquias o roles. Causas probables: Row Level Security no configurado correctamente, policies de Laravel faltantes, o middleware de autorización no aplicado. Pasos de diagnóstico: Revisar logs de auditoría para accesos cruzados. Probar acceso con diferentes roles verificando aislamiento. Revisar código de controladores para verificación de permisos. Solución: Verificar que Global Scope de parish\_id está aplicado en todos los modelos. Revisar que Policies están registradas y métodos devuelven correcto. Verificar que middleware de autorización está en rutas protegidas. Agregar tests de autorización para prevenir regresiones. Prevención: Incluir tests de seguridad en suite de testing automatizado. Revisar código de autorización en cada code review.

### Error de Datos Expuestos

Síntomas: Información sensible visible en logs, errores, o respuestas de API. Causas probables: APP\_DEBUG true en producción, logs incluyen datos sensibles, o respuestas de error exponen detalles internos. Pasos de diagnóstico: Revisar logs en producción para datos sensibles expuestos. Verificar que APP\_DEBUG es false en producción. Revisar respuestas de error de API para información interna. Solución: Configurar APP\_DEBUG=false inmediatamente en producción. Configurar LOG\_LEVEL=error en producción para no loggear datos sensibles. Personalizar respuestas de error para no exponer stack traces o detalles de base de datos. Usar encriptación para datos sensibles en base de datos. Prevención: Incluir verificación de APP\_DEBUG en checklist de deploy. Usar herramientas de escaneo para detectar datos sensibles en logs.

## PROBLEMAS DE DEPLOY

### Error de Deploy Fallido

Síntomas: Deploy a producción falla, aplicación queda en estado inconsistente. Causas probables: Migraciones fallaron, permisos incorrectos después de deploy, o caché no se limpió correctamente. Pasos de diagnóstico: Revisar logs de CI/CD para ver en qué paso falló. Acceder a servidor y verificar estado de aplicación. Ejecutar php artisan migrate:status para ver migraciones. Solución: Si migraciones fallaron ejecutar php artisan migrate:rollback y corregir. Si permisos incorrectos ejecutar chown y chmod en storage y bootstrap/cache. Si caché corrupto ejecutar php artisan optimize:clear seguido de php artisan optimize. Tener script de rollback listo para restaurar versión anterior. Prevención: Implementar deploy en staging primero antes de producción. Tener plan de rollback probado antes de cada deploy.

### Error de Backup Fallido

Síntomas: Backups no se ejecutan, archivos de backup corruptos, o restauración falla. Causas probables: Script de backup tiene errores, espacio de disco insuficiente, o credenciales de storage externo inválidas. Pasos de diagnóstico: Revisar logs de cron para ver si script se ejecuta. Verificar espacio de disco con df \-h. Probar restauración en ambiente de testing. Solución: Corregir script de backup verificando comandos mysqldump son correctos. Liberar espacio de disco eliminando backups antiguos. Verificar credenciales de S3 o storage externo son válidas. Implementar notificación cuando backup falla. Prevención: Monitorear ejecución de backups diariamente. Probar restauración de backups trimestralmente.

## COMANDOS ÚTILES DE DIAGNÓSTICO

php artisan about muestra resumen de configuración de la aplicación incluyendo versión de Laravel, PHP, y configuración clave. php artisan migrate:status muestra estado de todas las migraciones indicando cuáles están ejecutadas. php artisan route:list lista todas las rutas registradas con sus middlewares y métodos. php artisan config:clear limpia caché de configuración para aplicar cambios de .env. php artisan cache:clear limpia caché de aplicación incluyendo datos cacheados. php artisan view:clear limpia caché de vistas compiladas. php artisan queue:failed muestra jobs que fallaron en cola para revisión. php artisan schedule:list muestra todas las tareas programadas y su frecuencia. php artisan test ejecuta suite de tests para verificar que funcionalidad no está rota. tail \-f storage/logs/laravel.log monitorea logs en tiempo real para debugging.

## CONTACTO DE SOPORTE

Para problemas no documentados aquí contactar al equipo de soporte técnico mediante email [soporte@sigc.mx](mailto:soporte@sigc.mx) o teléfono de soporte designado. Para bugs críticos crear issue en repositorio de GitHub con descripción detallada, pasos para reproducir, y logs relevantes. Para problemas de producción escalar inmediatamente al desarrollador principal con nivel de severidad indicado.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de guía de solución de problemas para proyecto SIGC describiendo problemas comunes de instalación, base de datos, autenticación, frontend, documentos PDF, notificaciones, rendimiento, seguridad y deploy con síntomas, causas, diagnóstico, solución y prevención para Laravel 11 con MySQL 8.0.  

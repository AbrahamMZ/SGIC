## PRODUCTION\_CHECKLIST.md \- LISTA DE VERIFICACIÓN DE PRODUCCIÓN \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona una lista completa de verificación para asegurar que el Sistema Integral de Gestión Catequística SIGC está listo para despliegue a producción. Cada ítem debe ser verificado y marcado como completado antes, durante y después del despliegue. Sirve como guía para equipos de DevOps, administradores de sistema, y desarrolladores responsables de llevar el sistema a producción de manera segura y confiable.

## CHECKLIST PRE-DESPLIEGUE

### Código y Versión

- [ ] Todos los tests unitarios pasan con cobertura mínima de 80%  
- [ ] Todos los tests de integración pasan sin errores  
- [ ] Todos los tests E2E pasan para flujos críticos  
- [ ] No hay errores críticos o altos en Sentry del ambiente de staging  
- [ ] Código revisado y aprobado en Pull Request por al menos 2 desarrolladores  
- [ ] CHANGELOG.md actualizado con todos los cambios de esta versión  
- [ ] Versión etiquetada en Git con tag semántico (ej. v1.0.0)  
- [ ] Rama main actualizada y estable sin conflictos  
- [ ] No hay credenciales hardcodeadas en el código (verificar con git scan)  
- [ ] Archivo .env.example actualizado con nuevas variables de entorno

### Base de Datos

- [ ] Migraciones probadas en ambiente de staging con datos reales  
- [ ] Todas las migraciones se ejecutan sin errores en staging  
- [ ] Rollback de migraciones probado y funcional  
- [ ] Backup de producción realizado y verificado como restaurable  
- [ ] Índices de base de datos analizados para queries críticos  
- [ ] No hay queries N+1 identificadas en profiling  
- [ ] Slow query log revisado sin queries mayores a 2 segundos  
- [ ] Conexiones de base de datos configuradas con pool apropiado  
- [ ] Usuario de base de datos tiene permisos mínimos necesarios (no root)  
- [ ] Contraseña de base de datos rotada si hubo acceso de múltiples personas

### Configuración

- [ ] APP\_ENV configurado como production en .env  
- [ ] APP\_DEBUG configurado como false en production  
- [ ] APP\_KEY generado y diferente a ejemplo  
- [ ] APP\_URL configurado con HTTPS y dominio correcto  
- [ ] DB\_PASSWORD no está vacía y es contraseña fuerte  
- [ ] CACHE\_DRIVER configurado como redis para producción  
- [ ] SESSION\_DRIVER configurado como redis para producción  
- [ ] QUEUE\_CONNECTION configurado como redis para producción  
- [ ] MAIL\_MAILER configurado con SMTP real (no log)  
- [ ] SENTRY\_LARAVEL\_DSN configurado para monitoreo de errores  
- [ ] WHATSAPP\_API\_KEY configurado y validado  
- [ ] Todas las variables requeridas en .env están presentes

### Seguridad

- [ ] Certificado SSL válido y no expira en próximos 90 días  
- [ ] HTTPS forzado en toda la aplicación  
- [ ] Headers de seguridad configurados (HSTS, CSP, X-Frame-Options)  
- [ ] Rate limiting configurado y probado  
- [ ] Firewall configurado permitiendo solo puertos 80, 443, 22  
- [ ] Acceso SSH restringido a IPs específicas del equipo  
- [ ] Credenciales de servicios externos almacenadas en secrets manager  
- [ ] Políticas de Row Level Security verificadas en todas las tablas  
- [ ] Logs de auditoría configurados y funcionando  
- [ ] Protección de datos de menores implementada según ley mexicana

### Infraestructura

- [ ] Servidor con mínimo 2 GB RAM y 2 vCPU para producción inicial  
- [ ] Espacio de disco suficiente (mínimo 10 GB libres)  
- [ ] PHP 8.2 instalado con todas las extensiones requeridas  
- [ ] MySQL 8.0 instalado y configurado con InnoDB  
- [ ] Redis instalado y accesible desde aplicación  
- [ ] Nginx configurado con configuración optimizada para Laravel  
- [ ] PHP-FPM configurado con pm.max\_children apropiado para carga esperada  
- [ ] Supervisor o systemd configurado para workers de cola  
- [ ] Cron configurado para tareas programadas (schedule:run)  
- [ ] Monitoreo de recursos configurado (CPU, memoria, disco)

### Backups

- [ ] Script de backup de base de datos configurado y probado  
- [ ] Script de backup de archivos configurado y probado  
- [ ] Backups se almacenan en ubicación externa al servidor  
- [ ] Backups se encriptan antes de transferir  
- [ ] Política de retención configurada (mínimo 30 días)  
- [ ] Restauración de backup probada en ambiente de staging  
- [ ] Notificación configurada para fallos de backup  
- [ ] Backup ejecutado inmediatamente antes de despliegue

### Comunicaciones

- [ ] Stakeholders notificados con 48 horas de anticipación  
- [ ] Ventana de mantenimiento anunciada a usuarios  
- [ ] Equipo de soporte disponible durante despliegue  
- [ ] Canal de comunicación de emergencia establecido (Slack/WhatsApp)  
- [ ] Contactos de escalamiento documentados y accesibles  
- [ ] Mensaje de mantenimiento configurado en aplicación

### Documentación

- [ ] README.md actualizado con instrucciones de instalación  
- [ ] API\_DOCUMENTATION.md actualizada si hubo cambios de endpoints  
- [ ] Manuales de usuario actualizados si hubo cambios de UI  
- [ ] Procedimiento de rollback documentado y probado  
- [ ] Contactos de soporte actualizados  
- [ ] Runbook de operaciones actualizado

## CHECKLIST DURANTE DESPLIEGUE

### Modo Mantenimiento

- [ ] Aplicación puesta en modo mantenimiento (php artisan down)  
- [ ] Página de mantenimiento personalizada configurada  
- [ ] Acceso de administradores permitido durante mantenimiento  
- [ ] Monitoreo verifica que sitio muestra página de mantenimiento

### Backup Pre-Deploy

- [ ] Backup de base de datos ejecutado exitosamente  
- [ ] Backup verificado con checksum  
- [ ] Backup transferido a storage externo  
- [ ] Backup de archivos de storage ejecutado  
- [ ] Timestamp de backup registrado en log de despliegue

### Actualización de Código

- [ ] git pull origin main ejecutado sin errores  
- [ ] Verificar que versión correcta está desplegada (git log \-1)  
- [ ] No hay archivos con conflictos de merge  
- [ ] Permisos de archivos verificados después de pull

### Dependencias

- [ ] composer install \--no-dev \--optimize-autoloader ejecutado  
- [ ] npm install ejecutado sin errores  
- [ ] npm run build ejecutado para producción  
- [ ] Verificar que public/build tiene archivos actualizados  
- [ ] vendor/ tiene tamaño esperado (sin archivos de desarrollo)

### Migraciones

- [ ] php artisan migrate \--force ejecutado sin errores  
- [ ] php artisan migrate:status verifica todas las migraciones aplicadas  
- [ ] No hay migraciones pendientes o fallidas  
- [ ] Seeders de configuración ejecutados si es necesario  
- [ ] Datos verificados en base de datos después de migraciones

### Cachés

- [ ] php artisan config:cache ejecutado  
- [ ] php artisan route:cache ejecutado  
- [ ] php artisan view:cache ejecutado  
- [ ] php artisan event:cache ejecutado si hay eventos  
- [ ] Redis cache cleared con php artisan cache:clear

### Permisos

- [ ] chown \-R www-data:www-data storage bootstrap/cache ejecutado  
- [ ] chmod \-R 775 storage bootstrap/cache ejecutado  
- [ ] Verificar que www-data puede escribir en storage/logs  
- [ ] Verificar que www-data puede escribir en storage/framework/sessions  
- [ ] Verificar que www-data puede escribir en storage/framework/cache

### Servicios

- [ ] Workers de cola reiniciados (systemctl restart sigc-queue)  
- [ ] PHP-FPM reiniciado (systemctl restart php8.2-fpm)  
- [ ] Nginx recargado (systemctl reload nginx)  
- [ ] Redis verificado como accesible  
- [ ] Verificar que workers están corriendo con ps aux | grep queue

### Verificación Inicial

- [ ] php artisan up ejecutado para quitar modo mantenimiento  
- [ ] curl [https://dominio.mx/health](https://dominio.mx/health) retorna 200 OK  
- [ ] Página de login carga sin errores  
- [ ] Login con cuenta de administrador funciona  
- [ ] No hay errores en storage/logs/laravel.log

## CHECKLIST POST-DESPLIEGUE

### Funcionalidad Crítica

- [ ] Login de usuarios funciona correctamente  
- [ ] Registro de nuevos estudiantes funciona  
- [ ] Escaneo de QR para asistencias funciona  
- [ ] Generación de credenciales PDF funciona  
- [ ] Generación de certificados sacramentales funciona  
- [ ] Registro de transacciones financieras funciona  
- [ ] Envío de emails funciona (probar con forgot password)  
- [ ] Envío de WhatsApp funciona (verificar en dashboard de Meta)  
- [ ] Subida de documentos funciona  
- [ ] Reportes se generan correctamente

### Base de Datos

- [ ] php artisan db:show muestra conexión exitosa  
- [ ] Queries críticas ejecutan en menos de 500ms  
- [ ] No hay locks o deadlocks en base de datos  
- [ ] Slow query log no muestra queries nuevas lentas  
- [ ] Conexiones activas dentro de límites configurados

### Colas y Jobs

- [ ] php artisan queue:monitor muestra colas procesando  
- [ ] No hay jobs fallidos en php artisan queue:failed  
- [ ] Jobs de emails se procesan correctamente  
- [ ] Jobs de generación de PDF se completan  
- [ ] Workers no están consumiendo memoria excesiva

### Caché

- [ ] Caché de configuración está funcionando  
- [ ] Caché de rutas está funcionando  
- [ ] Caché de vistas está funcionando  
- [ ] Redis memory usage dentro de límites normales  
- [ ] Cache hits/monitoreados en dashboard

### Archivos y Storage

- [ ] Archivos subidos son accesibles vía URL pública  
- [ ] Storage link configurado correctamente (php artisan storage:link)  
- [ ] Límite de 5MB para uploads está funcionando  
- [ ] Tipos de archivo permitidos se validan correctamente  
- [ ] S3 o storage externo accesible si se usa

### Seguridad

- [ ] HTTPS está forzado en todas las páginas  
- [ ] Headers de seguridad presentes en respuestas (verificar con securityheaders.com)  
- [ ] Rate limiting está funcionando (probar múltiples requests)  
- [ ] Intentos de login fallidos se registran en auditoría  
- [ ] No hay errores de autorización o acceso no autorizado

### Monitoreo

- [ ] Sentry está recibiendo errores (probar con error de prueba)  
- [ ] Uptime monitoring está activo y reportando  
- [ ] Alertas de recursos configuradas y funcionando  
- [ ] Logs se están escribiendo correctamente  
- [ ] Dashboard de métricas muestra datos en tiempo real

### Rendimiento

- [ ] Tiempo de carga de páginas menor a 3 segundos (verificar con Lighthouse)  
- [ ] Time to First Byte menor a 500ms  
- [ ] Assets CSS/JS están comprimidos y cacheados  
- [ ] Imágenes están optimizadas  
- [ ] No hay console errors en navegador

### Comunicación

- [ ] Stakeholders notificados de completación exitosa  
- [ ] Usuarios notificados de nueva versión disponible  
- [ ] Equipo de soporte informado de cambios relevantes  
- [ ] Documentación de cambios disponible para usuarios  
- [ ] Canal de reporte de issues abierto y comunicado

### Documentación Post-Deploy

- [ ] CHANGELOG.md actualizado con versión desplegada  
- [ ] VERSION\_HISTORY.md actualizado  
- [ ] Logs de despliegue archivados  
- [ ] Issues conocidos documentados  
- [ ] Lecciones aprendidas registradas para próximos despliegues

## CHECKLIST DE SEGURIDAD POST-DESPLIEGUE

- [ ] Escaneo de vulnerabilidades OWASP Top 10 ejecutado  
- [ ] No hay dependencias con vulnerabilidades conocidas (composer audit)  
- [ ] Credenciales de producción rotadas después de despliegue  
- [ ] Acceso de desarrolladores a producción revocado  
- [ ] Logs de acceso revisados para actividad sospechosa  
- [ ] Firewall rules verificadas después de cambios  
- [ ] Certificado SSL verificado con SSL Labs (mínimo A-)  
- [ ] Backup de configuración de seguridad realizado

## CHECKLIST DE ROLLBACK (Si es necesario)

- [ ] Decisión de rollback tomada por líder de equipo  
- [ ] Stakeholders notificados de decisión de rollback  
- [ ] Aplicación puesta en modo mantenimiento  
- [ ] Código restaurado a versión anterior (git checkout )  
- [ ] Base de datos restaurada desde backup pre-deploy  
- [ ] Archivos restaurados desde backup pre-deploy  
- [ ] Cachés limpiadas y regeneradas  
- [ ] Servicios reiniciados  
- [ ] Verificación de funcionalidad en versión anterior  
- [ ] Aplicación restaurada a modo normal  
- [ ] Incidente documentado con causa raíz  
- [ ] Plan de corrección creado para próximo deploy

## MÉTRICAS DE ÉXITO DE DESPLIEGUE

- [ ] 0 errores críticos en primeras 24 horas  
- [ ] 0 downtime no planificado  
- [ ] 100% de funcionalidades críticas verificadas  
- [ ] Tiempo de despliegue menor a 30 minutos  
- [ ] Tiempo de rollback menor a 15 minutos (si aplica)  
- [ ] 0 reportes de usuarios sobre funcionalidad rota  
- [ ] Rendimiento igual o mejor que versión anterior  
- [ ] 0 incidentes de seguridad post-despliegue

## CONTACTOS DE EMERGENCIA

| Rol | Nombre | Teléfono | Email |
| :---- | :---- | :---- | :---- |
| Líder de Despliegue | \[Nombre\] | \[Teléfono\] | \[Email\] |
| Desarrollador Principal | \[Nombre\] | \[Teléfono\] | \[Email\] |
| Administrador de Sistema | \[Nombre\] | \[Teléfono\] | \[Email\] |
| Soporte Técnico | \[Nombre\] | \[Teléfono\] | \[Email\] |
| Párroco Responsable | \[Nombre\] | \[Teléfono\] | \[Email\] |

## FIRMAS DE APROBACIÓN

- [ ] Líder de Despliegue: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ Fecha: \_\_\_\_\_\_\_\_\_\_\_  
- [ ] Desarrollador Principal: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ Fecha: \_\_\_\_\_\_\_\_\_\_\_  
- [ ] Administrador de Sistema: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ Fecha: \_\_\_\_\_\_\_\_\_\_\_  
- [ ] Párroco Responsable: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ Fecha: \_\_\_\_\_\_\_\_\_\_\_

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de lista de verificación de producción para proyecto SIGC incluyendo checklist pre-despliegue, durante despliegue, post-despliegue, seguridad, rollback, métricas de éxito y contactos de emergencia para Laravel 11 en Ubuntu 22.04 LTS.  

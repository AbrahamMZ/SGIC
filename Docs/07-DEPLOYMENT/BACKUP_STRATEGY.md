## BACKUP\_STRATEGY.md \- ESTRATEGIA DE BACKUPS \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe la estrategia completa de backups y recuperación ante desastres para el Sistema Integral de Gestión Catequística SIGC. Define los tipos de backups, frecuencias, retención, almacenamiento, procedimientos de restauración, y pruebas de recuperación. Sirve como referencia para administradores de sistema, equipos de DevOps, y equipos de soporte técnico responsables de garantizar la continuidad del negocio y protección de datos de la parroquia y Diócesis.

## POLÍTICA DE BACKUPS

El sistema implementa política de backups 3-2-1 para protección máxima de datos. Tres copias de todos los datos incluyendo original más dos backups. Dos medios de almacenamiento diferentes (servidor local y storage externo cloud). Una copia fuera del sitio principal (S3 o FTP remoto). Los backups se encriptan antes de transferir usando OpenSSL con AES-256. Los backups se verifican semanalmente con restauración de prueba en ambiente de staging. Los accesos a backups están restringidos a administradores autorizados con registro de auditoría. Los backups de datos de menores tienen protección adicional conforme a ley mexicana de protección de datos.

## TIPOS DE BACKUPS

### Backup Completo de Base de Datos

Incluye todas las tablas de la base de datos MySQL con estructura y datos. Se ejecuta diariamente a las 3 AM hora local mediante cron job. Usa mysqldump con opción single-transaction para consistencia sin bloquear tablas. El archivo se comprime con gzip reduciendo tamaño aproximadamente 70 por ciento. El archivo se encripta con OpenSSL antes de transferir a storage externo. El nombre del archivo incluye timestamp para identificación (sigc\_db\_YYYYMMDD\_HHMMSS.sql.gz.enc). Tamaño típico para 150 estudiantes es 50-100 MB. Tamaño típico para 8400 estudiantes es 2-5 GB.

### Backup de Archivos de Storage

Incluye todos los archivos subidos por usuarios incluyendo fotos de estudiantes, documentos escaneados, certificados PDF generados, y logos de parroquias. Se ejecuta semanalmente los Domingos a las 2 AM hora local. Usa tar para comprimir directorio storage/app completo. El archivo se comprime con gzip para reducir tamaño. El archivo se encripta con OpenSSL antes de transferir. El nombre del archivo incluye timestamp (sigc\_files\_YYYYMMDD\_HHMMSS.tar.gz.enc). Tamaño típico para 150 estudiantes es 500 MB-1 GB. Tamaño típico para 8400 estudiantes es 20-50 GB.

### Backup de Configuración

Incluye archivos de configuración sensibles como .env, certificados SSL, claves SSH, y configuraciones de Nginx y PHP-FPM. Se ejecuta después de cada cambio de configuración manualmente o mediante trigger automatizado. Los archivos se encriptan individualmente con contraseñas diferentes. Se almacenan en ubicación separada de backups de datos. El nombre del archivo incluye timestamp y tipo (sigc\_config\_env\_YYYYMMDD.enc). Tamaño típico es menor a 10 MB.

### Backup de Logs de Auditoría

Incluye todos los logs de auditoría de la tabla audit\_logs para trazabilidad y cumplimiento legal. Se ejecuta mensualmente el primer día del mes a las 4 AM. Se exporta a formato CSV para fácil consulta futura. Se comprime y encripta como otros backups. Se retiene por mínimo 5 años por requerimiento legal de protección de menores. El nombre del archivo incluye mes y año (sigc\_audit\_YYYYMM.csv.gz.enc). Tamaño típico mensual es 100-500 MB.

## FRECUENCIA DE BACKUPS

### Backup Diario

Backup completo de base de datos se ejecuta diariamente a las 3 AM. Este backup es incremental solo de base de datos por ser el dato más crítico y cambiante. La ventana de ejecución es 30-60 minutos dependiendo del tamaño de base de datos. Si el backup falla se reintenta automáticamente a las 5 AM y 7 AM. Si todos los reintentos fallan se envía alerta inmediata al administrador de sistema.

### Backup Semanal

Backup de archivos de storage se ejecuta semanalmente los Domingos a las 2 AM. Este backup es completo de todos los archivos porque el cambio es menos frecuente que base de datos. La ventana de ejecución es 2-4 horas dependiendo del volumen de archivos. Si el backup falla se reintenta el Lunes a la misma hora. Si falla nuevamente se notifica al administrador para intervención manual.

### Backup Mensual

Backup de logs de auditoría se ejecuta mensualmente el primer día a las 4 AM. Este backup es de solo lectura para archivo histórico de largo plazo. La ventana de ejecución es 1-2 horas. Se transfiere a storage de archivo de bajo costo (S3 Glacier o similar). Se mantiene índice de backups mensuales para fácil búsqueda y restauración.

### Backup Por Evento

Backup manual se ejecuta antes de cada deploy a producción. Backup manual se ejecuta antes de migraciones de base de datos mayores. Backup manual se ejecuta antes de cambios de configuración críticos. Estos backups se etiquetan con descripción del evento para fácil identificación. Estos backups se retienen por 90 días mínimo independientemente de política de retención normal.

## ALMACENAMIENTO DE BACKUPS

### Almacenamiento Local

Los backups se guardan temporalmente en servidor local en directorio /var/backups/sigc/. Este directorio tiene permisos restringidos (700) solo accesible por usuario root y sigc. El espacio asignado es 100 GB mínimo para retener backups recientes localmente. Los backups locales se eliminan automáticamente después de 7 días tras confirmación de transferencia exitosa a storage externo.

### Almacenamiento Externo Cloud

Los backups se transfieren a Amazon S3 o compatible después de creación y encriptación. El bucket de S3 tiene versioning habilitado para protección contra eliminación accidental. El bucket tiene lifecycle policies para mover backups antiguos a S3 Glacier para reducción de costos. El bucket tiene encriptación del lado del servidor activada adicional a encriptación de archivos. El acceso al bucket está restringido mediante IAM policies solo a usuarios y roles autorizados.

### Almacenamiento Fuera del Sitio

Como requisito de política 3-2-1 una copia de backups se mantiene en ubicación geográfica diferente. Para Diócesis esto puede ser otro data center o región de AWS diferente. Para parroquias individuales puede ser otro servidor de la Diócesis o servicio cloud diferente. Esta copia se sincroniza semanalmente no en tiempo real para proteger contra desastres regionales.

## RETENCIÓN DE BACKUPS

### Retención por Tipo de Dato

| Tipo de Dato | Retención Local | Retención Cloud | Retención Archivo |
| :---- | :---: | :---: | :---: |
| Base de datos diaria | 7 días | 30 días | 1 año (mensuales) |
| Archivos de storage | 7 días | 90 días | 5 años (trimestrales) |
| Configuración | 30 días | 1 año | 5 años |
| Logs de auditoría | 90 días | 1 año | 10 años (legal) |
| Backups pre-deploy | 90 días | 1 año | 5 años |

### Retención por Requerimiento Legal

Los datos de menores de edad requieren retención especial conforme a ley mexicana. Los registros sacramentales (bautismo, comunión, confirmación) se retienen permanentemente por Derecho Canónico. Los logs de acceso a datos de menores se retienen por mínimo 5 años para auditoría. Los consentimientos parentales firmados se retienen por 5 años después de que el niño cumple 18 años.

### Limpieza Automática

Script de limpieza se ejecuta diariamente a las 5 AM después de backup completado. Script elimina backups locales mayores a 7 días de antigüedad. Script elimina backups cloud según lifecycle policies de S3 configuradas. Script genera reporte de backups eliminados para auditoría. Script notifica si hay anomalías en patrones de eliminación.

## PROCEDIMIENTO DE RESTAURACIÓN

### Restauración de Base de Datos

Paso 1 identificar backup a restaurar buscando en lista de backups disponibles por fecha y hora. Paso 2 descargar backup desde S3 a servidor local con aws s3 cp comando. Paso 3 desencriptar backup con openssl enc \-d \-aes-256-cbc \-in archivo.enc \-out archivo.sql.gz. Paso 4 descomprimir backup con gunzip archivo.sql.gz. Paso 5 poner aplicación en modo mantenimiento con php artisan down. Paso 6 restaurar base de datos con mysql \-u usuario \-p sigc\_production \< archivo.sql. Paso 7 verificar restauración ejecutando consultas de conteo en tablas críticas. Paso 8 limpiar archivos temporales de restauración con rm archivo.sql. Paso 9 quitar modo mantenimiento con php artisan up. Paso 10 verificar funcionalidad de aplicación con tests de salud.

### Restauración de Archivos de Storage

Paso 1 identificar backup a restaurar buscando en lista de backups disponibles. Paso 2 descargar backup desde S3 a servidor local. Paso 3 desencriptar backup con openssl enc \-d \-aes-256-cbc. Paso 4 descomprimir backup con tar \-xzf archivo.tar.gz. Paso 5 poner aplicación en modo mantenimiento con php artisan down. Paso 6 mover archivos restaurados a storage/app sobrescribiendo existentes. Paso 7 configurar permisos correctos con chown y chmod. Paso 8 verificar archivos restaurados son accesibles vía URL. Paso 9 quitar modo mantenimiento con php artisan up. Paso 10 verificar funcionalidad de subida y descarga de archivos.

### Restauración Completa de Desastre

Paso 1 provisionar nuevo servidor con misma configuración que original. Paso 2 instalar todas las dependencias (PHP, MySQL, Nginx, Redis). Paso 3 clonar código desde repositorio de Git. Paso 4 restaurar base de datos desde backup más reciente. Paso 5 restaurar archivos de storage desde backup más reciente. Paso 6 restaurar configuración desde backup de .env y archivos de configuración. Paso 7 configurar DNS para apuntar al nuevo servidor. Paso 8 verificar funcionalidad completa con tests E2E. Paso 9 notificar a stakeholders que servicio está restaurado. Paso 10 documentar incidente y lecciones aprendidas.

## PRUEBAS DE RECUPERACIÓN

### Pruebas Semanales

Cada semana se selecciona un backup aleatorio de la semana anterior. Se restaura en ambiente de staging aislado. Se verifican datos críticos (usuarios, estudiantes, sacramentos). Se ejecutan tests de funcionalidad básica. Se documenta resultado de prueba en log de recuperación. Tiempo objetivo de restauración es menor a 1 hora para base de datos.

### Pruebas Mensuales

Cada mes se realiza prueba de restauración completa en ambiente de staging. Se restaura base de datos y archivos de storage juntos. Se verifica integridad de datos entre tablas relacionadas. Se verifica que archivos son accesibles y no corruptos. Se mide tiempo total de restauración para métricas de RTO. Se documenta resultado en reporte mensual de continuidad.

### Pruebas Trimestrales

Cada trimestre se realiza simulacro de desastre completo. Se provisiona servidor nuevo desde cero. Se restaura todo el sistema desde backups. Se verifica funcionalidad completa como si fuera producción real. Se mide tiempo total de recuperación para validación de RTO. Se actualiza procedimiento de restauración basado en lecciones aprendidas. Se reporta resultados a liderazgo de parroquia o Diócesis.

## MONITOREO DE BACKUPS

### Monitoreo de Ejecución

Script de backup registra cada ejecución en tabla de logs de backups. Log incluye timestamp de inicio, timestamp de fin, tamaño de backup, y estado (éxito o fallo). Dashboard de monitoreo muestra última ejecución exitosa de cada tipo de backup. Alertas se configuran cuando backup no se ejecuta en ventana esperada. Alertas se configuran cuando backup falla por 2 veces consecutivas.

### Monitoreo de Integridad

Checksum MD5 se calcula de cada backup después de creación. Checksum se verifica después de transferencia a S3 para confirmar integridad. Prueba de restauración semanal valida que backup no está corrupto. Alertas se generan si checksum no coincide o restauración falla.

### Monitoreo de Capacidad

Espacio de almacenamiento local se monitorea con alertas al 80% de uso. Espacio de almacenamiento S3 se monitorea con alertas de costo y capacidad. Proyección de crecimiento se calcula mensualmente para planificación de capacidad. Alertas se generan cuando crecimiento excede proyección indicando anomalía.

### Monitoreo de Costos

Costos de almacenamiento S3 se monitorean mensualmente con reporte detallado. Costos de transferencia de datos se monitorean para optimización. Costos de restauración se monitorean cuando hay pruebas o incidentes. Reporte trimestral de costos de backup se presenta a liderazgo para aprobación de presupuesto.

## MÉTRICAS DE BACKUP

### RTO (Recovery Time Objective)

Tiempo objetivo de recuperación es 4 horas máximo desde fallo hasta servicio restablecido. Esta métrica se mide en cada prueba de restauración trimestral. Si RTO excede 4 horas se investiga causa y se optimiza procedimiento. RTO se documenta en acuerdo de nivel de servicio (SLA) con parroquia o Diócesis.

### RPO (Recovery Point Objective)

Punto objetivo de recuperación es 1 hora máximo de datos perdidos en caso de fallo. Esta métrica se logra con backups diarios de base de datos. Para datos más críticos se puede implementar backup de binlog de MySQL cada hora. RPO se documenta en acuerdo de nivel de servicio (SLA) con parroquia o Diócesis.

### Tasa de Éxito de Backups

Tasa objetivo de éxito de backups es 99.5% mínimo. Esta métrica se calcula como backups exitosos divididos entre backups intentados por mes. Si tasa cae debajo de 99% se investiga causa raíz inmediatamente. Tasa se reporta mensualmente a liderazgo de proyecto.

## SEGURIDAD DE BACKUPS

### Encriptación

Todos los backups se encriptan con OpenSSL usando AES-256-CBC antes de transferir. Las claves de encriptación se almacenan en gestor de secrets (AWS Secrets Manager o HashiCorp Vault). Las claves se rotan trimestralmente con procedimiento de re-encriptación de backups existentes. Acceso a claves está restringido a administradores autorizados con auditoría de accesos.

### Control de Acceso

Acceso a backups está restringido mediante IAM policies de AWS. Solo roles específicos pueden listar, descargar, o eliminar backups. Acceso a backups de producción requiere aprobación de dos administradores (four-eyes principle). Todos los accesos a backups se registran en CloudTrail para auditoría. Alertas se generan para accesos anómalos o fuera de horario.

### Protección Contra Eliminación

S3 versioning está habilitado para prevenir eliminación accidental de backups. S3 MFA Delete está configurado requiriendo autenticación multifactor para eliminaciones permanentes. S3 Object Lock está configurado para backups críticos previniendo eliminación por período definido. Backup de configuración de S3 se mantiene separado para recuperación de política de bucket.

## PROCEDIMIENTOS DE EMERGENCIA

### Contacto de Emergencia

| Rol | Nombre | Teléfono | Email | Disponible |
| :---- | :---- | :---- | :---- | :---- |
| Administrador de Sistema Principal | \[Nombre\] | \[Teléfono\] | \[Email\] | 24/7 |
| Administrador de Sistema Secundario | \[Nombre\] | \[Teléfono\] | \[Email\] | 24/7 |
| Desarrollador Principal | \[Nombre\] | \[Teléfono\] | \[Email\] | Horario laboral |
| Párroco Responsable | \[Nombre\] | \[Teléfono\] | \[Email\] | Según disponibilidad |
| Soporte Diócesis | \[Nombre\] | \[Teléfono\] | \[Email\] | Horario laboral |

### Escalamiento de Incidentes

Nivel 1 fallo de backup individual: administrador de sistema resuelve dentro de 4 horas. Nivel 2 múltiples backups fallidos: escalar a desarrollador principal dentro de 2 horas. Nivel 3 pérdida de datos confirmada: escalar a Párroco y Diócesis inmediatamente. Nivel 4 desastre completo del sitio: activar procedimiento de recuperación de desastre completo.

### Comunicación de Incidentes

Plantilla de comunicación de incidente se mantiene pre-preparada para uso rápido. Notificación inicial a stakeholders dentro de 1 hora de detección de incidente crítico. Actualizaciones de estado cada 4 horas durante incidente activo. Notificación de resolución dentro de 1 hora de servicio restaurado. Reporte post-incidente dentro de 5 días hábiles con análisis de causa raíz.

## DOCUMENTACIÓN Y AUDITORÍA

### Registro de Backups

Todos los backups se registran en bitácora de backups con fecha, hora, tipo, tamaño, y responsable. Bitácora se mantiene en sistema de tickets o wiki para fácil consulta y auditoría. Reporte mensual de backups se genera automáticamente desde logs del sistema. Reporte incluye tasa de éxito, tamaño total, costos, y anomalías detectadas.

### Auditoría de Backups

Auditoría interna de backups se realiza trimestralmente verificando cumplimiento de política. Auditoría externa de backups se realiza anualmente por tercero independiente para validación. Hallazgos de auditoría se documentan con plan de acción y fechas de resolución. Cumplimiento de auditoría se reporta a liderazgo de parroquia o Diócesis.

### Actualización de Procedimientos

Procedimientos de backup y restauración se revisan trimestralmente para actualización. Cambios en infraestructura requieren actualización inmediata de procedimientos. Actualizaciones se documentan en historial de cambios de este documento. Personal autorizado recibe capacitación en procedimientos actualizados dentro de 30 días de cambio.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de estrategia de backups para proyecto SIGC describiendo tipos de backups, frecuencias, almacenamiento, retención, procedimientos de restauración, pruebas de recuperación, monitoreo, métricas RTO/RPO, seguridad de backups, procedimientos de emergencia y documentación de auditoría para Laravel 11 con MySQL 8.0 en Ubuntu 22.04 LTS.  

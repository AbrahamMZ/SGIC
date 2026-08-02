## ENV\_EXAMPLE.md \- EJEMPLO DE VARIABLES DE ENTORNO \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona el archivo .env.example completo con todas las variables de entorno requeridas para el Sistema Integral de Gestión Catequística SIGC. Cada variable incluye descripción, valor por defecto, y ejemplos de configuración para diferentes ambientes (desarrollo, staging, producción). Sirve como referencia para desarrolladores que configuran el entorno local y para equipos de DevOps que despliegan en producción.

## ARCHIVO .ENV.EXAMPLE COMPLETO

\# \=============================================================================

\# SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

\# Archivo: .env.example

\# Versión: 1.0.0

\# Última Actualización: 2026-08-01

\# \=============================================================================

\# INSTRUCCIONES:

\# 1\. Copiar este archivo a .env (cp .env.example .env)

\# 2\. Configurar cada variable según el ambiente

\# 3\. Ejecutar php artisan key:generate para generar APP\_KEY

\# 4\. Nunca commitear el archivo .env real a Git

\# \=============================================================================

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE APLICACIÓN

\# \-----------------------------------------------------------------------------

\# Nombre de la aplicación mostrado en interfaces y emails

APP\_NAME="SIGC Catequesis"

\# Ambiente de ejecución (local, staging, production)

APP\_ENV=local

\# Clave de encriptación de 32 caracteres (generar con php artisan key:generate)

\# NUNCA usar el valor por defecto en producción

APP\_KEY=

\# URL base de la aplicación (sin barra al final)

\# Desarrollo: http://localhost:8000

\# Producción: https://sigc.parroquia.mx

APP\_URL=http://localhost:8000

\# Mostrar errores detallados (true solo en desarrollo, false en producción)

APP\_DEBUG=false

\# Zona horaria de la aplicación

APP\_TIMEZONE=America/Mexico\_City

\# Idioma por defecto

APP\_LOCALE=es

\# Idioma fallback si no existen traducciones

APP\_FALLBACK\_LOCALE=en

\# Locale para generación de datos falsos en tests

APP\_FAKER\_LOCALE=es\_MX

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE BASE DE DATOS (MySQL 8.0)

\# \-----------------------------------------------------------------------------

\# Driver de base de datos (mysql, pgsql, sqlite, sqlsrv)

DB\_CONNECTION=mysql

\# Host del servidor MySQL

\# Desarrollo: 127.0.0.1 o localhost

\# Producción: dirección IP o hostname del servidor MySQL

DB\_HOST=127.0.0.1

\# Puerto de MySQL

DB\_PORT=3306

\# Nombre de la base de datos

\# Desarrollo: sigc\_local

\# Staging: sigc\_staging

\# Producción: sigc\_production

DB\_DATABASE=sigc\_local

\# Usuario de base de datos (NUNCA usar root en producción)

DB\_USERNAME=sigc\_user

\# Contraseña de base de datos (usar contraseña fuerte en producción)

DB\_PASSWORD=

\# Charset de conexión

DB\_CHARSET=utf8mb4

\# Collation de conexión

DB\_COLLATION=utf8mb4\_unicode\_ci

\# Prefijo de tablas (opcional, dejar vacío si no se usa)

DB\_PREFIX=

\# Modo estricto de MySQL (true recomendado)

DB\_STRICT=true

\# Motor de almacenamiento

DB\_ENGINE=InnoDB

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE CACHE (Redis recomendado para producción)

\# \-----------------------------------------------------------------------------

\# Driver de caché (file, database, redis, memcached)

\# Desarrollo: file

\# Producción: redis

CACHE\_DRIVER=file

\# Prefijo para claves de caché

CACHE\_PREFIX=sigc

\# Store de caché específico (dejar null para default)

CACHE\_STORE=

\# Tiempo de vida default en segundos

CACHE\_TTL=3600

\# Host de Redis

REDIS\_HOST=127.0.0.1

\# Puerto de Redis

REDIS\_PORT=6379

\# Contraseña de Redis (null si no tiene contraseña)

REDIS\_PASSWORD=null

\# Base de datos de Redis (0-15)

REDIS\_DB=0

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE SESIÓN

\# \-----------------------------------------------------------------------------

\# Driver de sesión (file, cookie, database, redis)

\# Desarrollo: file

\# Producción: redis

SESSION\_DRIVER=file

\# Duración de sesión en minutos (1440 \= 24 horas)

SESSION\_LIFETIME=1440

\# Expirar sesión al cerrar navegador

SESSION\_EXPIRE\_ON\_CLOSE=false

\# Encriptar sesión

SESSION\_ENCRYPT=false

\# Ruta de cookie de sesión

SESSION\_PATH=/

\# Dominio de cookie de sesión (null para mismo dominio)

SESSION\_DOMAIN=

\# Cookie segura solo HTTPS (true en producción)

SESSION\_SECURE\_COOKIE=false

\# Cookie HTTP only (true recomendado)

SESSION\_HTTP\_ONLY=true

\# Política SameSite (lax, strict, none)

SESSION\_SAME\_SITE=lax

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE COLAS (Queues)

\# \-----------------------------------------------------------------------------

\# Driver de colas (sync, database, redis, sqs)

\# Desarrollo: sync o database

\# Producción: redis

QUEUE\_CONNECTION=sync

\# Cola por defecto

QUEUE\_DEFAULT=default

\# Tabla para jobs por lotes

QUEUE\_BATCHES\_TABLE=job\_batches

\# Tabla para jobs fallidos

QUEUE\_FAILED\_TABLE=failed\_jobs

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE CORREO ELECTRÓNICO

\# \-----------------------------------------------------------------------------

\# Mailer (smtp, sendmail, mailgun, ses, log, array)

\# Desarrollo: log (para no enviar emails reales)

\# Producción: smtp

MAIL\_MAILER=log

\# Servidor SMTP

MAIL\_HOST=smtp.gmail.com

\# Puerto SMTP (587 para TLS, 465 para SSL)

MAIL\_PORT=587

\# Usuario de email

MAIL\_USERNAME=

\# Contraseña de email o app password

MAIL\_PASSWORD=

\# Encriptación (tls, ssl)

MAIL\_ENCRYPTION=tls

\# Email remitente

MAIL\_FROM\_ADDRESS=noreply@parroquia.mx

\# Nombre remitente

MAIL\_FROM\_NAME="${APP\_NAME}"

\# Email de respuesta

MAIL\_REPLY\_TO=soporte@parroquia.mx

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE WHATSAPP (Meta WhatsApp Cloud API)

\# \-----------------------------------------------------------------------------

\# Habilitar notificaciones WhatsApp

WHATSAPP\_ENABLED=false

\# URL de WhatsApp API

WHATSAPP\_API\_URL=https://graph.facebook.com/v17.0

\# ID de teléfono registrado en Meta Business

WHATSAPP\_PHONE\_ID=

\# Token de acceso permanente de WhatsApp API

WHATSAPP\_API\_KEY=

\# ID de plantilla aprobada para notificaciones

WHATSAPP\_TEMPLATE\_ID=

\# Nombre mostrado en mensajes

WHATSAPP\_SENDER\_NAME=Catequesis Parroquia

\# Límite de mensajes por hora para control de costos

WHATSAPP\_MAX\_MESSAGES=100

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE ALMACENAMIENTO (Storage)

\# \-----------------------------------------------------------------------------

\# Disco por defecto (local, public, s3)

\# Desarrollo: local

\# Producción: s3 para escalabilidad

FILESYSTEM\_DISK=local

\# Ruta base de almacenamiento

STORAGE\_PATH=storage/app

\# URL pública de archivos

STORAGE\_URL=${APP\_URL}/storage

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE AMAZON S3 (Si se usa FILESYSTEM\_DISK=s3)

\# \-----------------------------------------------------------------------------

\# Clave de acceso de Amazon S3

AWS\_ACCESS\_KEY\_ID=

\# Secreto de Amazon S3

AWS\_SECRET\_ACCESS\_KEY=

\# Región de S3

AWS\_DEFAULT\_REGION=us-east-1

\# Nombre del bucket de S3

AWS\_BUCKET=sigc-parroquia-documents

\# URL del bucket

AWS\_URL=https://sigc-parroquia-documents.s3.amazonaws.com

\# Endpoint personalizado (null para AWS estándar)

AWS\_ENDPOINT=

\# Usar path-style URLs

AWS\_USE\_PATH\_STYLE\_ENDPOINT=false

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE LOGS

\# \-----------------------------------------------------------------------------

\# Canal de logging por defecto (stack, single, daily, stderr)

\# Desarrollo: single

\# Producción: daily

LOG\_CHANNEL=daily

\# Nivel mínimo de logging (debug, info, notice, warning, error, critical, alert, emergency)

\# Desarrollo: debug

\# Producción: error

LOG\_LEVEL=debug

\# Días de retención de logs diarios

LOG\_DAILY\_DAYS=30

\# Canal para warnings de depreciación

LOG\_DEPRECATIONS\_CHANNEL=null

\# Mensaje para logs nulos

LOG\_NULL\_MESSAGE=Current environment does not log

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE SENTRY (Monitoreo de Errores)

\# \-----------------------------------------------------------------------------

\# DSN de proyecto Sentry para monitoreo

\# Desarrollo: null (no enviar errores de desarrollo)

\# Producción: https://xxx@sentry.io/xxx

SENTRY\_LARAVEL\_DSN=

\# Porcentaje de traces para performance monitoring (0.0 a 1.0)

SENTRY\_TRACES\_SAMPLE\_RATE=0.2

\# Ambiente reportado a Sentry

SENTRY\_ENVIRONMENT=${APP\_ENV}

\# Versión del release reportado

SENTRY\_RELEASE=v1.0.0

\# Enviar datos personales a Sentry (false para privacidad)

SENTRY\_SEND\_DEFAULT\_PII=false

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE RATE LIMITING

\# \-----------------------------------------------------------------------------

\# Límite de peticiones de API por minuto

RATE\_LIMIT\_API=60

\# Límite de intentos de login por minuto

RATE\_LIMIT\_AUTH=5

\# Límite de recuperación de contraseña por hora

RATE\_LIMIT\_PASSWORD=3

\# Límite de mensajes WhatsApp por hora

RATE\_LIMIT\_WHATSAPP=100

\# Límite de generación de documentos por minuto

RATE\_LIMIT\_DOCUMENTS=20

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE SEGURIDAD

\# \-----------------------------------------------------------------------------

\# Dominios para autenticación stateful (Sanctum)

SANCTUM\_STATEFUL\_DOMAINS=localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,::1

\# Dominio de sesión para Sanctum

SESSION\_DOMAIN=localhost

\# Costo de hashing de contraseñas (bcrypt)

BCRYPT\_ROUNDS=12

\# Límite global de API

API\_RATE\_LIMIT=60

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE PAGOS (Opcional, para fase futura)

\# \-----------------------------------------------------------------------------

\# Habilitar pagos en línea

PAYMENT\_ENABLED=false

\# Proveedor de pagos (stripe, paypal, mercadopago)

PAYMENT\_PROVIDER=stripe

\# Clave pública de Stripe

STRIPE\_KEY=pk\_test\_

\# Secreto de Stripe

STRIPE\_SECRET=sk\_test\_

\# Secreto para webhooks de Stripe

STRIPE\_WEBHOOK\_SECRET=whsec\_

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE DIÓCESIS

\# \-----------------------------------------------------------------------------

\# Nombre de la Diócesis para reportes consolidados

DIOCESIS\_NAME=Diócesis de San José

\# Código único de la Diócesis

DIOCESIS\_CODE=DIO001

\# Número máximo de parroquias soportadas

DIOCESIS\_MAX\_PARISHES=84

\# Email para reportes diocesanos

DIOCESIS\_REPORT\_EMAIL=reportes@diocesis.mx

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE AUDITORÍA

\# \-----------------------------------------------------------------------------

\# Habilitar auditoría de todas las acciones

AUDIT\_ENABLED=true

\# Retención mínima de logs en días (365 \= 12 meses)

AUDIT\_RETENTION\_DAYS=365

\# Retención para datos de menores en días (1825 \= 5 años)

AUDIT\_RETENTION\_MINORS\_DAYS=1825

\# Habilitar purga automática de logs antiguos

AUDIT\_AUTO\_PURGE=true

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE DOCUMENTOS

\# \-----------------------------------------------------------------------------

\# Motor de generación de PDF (dompdf, tcpdf, snappy)

PDF\_ENGINE=dompdf

\# Habilitar QR en documentos

DOCUMENTS\_QR\_ENABLED=true

\# Tamaño de QR en píxeles

DOCUMENTS\_QR\_SIZE=200

\# URL de verificación de documentos

DOCUMENTS\_VERIFICATION\_URL=${APP\_URL}/verify/document

\# Expiración de URLs de descarga en horas

DOCUMENTS\_DOWNLOAD\_EXPIRY\_HOURS=24

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE COMUNICACIÓN

\# \-----------------------------------------------------------------------------

\# Canal de comunicación default

COMMUNICATION\_DEFAULT\_CHANNEL=whatsapp

\# Horas silenciosas inicio (no enviar mensajes)

COMMUNICATION\_QUIET\_HOURS\_START=21:00

\# Horas silenciosas fin

COMMUNICATION\_QUIET\_HOURS\_END=07:00

\# Palabras clave para opt-out

COMMUNICATION\_OPT\_OUT\_KEYWORDS=STOP,BAJA,UNSUBSCRIBE

\# \-----------------------------------------------------------------------------

\# CONFIGURACIÓN DE TESTING

\# \-----------------------------------------------------------------------------

\# Base de datos para tests (separate de desarrollo)

TESTING\_DATABASE=sigc\_testing

\# Habilitar tests en paralelo

TESTING\_PARALLEL=true

\# Cobertura mínima requerida

TESTING\_MIN\_COVERAGE=80

## VALORES POR AMBIENTE

### Ambiente Local (Desarrollo)

APP\_ENV=local

APP\_DEBUG=true

APP\_URL=http://localhost:8000

DB\_DATABASE=sigc\_local

CACHE\_DRIVER=file

SESSION\_DRIVER=file

QUEUE\_CONNECTION=sync

MAIL\_MAILER=log

LOG\_CHANNEL=single

SENTRY\_LARAVEL\_DSN=

### Ambiente Staging (Pruebas)

APP\_ENV=staging

APP\_DEBUG=false

APP\_URL=https://staging.sigc.parroquia.mx

DB\_DATABASE=sigc\_staging

CACHE\_DRIVER=redis

SESSION\_DRIVER=redis

QUEUE\_CONNECTION=redis

MAIL\_MAILER=smtp

LOG\_CHANNEL=daily

SENTRY\_LARAVEL\_DSN=https://staging@sentry.io/123

### Ambiente Production (Producción)

APP\_ENV=production

APP\_DEBUG=false

APP\_URL=https://sigc.parroquia.mx

DB\_DATABASE=sigc\_production

CACHE\_DRIVER=redis

SESSION\_DRIVER=redis

QUEUE\_CONNECTION=redis

MAIL\_MAILER=smtp

LOG\_CHANNEL=daily

SENTRY\_LARAVEL\_DSN=https://production@sentry.io/456

## COMANDOS DE CONFIGURACIÓN

\# Copiar archivo ejemplo a .env

cp .env.example .env

\# Generar APP\_KEY

php artisan key:generate

\# Limpiar caché de configuración

php artisan config:clear

\# Cachear configuración para producción

php artisan config:cache

\# Verificar configuración

php artisan sigc:validate-env

\# Listar todas las variables de entorno

php artisan env

## VALIDACIÓN DE VARIABLES

El sistema incluye comando para validar variables requeridas:

php artisan sigc:validate-env

Este comando verifica:

- APP\_KEY tiene 32 caracteres  
- DB\_PASSWORD no está vacía en producción  
- APP\_DEBUG es false en producción  
- URLs son HTTPS en producción  
- Credenciales de servicios externos son válidas  
- Permisos de carpetas son correctos

## SEGURIDAD DE VARIABLES DE ENTORNO

1. Nunca commitear .env real a Git (está en .gitignore)  
2. Usar .env.example con valores placeholder  
3. En producción, .env tiene permisos 640 (solo lectura owner y grupo)  
4. CI/CD inyecta variables mediante secrets del repositorio  
5. Backups incluyen .env encriptado separado de datos  
6. Rotar credenciales trimestralmente actualizando .env

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial del archivo .env.example para proyecto SIGC con todas las variables de entorno organizadas por categoría, valores por defecto, ejemplos por ambiente, y comandos de configuración para Laravel 11 con MySQL 8.0.  

## ENVIRONMENT\_SETUP.md \- CONFIGURACIÓN DE ENTORNO \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe la configuración completa de variables de entorno para el Sistema Integral de Gestión Catequística SIGC. Define todas las variables requeridas en el archivo .env, sus valores por defecto, descripciones de uso, y configuraciones específicas por ambiente (desarrollo, staging, producción). Sirve como referencia para desarrolladores que configuran el entorno local, para administradores de sistema que despliegan en producción, y para equipos de DevOps que automatizan la configuración mediante pipelines CI/CD.

## ESTRUCTURA DEL ARCHIVO .ENV

El archivo .env se ubica en la raíz del proyecto Laravel junto al archivo .env.example que sirve como plantilla. El archivo .env nunca se versiona en control de código fuente por contener credenciales sensibles. El archivo .env.example se versiona con valores placeholder para que nuevos desarrolladores sepan qué variables configurar. Las variables se organizan en secciones lógicas mediante comentarios para facilitar lectura y mantenimiento. Los cambios en .env requieren reinicio de servicios (php artisan config:clear, php artisan cache:clear) para aplicar.

## VARIABLES DE APLICACIÓN

APP\_NAME define el nombre de la aplicación mostrado en interfaces, emails y documentos. Valor por defecto: SIGC Catequesis. Ejemplo: APP\_NAME=SIGC Catequesis. APP\_ENV define el ambiente de ejecución (local, staging, production). Valor por defecto: local. Ejemplo: APP\_ENV=production. APP\_KEY es la clave de encriptación de 32 caracteres generada por php artisan key:generate. Nunca usar valor por defecto en producción. Ejemplo: APP\_KEY=base64:AbCdEfGhIjKlMnOpQrStUvWxYz1234567890=. APP\_URL define la URL base de la aplicación usada para generación de enlaces en emails y documentos. Ejemplo: APP\_URL=[https://sigc.parroquia.mx](https://sigc.parroquia.mx). APP\_DEBUG habilita modo de depuración mostrando errores detallados. Solo true en desarrollo, siempre false en producción. Ejemplo: APP\_DEBUG=false. APP\_TIMEZONE define la zona horaria para todas las operaciones de fecha. Ejemplo: APP\_TIMEZONE=America/Mexico\_City. APP\_LOCALE define el idioma por defecto de la aplicación. Ejemplo: APP\_LOCALE=es. APP\_FALLBACK\_LOCALE define el idioma alternativo si no existen traducciones. Ejemplo: APP\_FALLBACK\_LOCALE=en. APP\_FAKER\_LOCALE define la locale para generación de datos falsos en tests. Ejemplo: APP\_FAKER\_LOCALE=es\_MX.

## VARIABLES DE BASE DE DATOS

DB\_CONNECTION define el driver de base de datos (mysql, pgsql, sqlite, sqlsrv). Ejemplo: DB\_CONNECTION=mysql. DB\_HOST define el host del servidor MySQL. Ejemplo: DB\_HOST=127.0.0.1 para local o db.parroquia.mx para producción. DB\_PORT define el puerto de conexión MySQL. Ejemplo: DB\_PORT=3306. DB\_DATABASE define el nombre de la base de datos. Ejemplo: DB\_DATABASE=sigc\_production. DB\_USERNAME define el usuario de base de datos con permisos limitados. Nunca usar root en producción. Ejemplo: DB\_USERNAME=sigc\_user. DB\_PASSWORD define la contraseña del usuario de base de datos. Usar contraseña fuerte generada aleatoriamente. Ejemplo: DB\_PASSWORD=ContraseñaSegura123\!. DB\_CHARSET define el charset de conexión. Ejemplo: DB\_CHARSET=utf8mb4. DB\_COLLATION define el collation de conexión. Ejemplo: DB\_COLLATION=utf8mb4\_unicode\_ci. DB\_PREFIX define prefijo para nombres de tablas (opcional). Ejemplo: DB\_PREFIX=sigc\_. DB\_STRICT habilita modo estricto de MySQL para validación de datos. Ejemplo: DB\_STRICT=true. DB\_ENGINE define el motor de almacenamiento. Ejemplo: DB\_ENGINE=InnoDB.

## VARIABLES DE CACHE

CACHE\_DRIVER define el driver de caché (file, database, redis, memcached). Ejemplo: CACHE\_DRIVER=redis para producción, file para desarrollo. CACHE\_PREFIX define prefijo para claves de caché para evitar colisiones. Ejemplo: CACHE\_PREFIX=sigc\_. CACHE\_STORE define el store específico si hay múltiples configurados. Ejemplo: CACHE\_STORE=default. CACHE\_TTL define el tiempo de vida por defecto en segundos. Ejemplo: CACHE\_TTL=3600. REDIS\_HOST define el host del servidor Redis. Ejemplo: REDIS\_HOST=127.0.0.1. REDIS\_PORT define el puerto de Redis. Ejemplo: REDIS\_PORT=6379. REDIS\_PASSWORD define la contraseña de Redis si está protegido. Ejemplo: REDIS\_PASSWORD=null o contraseña segura. REDIS\_DB define la base de datos de Redis a usar (0-15). Ejemplo: REDIS\_DB=0.

## VARIABLES DE SESIÓN

SESSION\_DRIVER define donde se almacenan las sesiones (file, cookie, database, redis). Ejemplo: SESSION\_DRIVER=redis para producción. SESSION\_LIFETIME define la duración de sesión en minutos. Ejemplo: SESSION\_LIFETIME=1440 para 24 horas. SESSION\_EXPIRE\_ON\_CLOSE define si la sesión expira al cerrar navegador. Ejemplo: SESSION\_EXPIRE\_ON\_CLOSE=false. SESSION\_ENCRYPT define si las sesiones se encriptan. Ejemplo: SESSION\_ENCRYPT=false. SESSION\_PATH define la ruta de la cookie de sesión. Ejemplo: SESSION\_PATH=/. SESSION\_DOMAIN define el dominio de la cookie de sesión. Ejemplo: SESSION\_DOMAIN=null o .parroquia.mx para subdominios. SESSION\_SECURE\_COOKIE define si la cookie solo se envía por HTTPS. Ejemplo: SESSION\_SECURE\_COOKIE=true en producción. SESSION\_HTTP\_ONLY define si la cookie es accesible solo por HTTP. Ejemplo: SESSION\_HTTP\_ONLY=true. SESSION\_SAME\_SITE define la política SameSite para CSRF. Ejemplo: SESSION\_SAME\_SITE=lax.

## VARIABLES DE COLAS

QUEUE\_CONNECTION define el driver de colas (sync, database, redis, sqs). Ejemplo: QUEUE\_CONNECTION=redis para producción. QUEUE\_DEFAULT define la cola por defecto. Ejemplo: QUEUE\_DEFAULT=default. QUEUE\_BATCHES\_TABLE define la tabla para jobs por lotes. Ejemplo: QUEUE\_BATCHES\_TABLE=job\_batches. QUEUE\_FAILED\_TABLE define la tabla para jobs fallidos. Ejemplo: QUEUE\_FAILED\_TABLE=failed\_jobs. QUEUE\_CONNECTIONS define conexiones múltiples si se requieren. Ejemplo: QUEUE\_CONNECTIONS=database,redis.

## VARIABLES DE CORREO

MAIL\_MAILER define el driver de email (smtp, sendmail, mailgun, ses, log, array). Ejemplo: MAIL\_MAILER=smtp. MAIL\_HOST define el servidor SMTP. Ejemplo: MAIL\_HOST=smtp.gmail.com o smtp.office365.com. MAIL\_PORT define el puerto SMTP (587 para TLS, 465 para SSL). Ejemplo: MAIL\_PORT=587. MAIL\_USERNAME define el usuario de email. Ejemplo: MAIL\_USERNAME=[contacto@parroquia.mx](mailto:contacto@parroquia.mx). MAIL\_PASSWORD define la contraseña de email o app password. Ejemplo: MAIL\_PASSWORD=ContraseñaEmail123\!. MAIL\_ENCRYPTION define el tipo de encriptación (tls, ssl). Ejemplo: MAIL\_ENCRYPTION=tls. MAIL\_FROM\_ADDRESS define el email remitente. Ejemplo: MAIL\_FROM\_ADDRESS=[noreply@parroquia.mx](mailto:noreply@parroquia.mx). MAIL\_FROM\_NAME define el nombre remitente. Ejemplo: MAIL\_FROM\_NAME=SIGC Catequesis. MAIL\_REPLY\_TO define email de respuesta. Ejemplo: MAIL\_REPLY\_TO=[soporte@parroquia.mx](mailto:soporte@parroquia.mx).

## VARIABLES DE WHATSAPP

WHATSAPP\_ENABLED define si las notificaciones WhatsApp están activas. Ejemplo: WHATSAPP\_ENABLED=true. WHATSAPP\_API\_URL define la URL de Meta WhatsApp Cloud API. Ejemplo: WHATSAPP\_API\_URL=[https://graph.facebook.com/v17.0](https://graph.facebook.com/v17.0). WHATSAPP\_PHONE\_ID define el ID del teléfono registrado en Meta Business. Ejemplo: WHATSAPP\_PHONE\_ID=123456789012345. WHATSAPP\_API\_KEY define el token de acceso permanente de WhatsApp API. Ejemplo: WHATSAPP\_API\_KEY=EAABsToken123456789. WHATSAPP\_TEMPLATE\_ID define el ID de plantilla aprobada para notificaciones. Ejemplo: WHATSAPP\_TEMPLATE\_ID=12345678901234567. WHATSAPP\_SENDER\_NAME define el nombre mostrado en mensajes. Ejemplo: WHATSAPP\_SENDER\_NAME=Catequesis Parroquia. WHATSAPP\_MAX\_MESSAGES define límite de mensajes por hora para control de costos. Ejemplo: WHATSAPP\_MAX\_MESSAGES=100.

## VARIABLES DE ALMACENAMIENTO

FILESYSTEM\_DISK define el disco por defecto (local, public, s3). Ejemplo: FILESYSTEM\_DISK=local para desarrollo, s3 para producción. STORAGE\_PATH define la ruta base de almacenamiento. Ejemplo: STORAGE\_PATH=storage/app. STORAGE\_URL define la URL pública de archivos. Ejemplo: STORAGE\_URL=[https://sigc.parroquia.mx/storage](https://sigc.parroquia.mx/storage). AWS\_ACCESS\_KEY\_ID define la clave de acceso de Amazon S3. Ejemplo: AWS\_ACCESS\_KEY\_ID=AKIAIOSFODNN7EXAMPLE. AWS\_SECRET\_ACCESS\_KEY define el secreto de Amazon S3. Ejemplo: AWS\_SECRET\_ACCESS\_KEY=wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY. AWS\_DEFAULT\_REGION define la región de S3. Ejemplo: AWS\_DEFAULT\_REGION=us-east-1. AWS\_BUCKET define el nombre del bucket de S3. Ejemplo: AWS\_BUCKET=sigc-parroquia-documents. AWS\_URL define la URL del bucket. Ejemplo: AWS\_URL=[https://sigc-parroquia-documents.s3.amazonaws.com](https://sigc-parroquia-documents.s3.amazonaws.com). AWS\_ENDPOINT define endpoint personalizado si no es AWS (compatible S3). Ejemplo: AWS\_ENDPOINT=null. AWS\_USE\_PATH\_STYLE\_ENDPOINT define si usa path-style URLs. Ejemplo: AWS\_USE\_PATH\_STYLE\_ENDPOINT=false.

## VARIABLES DE LOGS

LOG\_CHANNEL define el canal de logging por defecto (stack, single, daily, stderr). Ejemplo: LOG\_CHANNEL=daily para producción. LOG\_LEVEL define el nivel mínimo de logging (debug, info, notice, warning, error, critical, alert, emergency). Ejemplo: LOG\_LEVEL=debug en desarrollo, error en producción. LOG\_DAILY\_DAYS define cuántos días de logs se retienen. Ejemplo: LOG\_DAILY\_DAYS=30. LOG\_DEPRECATIONS\_CHANNEL define canal para warnings de depreciación. Ejemplo: LOG\_DEPRECATIONS\_CHANNEL=null. LOG\_NULL\_MESSAGE define mensaje para logs nulos. Ejemplo: LOG\_NULL\_MESSAGE=Current environment does not log.

## VARIABLES DE SENTRY

SENTRY\_LARAVEL\_DSN define el DSN de proyecto Sentry para monitoreo de errores. Ejemplo: SENTRY\_LARAVEL\_DSN=[https://abc123@sentry.io/123456](https://abc123@sentry.io/123456). SENTRY\_TRACES\_SAMPLE\_RATE define el porcentaje de traces para performance monitoring. Ejemplo: SENTRY\_TRACES\_SAMPLE\_RATE=0.2 para 20%. SENTRY\_ENVIRONMENT define el ambiente reportado a Sentry. Ejemplo: SENTRY\_ENVIRONMENT=production. SENTRY\_RELEASE define la versión del release reportado. Ejemplo: SENTRY\_RELEASE=v1.0.0. SENTRY\_SEND\_DEFAULT\_PII define si se envían datos personales a Sentry. Ejemplo: SENTRY\_SEND\_DEFAULT\_PII=false para privacidad.

## VARIABLES DE RATE LIMITING

RATE\_LIMIT\_API define el límite de peticiones de API por minuto. Ejemplo: RATE\_LIMIT\_API=60. RATE\_LIMIT\_AUTH define el límite de intentos de login por minuto. Ejemplo: RATE\_LIMIT\_AUTH=5. RATE\_LIMIT\_PASSWORD define el límite de recuperación de contraseña por hora. Ejemplo: RATE\_LIMIT\_PASSWORD=3. RATE\_LIMIT\_WHATSAPP define el límite de mensajes WhatsApp por hora. Ejemplo: RATE\_LIMIT\_WHATSAPP=100. RATE\_LIMIT\_DOCUMENTS define el límite de generación de documentos por minuto. Ejemplo: RATE\_LIMIT\_DOCUMENTS=20.

## VARIABLES DE SEGURIDAD

SANCTUM\_STATEFUL\_DOMAINS define dominios para autenticación stateful. Ejemplo: SANCTUM\_STATEFUL\_DOMAINS=localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,::1. SESSION\_DOMAIN define el dominio de sesión para Sanctum. Ejemplo: SESSION\_DOMAIN=localhost. BCRYPT\_ROUNDS define el costo de hashing de contraseñas. Ejemplo: BCRYPT\_ROUNDS=12. API\_RATE\_LIMIT define el límite global de API. Ejemplo: API\_RATE\_LIMIT=60.

## VARIABLES DE PAGOS

PAYMENT\_ENABLED define si los pagos en línea están habilitados. Ejemplo: PAYMENT\_ENABLED=false. PAYMENT\_PROVIDER define el proveedor de pagos (stripe, paypal, mercadopago). Ejemplo: PAYMENT\_PROVIDER=stripe. STRIPE\_KEY define la clave pública de Stripe. Ejemplo: STRIPE\_KEY=pk\_test\_1234567890. STRIPE\_SECRET define el secreto de Stripe. Ejemplo: STRIPE\_SECRET=sk\_test\_1234567890. STRIPE\_WEBHOOK\_SECRET define el secreto para webhooks de Stripe. Ejemplo: STRIPE\_WEBHOOK\_SECRET=whsec\_1234567890.

## VARIABLES DE DIAÓCESIS

DIOCESIS\_NAME define el nombre de la Diócesis para reportes consolidados. Ejemplo: DIOCESIS\_NAME=Diócesis de San José. DIOCESIS\_CODE define el código único de la Diócesis. Ejemplo: DIOCESIS\_CODE=DIO001. DIOCESIS\_MAX\_PARISHES define el número máximo de parroquias soportadas. Ejemplo: DIOCESIS\_MAX\_PARISHES=84. DIOCESIS\_REPORT\_EMAIL define el email para reportes diocesanos. Ejemplo: DIOCESIS\_REPORT\_EMAIL=[reportes@diocesis.mx](mailto:reportes@diocesis.mx).

## CONFIGURACIÓN POR AMBIENTE

### Ambiente Local (Desarrollo)

APP\_ENV=local, APP\_DEBUG=true, APP\_URL=[http://localhost:8000](http://localhost:8000), DB\_HOST=127.0.0.1, DB\_DATABASE=sigc\_local, CACHE\_DRIVER=file, SESSION\_DRIVER=file, QUEUE\_CONNECTION=sync, MAIL\_MAILER=log, LOG\_CHANNEL=single, SENTRY\_LARAVEL\_DSN=null. Esta configuración prioriza facilidad de debugging sobre rendimiento y seguridad.

### Ambiente Staging (Pruebas)

APP\_ENV=staging, APP\_DEBUG=false, APP\_URL=[https://staging.sigc.parroquia.mx](https://staging.sigc.parroquia.mx), DB\_HOST=db-staging.parroquia.mx, DB\_DATABASE=sigc\_staging, CACHE\_DRIVER=redis, SESSION\_DRIVER=redis, QUEUE\_CONNECTION=redis, MAIL\_MAILER=smtp, LOG\_CHANNEL=daily, SENTRY\_LARAVEL\_DSN=[https://staging@sentry.io/123](https://staging@sentry.io/123). Esta configuración replica producción con datos de prueba.

### Ambiente Production (Producción)

APP\_ENV=production, APP\_DEBUG=false, APP\_URL=[https://sigc.parroquia.mx](https://sigc.parroquia.mx), DB\_HOST=db-production.parroquia.mx, DB\_DATABASE=sigc\_production, CACHE\_DRIVER=redis, SESSION\_DRIVER=redis, QUEUE\_CONNECTION=redis, MAIL\_MAILER=smtp, LOG\_CHANNEL=daily, SENTRY\_LARAVEL\_DSN=[https://production@sentry.io/456](https://production@sentry.io/456). Esta configuración prioriza seguridad, rendimiento y monitoreo.

## COMANDOS DE CONFIGURACIÓN

php artisan config:clear limpia el caché de configuración para aplicar cambios de .env. php artisan config:cache genera caché de configuración para producción (más rápido). php artisan key:generate genera nueva APP\_KEY aleatoria. php artisan env:encrypt encripta el archivo .env para mayor seguridad. php artisan env:decrypt desencripta el archivo .env. php artisan optimize:clear limpia todos los cachés de optimización. php artisan optimize genera cachés de optimización para producción.

## VALIDACIÓN DE CONFIGURACIÓN

El sistema incluye comando php artisan sigc:validate-env que verifica todas las variables requeridas están configuradas correctamente. El comando valida que APP\_KEY tenga 32 caracteres, que DB\_PASSWORD no esté vacía en producción, que APP\_DEBUG sea false en producción, que URLs sean HTTPS en producción, que credenciales de servicios externos sean válidas, y que permisos de carpetas sean correctos. El comando retorna lista de variables faltantes o inválidas para corrección.

## SEGURIDAD DE VARIABLES DE ENTORNO

El archivo .env nunca se versiona en Git mediante inclusión en .gitignore. El archivo .env.example se versiona con valores placeholder sin credenciales reales. En producción el archivo .env tiene permisos 640 (solo lectura para owner y grupo). Los servicios de CI/CD inyectan variables mediante secrets del repositorio nunca hardcodeadas. Los backups incluyen .env encriptado separado de los datos de aplicación. La rotación de credenciales se realiza trimestralmente actualizando .env y reiniciando servicios.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de configuración de entorno para proyecto SIGC describiendo todas las variables de archivo .env organizadas por categoría con valores por defecto, ejemplos, y configuraciones específicas por ambiente para Laravel 11\.  

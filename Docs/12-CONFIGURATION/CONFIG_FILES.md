## CONFIG\_FILES.md \- ARCHIVOS DE CONFIGURACIÓN \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe todos los archivos de configuración de Laravel requeridos para el Sistema Integral de Gestión Catequística SIGC. Define la estructura, valores por defecto, y configuraciones específicas por módulo para cada archivo en la carpeta config/ de Laravel. Sirve como referencia para desarrolladores que configuran el proyecto y para equipos de DevOps que despliegan en diferentes ambientes.

## ESTRUCTURA DE CARPETAS DE CONFIGURACIÓN

config/

├── app.php                    \# Configuración general de la aplicación

├── auth.php                   \# Configuración de autenticación y autorización

├── cache.php                  \# Configuración de caché

├── database.php               \# Configuración de conexiones de base de datos

├── filesystems.php            \# Configuración de almacenamiento de archivos

├── logging.php                \# Configuración de logs

├── mail.php                   \# Configuración de correo electrónico

├── queue.php                  \# Configuración de colas

├── sanctum.php                \# Configuración de Laravel Sanctum

├── session.php                \# Configuración de sesiones

├── view.php                   \# Configuración de vistas Blade

├── cors.php                   \# Configuración de CORS

├── sigc.php                   \# Configuración específica de SIGC

├── sigc-academic.php          \# Configuración académica (niveles, edades)

├── sigc-sacraments.php        \# Configuración de sacramentos

├── sigc-finance.php           \# Configuración financiera

├── sigc-documents.php         \# Configuración de documentos

├── sigc-communication.php     \# Configuración de comunicaciones

├── sigc-audit.php             \# Configuración de auditoría

└── permissions.php            \# Configuración de permisos por rol

## ARCHIVO CONFIG/APPLICATION.PHP

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | Nombre de la Aplicación

    |--------------------------------------------------------------------------

    \*/

    'name' \=\> env('APP\_NAME', 'SIGC Catequesis'),

    /\*

    |--------------------------------------------------------------------------

    | Ambiente de la Aplicación

    |--------------------------------------------------------------------------

    \*/

    'env' \=\> env('APP\_ENV', 'production'),

    /\*

    |--------------------------------------------------------------------------

    | Depuración de la Aplicación

    |--------------------------------------------------------------------------

    \*/

    'debug' \=\> (bool) env('APP\_DEBUG', false),

    /\*

    |--------------------------------------------------------------------------

    | URL de la Aplicación

    |--------------------------------------------------------------------------

    \*/

    'url' \=\> env('APP\_URL', 'http://localhost'),

    'asset\_url' \=\> env('ASSET\_URL'),

    /\*

    |--------------------------------------------------------------------------

    | Zona Horaria

    |--------------------------------------------------------------------------

    \*/

    'timezone' \=\> env('APP\_TIMEZONE', 'America/Mexico\_City'),

    /\*

    |--------------------------------------------------------------------------

    | Locale de la Aplicación

    |--------------------------------------------------------------------------

    \*/

    'locale' \=\> env('APP\_LOCALE', 'es'),

    'fallback\_locale' \=\> env('APP\_FALLBACK\_LOCALE', 'en'),

    'faker\_locale' \=\> env('APP\_FAKER\_LOCALE', 'es\_MX'),

    /\*

    |--------------------------------------------------------------------------

    | Clave de Encriptación

    |--------------------------------------------------------------------------

    \*/

    'key' \=\> env('APP\_KEY'),

    'cipher' \=\> 'AES-256-CBC',

    /\*

    |--------------------------------------------------------------------------

    | Mantenimiento

    |--------------------------------------------------------------------------

    \*/

    'maintenance' \=\> \[

        'driver' \=\> 'file',

    \],

    /\*

    |--------------------------------------------------------------------------

    | Proveedores de Servicio

    |--------------------------------------------------------------------------

    \*/

    'providers' \=\> \[

        // Laravel Framework Providers

        Illuminate\\Auth\\AuthServiceProvider::class,

        Illuminate\\Broadcasting\\BroadcastServiceProvider::class,

        Illuminate\\Bus\\BusServiceProvider::class,

        Illuminate\\Cache\\CacheServiceProvider::class,

        Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider::class,

        Illuminate\\Cookie\\CookieServiceProvider::class,

        Illuminate\\Database\\DatabaseServiceProvider::class,

        Illuminate\\Encryption\\EncryptionServiceProvider::class,

        Illuminate\\Filesystem\\FilesystemServiceProvider::class,

        Illuminate\\Foundation\\Providers\\FoundationServiceProvider::class,

        Illuminate\\Hashing\\HashServiceProvider::class,

        Illuminate\\Mail\\MailServiceProvider::class,

        Illuminate\\Notifications\\NotificationServiceProvider::class,

        Illuminate\\Pagination\\PaginationServiceProvider::class,

        Illuminate\\Pipeline\\PipelineServiceProvider::class,

        Illuminate\\Queue\\QueueServiceProvider::class,

        Illuminate\\Redis\\RedisServiceProvider::class,

        Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider::class,

        Illuminate\\Session\\SessionServiceProvider::class,

        Illuminate\\Translation\\TranslationServiceProvider::class,

        Illuminate\\Validation\\ValidationServiceProvider::class,

        Illuminate\\View\\ViewServiceProvider::class,

        // Application Providers

        App\\Providers\\AppServiceProvider::class,

        App\\Providers\\AuthServiceProvider::class,

        App\\Providers\\EventServiceProvider::class,

        App\\Providers\\RouteServiceProvider::class,

        App\\Providers\\SigcServiceProvider::class,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Aliases de Clase

    |--------------------------------------------------------------------------

    \*/

    'aliases' \=\> \[

        'App' \=\> Illuminate\\Support\\Facades\\App::class,

        'Arr' \=\> Illuminate\\Support\\Arr::class,

        'Artisan' \=\> Illuminate\\Support\\Facades\\Artisan::class,

        'Auth' \=\> Illuminate\\Support\\Facades\\Auth::class,

        'Cache' \=\> Illuminate\\Support\\Facades\\Cache::class,

        'Config' \=\> Illuminate\\Support\\Facades\\Config::class,

        'Cookie' \=\> Illuminate\\Support\\Facades\\Cookie::class,

        'Crypt' \=\> Illuminate\\Support\\Facades\\Crypt::class,

        'Date' \=\> Illuminate\\Support\\Facades\\Date::class,

        'DB' \=\> Illuminate\\Support\\Facades\\DB::class,

        'Eloquent' \=\> Illuminate\\Database\\Eloquent\\Model::class,

        'Event' \=\> Illuminate\\Support\\Facades\\Event::class,

        'File' \=\> Illuminate\\Support\\Facades\\File::class,

        'Gate' \=\> Illuminate\\Support\\Facades\\Gate::class,

        'Hash' \=\> Illuminate\\Support\\Facades\\Hash::class,

        'Http' \=\> Illuminate\\Support\\Facades\\Http::class,

        'Js' \=\> Illuminate\\Support\\Js::class,

        'Lang' \=\> Illuminate\\Support\\Facades\\Lang::class,

        'Log' \=\> Illuminate\\Support\\Facades\\Log::class,

        'Mail' \=\> Illuminate\\Support\\Facades\\Mail::class,

        'Notification' \=\> Illuminate\\Support\\Facades\\Notification::class,

        'Password' \=\> Illuminate\\Support\\Facades\\Password::class,

        'Queue' \=\> Illuminate\\Support\\Facades\\Queue::class,

        'RateLimiter' \=\> Illuminate\\Support\\Facades\\RateLimiter::class,

        'Redirect' \=\> Illuminate\\Support\\Facades\\Redirect::class,

        'Request' \=\> Illuminate\\Support\\Facades\\Request::class,

        'Response' \=\> Illuminate\\Support\\Facades\\Response::class,

        'Route' \=\> Illuminate\\Support\\Facades\\Route::class,

        'Schema' \=\> Illuminate\\Support\\Facades\\Schema::class,

        'Session' \=\> Illuminate\\Support\\Facades\\Session::class,

        'Storage' \=\> Illuminate\\Support\\Facades\\Storage::class,

        'Str' \=\> Illuminate\\Support\\Str::class,

        'URL' \=\> Illuminate\\Support\\Facades\\URL::class,

        'Validator' \=\> Illuminate\\Support\\Facades\\Validator::class,

        'View' \=\> Illuminate\\Support\\Facades\\View::class,

    \],

\];

## ARCHIVO CONFIG/AUTH.PHP

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | Default Authentication Guard

    |--------------------------------------------------------------------------

    \*/

    'defaults' \=\> \[

        'guard' \=\> 'web',

        'passwords' \=\> 'users',

    \],

    /\*

    |--------------------------------------------------------------------------

    | Authentication Guards

    |--------------------------------------------------------------------------

    \*/

    'guards' \=\> \[

        'web' \=\> \[

            'driver' \=\> 'session',

            'provider' \=\> 'users',

        \],

        'api' \=\> \[

            'driver' \=\> 'sanctum',

            'provider' \=\> 'users',

            'hash' \=\> false,

        \],

    \],

    /\*

    |--------------------------------------------------------------------------

    | User Providers

    |--------------------------------------------------------------------------

    \*/

    'providers' \=\> \[

        'users' \=\> \[

            'driver' \=\> 'eloquent',

            'model' \=\> App\\Models\\User::class,

        \],

    \],

    /\*

    |--------------------------------------------------------------------------

    | Resetting Passwords

    |--------------------------------------------------------------------------

    \*/

    'passwords' \=\> \[

        'users' \=\> \[

            'provider' \=\> 'users',

            'table' \=\> 'password\_reset\_tokens',

            'expire' \=\> 60,

            'throttle' \=\> 60,

        \],

    \],

    /\*

    |--------------------------------------------------------------------------

    | Password Confirmation Timeout

    |--------------------------------------------------------------------------

    \*/

    'password\_timeout' \=\> 900,

    /\*

    |--------------------------------------------------------------------------

    | SIGC Role Configuration

    |--------------------------------------------------------------------------

    \*/

    'roles' \=\> \[

        'super\_admin' \=\> \[

            'name' \=\> 'Super Administrador',

            'description' \=\> 'Acceso total a todas las parroquias y funciones',

            'permissions' \=\> \['\*'\],

        \],

        'diocesan\_admin' \=\> \[

            'name' \=\> 'Administrador Diocesano',

            'description' \=\> 'Lectura de todas las parroquias para reportes',

            'permissions' \=\> \['read:\*', 'reports:\*'\],

        \],

        'parish\_admin' \=\> \[

            'name' \=\> 'Administrador Parroquial (Párroco)',

            'description' \=\> 'Administración completa de su parroquia',

            'permissions' \=\> \['parish:\*'\],

        \],

        'catechist' \=\> \[

            'name' \=\> 'Catequista',

            'description' \=\> 'Gestión de sus grupos asignados',

            'permissions' \=\> \['groups:read', 'attendance:create', 'evaluations:create'\],

        \],

        'treasurer' \=\> \[

            'name' \=\> 'Tesorera',

            'description' \=\> 'Gestión financiera de la parroquia',

            'permissions' \=\> \['finance:\*', 'inventory:\*'\],

        \],

        'parent' \=\> \[

            'name' \=\> 'Padre de Familia',

            'description' \=\> 'Lectura de datos de sus hijos',

            'permissions' \=\> \['children:read'\],

        \],

    \],

\];

## ARCHIVO CONFIG/CACHE.PHP

\<?php

use Illuminate\\Support\\Str;

return \[

    /\*

    |--------------------------------------------------------------------------

    | Default Cache Store

    |--------------------------------------------------------------------------

    \*/

    'default' \=\> env('CACHE\_DRIVER', 'file'),

    /\*

    |--------------------------------------------------------------------------

    | Cache Stores

    |--------------------------------------------------------------------------

    \*/

    'stores' \=\> \[

        'array' \=\> \[

            'driver' \=\> 'array',

            'serialize' \=\> false,

        \],

        'database' \=\> \[

            'driver' \=\> 'database',

            'connection' \=\> env('DB\_CACHE\_CONNECTION'),

            'table' \=\> 'cache',

            'lock\_connection' \=\> env('DB\_CACHE\_LOCK\_CONNECTION'),

            'lock\_table' \=\> env('DB\_CACHE\_LOCK\_TABLE'),

        \],

        'file' \=\> \[

            'driver' \=\> 'file',

            'path' \=\> storage\_path('framework/cache/data'),

            'lock\_path' \=\> storage\_path('framework/cache/data'),

        \],

        'memcached' \=\> \[

            'driver' \=\> 'memcached',

            'persistent\_id' \=\> env('MEMCACHED\_PERSISTENT\_ID'),

            'sasl' \=\> \[

                env('MEMCACHED\_USERNAME'),

                env('MEMCACHED\_PASSWORD'),

            \],

            'options' \=\> \[\],

            'servers' \=\> \[

                \[

                    'host' \=\> env('MEMCACHED\_HOST', '127.0.0.1'),

                    'port' \=\> env('MEMCACHED\_PORT', 11211),

                    'weight' \=\> 100,

                \],

            \],

        \],

        'redis' \=\> \[

            'driver' \=\> 'redis',

            'connection' \=\> 'cache',

            'lock\_connection' \=\> 'default',

        \],

        'dynamodb' \=\> \[

            'driver' \=\> 'dynamodb',

            'key' \=\> env('AWS\_ACCESS\_KEY\_ID'),

            'secret' \=\> env('AWS\_SECRET\_ACCESS\_KEY'),

            'region' \=\> env('AWS\_DEFAULT\_REGION', 'us-east-1'),

            'table' \=\> env('DYNAMODB\_CACHE\_TABLE', 'cache'),

            'endpoint' \=\> env('DYNAMODB\_ENDPOINT'),

        \],

        'octane' \=\> \[

            'driver' \=\> 'octane',

        \],

    \],

    /\*

    |--------------------------------------------------------------------------

    | Cache Key Prefix

    |--------------------------------------------------------------------------

    \*/

    'prefix' \=\> env('CACHE\_PREFIX', 'sigc'),

    /\*

    |--------------------------------------------------------------------------

    | Cache TTL Default (in seconds)

    |--------------------------------------------------------------------------

    \*/

    'ttl' \=\> env('CACHE\_TTL', 3600),

\];

## ARCHIVO CONFIG/DATABASE.PHP

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | Default Database Connection

    |--------------------------------------------------------------------------

    \*/

    'default' \=\> env('DB\_CONNECTION', 'mysql'),

    /\*

    |--------------------------------------------------------------------------

    | Database Connections

    |--------------------------------------------------------------------------

    \*/

    'connections' \=\> \[

        'sqlite' \=\> \[

            'driver' \=\> 'sqlite',

            'url' \=\> env('DATABASE\_URL'),

            'database' \=\> env('DB\_DATABASE', database\_path('database.sqlite')),

            'prefix' \=\> env('DB\_PREFIX', ''),

            'foreign\_key\_constraints' \=\> env('DB\_FOREIGN\_KEYS', true),

        \],

        'mysql' \=\> \[

            'driver' \=\> 'mysql',

            'url' \=\> env('DATABASE\_URL'),

            'host' \=\> env('DB\_HOST', '127.0.0.1'),

            'port' \=\> env('DB\_PORT', '3306'),

            'database' \=\> env('DB\_DATABASE', 'sigc\_local'),

            'username' \=\> env('DB\_USERNAME', 'sigc\_user'),

            'password' \=\> env('DB\_PASSWORD', ''),

            'unix\_socket' \=\> env('DB\_SOCKET', ''),

            'charset' \=\> env('DB\_CHARSET', 'utf8mb4'),

            'collation' \=\> env('DB\_COLLATION', 'utf8mb4\_unicode\_ci'),

            'prefix' \=\> env('DB\_PREFIX', ''),

            'prefix\_indexes' \=\> true,

            'strict' \=\> env('DB\_STRICT', true),

            'engine' \=\> env('DB\_ENGINE', 'InnoDB'),

            'options' \=\> extension\_loaded('pdo\_mysql') ? array\_filter(\[

                PDO::MYSQL\_ATTR\_SSL\_CA \=\> env('MYSQL\_ATTR\_SSL\_CA'),

            \]) : \[\],

        \],

        'mariadb' \=\> \[

            'driver' \=\> 'mariadb',

            'url' \=\> env('DATABASE\_URL'),

            'host' \=\> env('DB\_HOST', '127.0.0.1'),

            'port' \=\> env('DB\_PORT', '3306'),

            'database' \=\> env('DB\_DATABASE', 'sigc\_local'),

            'username' \=\> env('DB\_USERNAME', 'sigc\_user'),

            'password' \=\> env('DB\_PASSWORD', ''),

            'unix\_socket' \=\> env('DB\_SOCKET', ''),

            'charset' \=\> env('DB\_CHARSET', 'utf8mb4'),

            'collation' \=\> env('DB\_COLLATION', 'utf8mb4\_unicode\_ci'),

            'prefix' \=\> env('DB\_PREFIX', ''),

            'prefix\_indexes' \=\> true,

            'strict' \=\> env('DB\_STRICT', true),

            'engine' \=\> env('DB\_ENGINE', 'InnoDB'),

            'options' \=\> extension\_loaded('pdo\_mysql') ? array\_filter(\[

                PDO::MYSQL\_ATTR\_SSL\_CA \=\> env('MYSQL\_ATTR\_SSL\_CA'),

            \]) : \[\],

        \],

        'pgsql' \=\> \[

            'driver' \=\> 'pgsql',

            'url' \=\> env('DATABASE\_URL'),

            'host' \=\> env('DB\_HOST', '127.0.0.1'),

            'port' \=\> env('DB\_PORT', '5432'),

            'database' \=\> env('DB\_DATABASE', 'sigc\_local'),

            'username' \=\> env('DB\_USERNAME', 'sigc\_user'),

            'password' \=\> env('DB\_PASSWORD', ''),

            'charset' \=\> env('DB\_CHARSET', 'utf8'),

            'prefix' \=\> env('DB\_PREFIX', ''),

            'prefix\_indexes' \=\> true,

            'search\_path' \=\> 'public',

            'sslmode' \=\> 'prefer',

        \],

        'sqlsrv' \=\> \[

            'driver' \=\> 'sqlsrv',

            'url' \=\> env('DATABASE\_URL'),

            'host' \=\> env('DB\_HOST', 'localhost'),

            'port' \=\> env('DB\_PORT', '1433'),

            'database' \=\> env('DB\_DATABASE', 'sigc\_local'),

            'username' \=\> env('DB\_USERNAME', 'sigc\_user'),

            'password' \=\> env('DB\_PASSWORD', ''),

            'charset' \=\> env('DB\_CHARSET', 'utf8'),

            'prefix' \=\> env('DB\_PREFIX', ''),

            'prefix\_indexes' \=\> true,

        \],

        /\*

        |--------------------------------------------------------------------------

        | SIGC Testing Database Connection

        |--------------------------------------------------------------------------

        \*/

        'testing' \=\> \[

            'driver' \=\> 'mysql',

            'host' \=\> env('DB\_HOST', '127.0.0.1'),

            'port' \=\> env('DB\_PORT', '3306'),

            'database' \=\> env('TESTING\_DATABASE', 'sigc\_testing'),

            'username' \=\> env('DB\_USERNAME', 'sigc\_user'),

            'password' \=\> env('DB\_PASSWORD', ''),

            'charset' \=\> env('DB\_CHARSET', 'utf8mb4'),

            'collation' \=\> env('DB\_COLLATION', 'utf8mb4\_unicode\_ci'),

            'prefix' \=\> env('DB\_PREFIX', ''),

            'strict' \=\> true,

            'engine' \=\> 'InnoDB',

        \],

    \],

    /\*

    |--------------------------------------------------------------------------

    | Migration Repository Table

    |--------------------------------------------------------------------------

    \*/

    'migrations' \=\> 'migrations',

    /\*

    |--------------------------------------------------------------------------

    | Redis Databases

    |--------------------------------------------------------------------------

    \*/

    'redis' \=\> \[

        'client' \=\> env('REDIS\_CLIENT', 'phpredis'),

        'options' \=\> \[

            'cluster' \=\> env('REDIS\_CLUSTER', 'redis'),

            'prefix' \=\> env('REDIS\_PREFIX', 'sigc'),

        \],

        'default' \=\> \[

            'url' \=\> env('REDIS\_URL'),

            'host' \=\> env('REDIS\_HOST', '127.0.0.1'),

            'username' \=\> env('REDIS\_USERNAME'),

            'password' \=\> env('REDIS\_PASSWORD'),

            'port' \=\> env('REDIS\_PORT', '6379'),

            'database' \=\> env('REDIS\_DB', '0'),

        \],

        'cache' \=\> \[

            'url' \=\> env('REDIS\_URL'),

            'host' \=\> env('REDIS\_HOST', '127.0.0.1'),

            'username' \=\> env('REDIS\_USERNAME'),

            'password' \=\> env('REDIS\_PASSWORD'),

            'port' \=\> env('REDIS\_PORT', '6379'),

            'database' \=\> env('REDIS\_CACHE\_DB', '1'),

        \],

    \],

\];

## ARCHIVO CONFIG/SIGC.PHP (CONFIGURACIÓN ESPECÍFICA SIGC)

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | SIGC System Configuration

    |--------------------------------------------------------------------------

    \*/

    'name' \=\> env('APP\_NAME', 'SIGC Catequesis'),

    'version' \=\> '1.0.0',

    'min\_php\_version' \=\> '8.2.0',

    'min\_mysql\_version' \=\> '8.0.0',

    /\*

    |--------------------------------------------------------------------------

    | Diócesis Configuration

    |--------------------------------------------------------------------------

    \*/

    'diocesis' \=\> \[

        'name' \=\> env('DIOCESIS\_NAME', 'Diócesis de San José'),

        'code' \=\> env('DIOCESIS\_CODE', 'DIO001'),

        'max\_parishes' \=\> env('DIOCESIS\_MAX\_PARISHES', 84),

        'report\_email' \=\> env('DIOCESIS\_REPORT\_EMAIL', 'reportes@diocesis.mx'),

    \],

    /\*

    |--------------------------------------------------------------------------

    | Multi-Tenant Configuration

    |--------------------------------------------------------------------------

    \*/

    'multi\_tenant' \=\> \[

        'enabled' \=\> true,

        'scope\_class' \=\> App\\Scopes\\ParishScope::class,

        'middleware' \=\> App\\Http\\Middleware\\VerifyParishAccess::class,

        'bypass\_roles' \=\> \['super\_admin', 'diocesan\_admin'\],

        'audit\_all\_accesses' \=\> true,

        'cache\_prefix' \=\> 'parish\_',

    \],

    /\*

    |--------------------------------------------------------------------------

    | Academic Configuration

    |--------------------------------------------------------------------------

    \*/

    'academic' \=\> \[

        'levels\_count' \=\> 10,

        'levels\_range' \=\> \[0, 9\],

        'default\_min\_attendance' \=\> 80.00,

        'min\_age\_kinder' \=\> 4,

        'min\_age\_communion' \=\> 9,

        'min\_age\_confirmation' \=\> 12,

        'allow\_late\_entry\_default' \=\> false,

        'diagnostic\_exam\_required\_default' \=\> true,

        'auto\_complete\_enrollment' \=\> true,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Compliance Thresholds

    |--------------------------------------------------------------------------

    \*/

    'compliance' \=\> \[

        'thresholds' \=\> \[

            'failed' \=\> 50.00,

            'recovery' \=\> 70.00,

            'special\_review' \=\> 90.00,

            'approved' \=\> 100.00,

        \],

        'weights' \=\> \[

            'class' \=\> 30.00,

            'mass\_ordinary' \=\> 15.00,

            'mass\_precept' \=\> 20.00,

            'mass\_festivity' \=\> 10.00,

            'holy\_hour' \=\> 10.00,

            'retreat' \=\> 15.00,

            'other' \=\> 0.00,

        \],

        'max\_recovery\_attempts' \=\> 2,

        'auto\_calculate\_on\_change' \=\> true,

        'notify\_parents\_on\_eligibility\_change' \=\> true,

        'audit\_all\_calculations' \=\> true,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Financial Configuration

    |--------------------------------------------------------------------------

    \*/

    'finance' \=\> \[

        'currency' \=\> 'MXN',

        'currency\_symbol' \=\> '$',

        'currency\_decimals' \=\> 2,

        'receipt\_folio\_pattern' \=\> '{TYPE}-{YEAR}-{SEQUENCE}',

        'max\_cash\_variance' \=\> 50.00,

        'maintenance\_amount' \=\> 10.00,

        'maintenance\_due\_day' \=\> 5,

        'expense\_approval\_threshold' \=\> 500.00,

        'transaction\_modification\_window\_days' \=\> 7,

        'audit\_all\_transactions' \=\> true,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Document Configuration

    |--------------------------------------------------------------------------

    \*/

    'documents' \=\> \[

        'default\_template\_path' \=\> resource\_path('views/documents'),

        'storage\_path' \=\> 'documents',

        'pdf\_engine' \=\> 'dompdf',

        'qr\_code\_enabled' \=\> true,

        'qr\_code\_size' \=\> 200,

        'verification\_url\_prefix' \=\> env('APP\_URL') . '/verify/document/',

        'verification\_code\_length' \=\> 32,

        'download\_expiry\_hours' \=\> 24,

        'max\_reprints\_without\_approval' \=\> 3,

        'folio\_pattern' \=\> '{TYPE}-{YEAR}-{SEQUENCE}',

        'audit\_all\_documents' \=\> true,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Communication Configuration

    |--------------------------------------------------------------------------

    \*/

    'communication' \=\> \[

        'default\_channel' \=\> 'whatsapp',

        'whatsapp\_api\_url' \=\> 'https://graph.facebook.com/v17.0/',

        'whatsapp\_api\_version' \=\> 'v17.0',

        'email\_driver' \=\> 'smtp',

        'sms\_enabled' \=\> false,

        'push\_enabled' \=\> true,

        'daily\_send\_limit' \=\> 1000,

        'monthly\_send\_limit' \=\> 30000,

        'retry\_attempts' \=\> 3,

        'quiet\_hours\_start' \=\> '21:00',

        'quiet\_hours\_end' \=\> '07:00',

        'opt\_out\_keywords' \=\> \['STOP', 'BAJA', 'UNSUBSCRIBE'\],

        'audit\_all\_communications' \=\> true,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Audit Configuration

    |--------------------------------------------------------------------------

    \*/

    'audit' \=\> \[

        'enabled' \=\> true,

        'log\_all\_actions' \=\> true,

        'log\_sensitive\_data' \=\> true,

        'encrypt\_sensitive\_data' \=\> true,

        'retention\_days\_default' \=\> 365,

        'retention\_days\_minors' \=\> 1825,

        'auto\_purge\_enabled' \=\> true,

        'auto\_purge\_schedule' \=\> '0 2 \* \* \*',

        'archive\_before\_delete' \=\> true,

        'archive\_location' \=\> 's3://audit-archives/',

        'alert\_enabled' \=\> true,

        'alert\_critical\_notification' \=\> true,

        'export\_approval\_required' \=\> true,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Security Configuration

    |--------------------------------------------------------------------------

    \*/

    'security' \=\> \[

        'bcrypt\_rounds' \=\> env('BCRYPT\_ROUNDS', 12),

        'session\_secure\_cookie' \=\> env('SESSION\_SECURE\_COOKIE', false),

        'rate\_limit\_api' \=\> env('RATE\_LIMIT\_API', 60),

        'rate\_limit\_auth' \=\> env('RATE\_LIMIT\_AUTH', 5),

        'rate\_limit\_password' \=\> env('RATE\_LIMIT\_PASSWORD', 3),

        'rate\_limit\_whatsapp' \=\> env('RATE\_LIMIT\_WHATSAPP', 100),

        'rate\_limit\_documents' \=\> env('RATE\_LIMIT\_DOCUMENTS', 20),

        'minor\_data\_protection' \=\> true,

        'parental\_consent\_required' \=\> true,

        'data\_export\_approval\_required' \=\> true,

    \],

\];

## ARCHIVO CONFIG/PERMISSIONS.PHP

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | Permission Matrix by Role

    |--------------------------------------------------------------------------

    | Format: role \=\> \[permissions\]

    | Wildcard \* means all permissions

    | Prefix :read, :create, :update, :delete for specific actions

    |--------------------------------------------------------------------------

    \*/

    'super\_admin' \=\> \[

        'parishes:\*',

        'users:\*',

        'students:\*',

        'academic:\*',

        'attendance:\*',

        'evaluations:\*',

        'compliance:\*',

        'sacraments:\*',

        'finance:\*',

        'inventory:\*',

        'documents:\*',

        'reports:\*',

        'communication:\*',

        'audit:\*',

        'settings:\*',

    \],

    'diocesan\_admin' \=\> \[

        'parishes:read',

        'users:read',

        'students:read',

        'academic:read',

        'attendance:read',

        'evaluations:read',

        'compliance:read',

        'sacraments:read',

        'finance:read',

        'inventory:read',

        'documents:read',

        'reports:\*',

        'communication:read',

        'audit:read',

    \],

    'parish\_admin' \=\> \[

        'parishes:read',

        'parishes:update',

        'users:\*',

        'students:\*',

        'academic:\*',

        'attendance:\*',

        'evaluations:\*',

        'compliance:\*',

        'sacraments:\*',

        'finance:\*',

        'inventory:\*',

        'documents:\*',

        'reports:\*',

        'communication:\*',

        'audit:read',

        'audit:logs',

        'audit:alerts',

        'audit:exports',

    \],

    'catechist' \=\> \[

        'students:read',

        'students:update',

        'academic:read',

        'attendance:read',

        'attendance:create',

        'attendance:update',

        'evaluations:read',

        'evaluations:create',

        'evaluations:update',

        'compliance:read',

        'compliance:calculate',

        'documents:level\_certificates:generate',

        'reports:attendance:read',

        'reports:compliance:read',

        'communication:templates:read',

        'communication:logs:read',

    \],

    'treasurer' \=\> \[

        'students:read',

        'finance:\*',

        'inventory:\*',

        'documents:receipts:generate',

        'documents:receipts:reprint',

        'reports:finance:\*',

        'communication:templates:read',

        'communication:bulk:create',

        'audit:exports:read',

    \],

    'parent' \=\> \[

        'students:read',

        'attendance:read',

        'evaluations:read',

        'compliance:read',

        'sacraments:read',

        'documents:read',

        'finance:transactions:read',

        'communication:preferences:read',

        'communication:preferences:update',

        'communication:opt-out',

        'audit:accesses:read',

    \],

    /\*

    |--------------------------------------------------------------------------

    | Resource Permissions

    |--------------------------------------------------------------------------

    \*/

    'resources' \=\> \[

        'parishes' \=\> \['read', 'create', 'update', 'delete'\],

        'users' \=\> \['read', 'create', 'update', 'delete'\],

        'students' \=\> \['read', 'create', 'update', 'delete', 'transfer'\],

        'academic' \=\> \['read', 'create', 'update', 'delete'\],

        'attendance' \=\> \['read', 'create', 'update', 'delete', 'sync'\],

        'evaluations' \=\> \['read', 'create', 'update', 'delete'\],

        'compliance' \=\> \['read', 'calculate', 'finalize', 'export'\],

        'sacraments' \=\> \['read', 'create', 'update', 'verify', 'certificate'\],

        'finance' \=\> \['read', 'create', 'update', 'delete', 'reports'\],

        'inventory' \=\> \['read', 'create', 'update', 'delete', 'reports'\],

        'documents' \=\> \['read', 'generate', 'reprint', 'cancel', 'verify'\],

        'reports' \=\> \['read', 'generate', 'export', 'schedule'\],

        'communication' \=\> \['read', 'send', 'templates', 'bulk', 'preferences'\],

        'audit' \=\> \['read', 'logs', 'alerts', 'exports'\],

    \],

    /\*

    |--------------------------------------------------------------------------

    | Sensitive Data Permissions

    |--------------------------------------------------------------------------

    \*/

    'sensitive\_data' \=\> \[

        'minor\_personal\_data' \=\> \['parish\_admin', 'catechist', 'parent'\],

        'minor\_documents' \=\> \['parish\_admin', 'catechist', 'parent'\],

        'financial\_data' \=\> \['parish\_admin', 'treasurer', 'super\_admin'\],

        'sacrament\_records' \=\> \['parish\_admin', 'super\_admin'\],

        'audit\_logs' \=\> \['parish\_admin', 'super\_admin'\],

        'export\_all\_data' \=\> \['super\_admin'\],

    \],

\];

## ARCHIVO CONFIG/CORS.PHP

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | Cross-Origin Resource Sharing (CORS) Configuration

    |--------------------------------------------------------------------------

    \*/

    'paths' \=\> \['api/\*', 'sanctum/csrf-cookie'\],

    'allowed\_methods' \=\> \['\*'\],

    /\*

    |--------------------------------------------------------------------------

    | Allowed Origins

    |--------------------------------------------------------------------------

    | Production: Add your actual domain

    | Development: localhost and 127.0.0.1 variants

    |--------------------------------------------------------------------------

    \*/

    'allowed\_origins' \=\> \[

        'http://localhost',

        'http://localhost:8000',

        'http://127.0.0.1',

        'http://127.0.0.1:8000',

        'https://staging.sigc.parroquia.mx',

        'https://sigc.parroquia.mx',

    \],

    'allowed\_origins\_patterns' \=\> \[\],

    'allowed\_headers' \=\> \['\*'\],

    'exposed\_headers' \=\> \[

        'X-RateLimit-Limit',

        'X-RateLimit-Remaining',

        'X-RateLimit-Reset',

    \],

    'max\_age' \=\> 0,

    'supports\_credentials' \=\> true,

\];

## ARCHIVO CONFIG/SANCTUM.PHP

\<?php

return \[

    /\*

    |--------------------------------------------------------------------------

    | Stateful Domains

    |--------------------------------------------------------------------------

    \*/

    'stateful' \=\> explode(',', env('SANCTUM\_STATEFUL\_DOMAINS', sprintf(

        '%s%s',

        'localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,::1',

        env('APP\_URL') ? ',' . parse\_url(env('APP\_URL'), PHP\_URL\_HOST) : ''

    ))),

    /\*

    |--------------------------------------------------------------------------

    | Sanctum Guard

    |--------------------------------------------------------------------------

    \*/

    'guard' \=\> \['web'\],

    /\*

    |--------------------------------------------------------------------------

    | Expiration Minutes

    |--------------------------------------------------------------------------

    \*/

    'expiration' \=\> 1440,

    /\*

    |--------------------------------------------------------------------------

    | Token Prefix

    |--------------------------------------------------------------------------

    \*/

    'prefix' \=\> 'personal-access-token',

    /\*

    |--------------------------------------------------------------------------

    | Token Middleware

    |--------------------------------------------------------------------------

    \*/

    'middleware' \=\> \[

        'authenticate\_session' \=\> Laravel\\Sanctum\\Http\\Middleware\\AuthenticateSession::class,

        'encrypt\_cookies' \=\> App\\Http\\Middleware\\EncryptCookies::class,

        'verify\_csrf\_token' \=\> App\\Http\\Middleware\\VerifyCsrfToken::class,

    \],

\];

## ARCHIVO CONFIG/LOGGING.PHP

\<?php

use Monolog\\Handler\\NullHandler;

use Monolog\\Handler\\StreamHandler;

use Monolog\\Handler\\SyslogUdpHandler;

use Monolog\\Processor\\PsrLogMessageProcessor;

return \[

    /\*

    |--------------------------------------------------------------------------

    | Default Log Channel

    |--------------------------------------------------------------------------

    \*/

    'default' \=\> env('LOG\_CHANNEL', 'stack'),

    /\*

    |--------------------------------------------------------------------------

    | Deprecations Log Channel

    |--------------------------------------------------------------------------

    \*/

    'deprecations' \=\> \[

        'channel' \=\> env('LOG\_DEPRECATIONS\_CHANNEL', 'null'),

        'trace' \=\> false,

    \],

    /\*

    |--------------------------------------------------------------------------

    | Log Channels

    |--------------------------------------------------------------------------

    \*/

    'channels' \=\> \[

        'stack' \=\> \[

            'driver' \=\> 'stack',

            'channels' \=\> \['single'\],

            'ignore\_exceptions' \=\> false,

        \],

        'single' \=\> \[

            'driver' \=\> 'single',

            'path' \=\> storage\_path('logs/laravel.log'),

            'level' \=\> env('LOG\_LEVEL', 'debug'),

            'replace\_placeholders' \=\> true,

        \],

        'daily' \=\> \[

            'driver' \=\> 'daily',

            'path' \=\> storage\_path('logs/laravel.log'),

            'level' \=\> env('LOG\_LEVEL', 'debug'),

            'days' \=\> env('LOG\_DAILY\_DAYS', 30),

            'replace\_placeholders' \=\> true,

        \],

        'stderr' \=\> \[

            'driver' \=\> 'monolog',

            'level' \=\> env('LOG\_LEVEL', 'debug'),

            'handler' \=\> StreamHandler::class,

            'formatter' \=\> env('LOG\_STDERR\_FORMATTER'),

            'with' \=\> \[

                'stream' \=\> 'php://stderr',

            \],

            'processors' \=\> \[PsrLogMessageProcessor::class\],

        \],

        'syslog' \=\> \[

            'driver' \=\> 'syslog',

            'level' \=\> env('LOG\_LEVEL', 'debug'),

            'facility' \=\> LOG\_USER,

            'replace\_placeholders' \=\> true,

        \],

        'errorlog' \=\> \[

            'driver' \=\> 'errorlog',

            'level' \=\> env('LOG\_LEVEL', 'debug'),

            'replace\_placeholders' \=\> true,

        \],

        'null' \=\> \[

            'driver' \=\> 'monolog',

            'handler' \=\> NullHandler::class,

        \],

        'emergency' \=\> \[

            'path' \=\> storage\_path('logs/laravel.log'),

        \],

        /\*

        |--------------------------------------------------------------------------

        | SIGC Audit Log Channel

        |--------------------------------------------------------------------------

        \*/

        'audit' \=\> \[

            'driver' \=\> 'daily',

            'path' \=\> storage\_path('logs/audit.log'),

            'level' \=\> 'info',

            'days' \=\> 365,

            'replace\_placeholders' \=\> true,

        \],

        /\*

        |--------------------------------------------------------------------------

        | SIGC Communication Log Channel

        |--------------------------------------------------------------------------

        \*/

        'communication' \=\> \[

            'driver' \=\> 'daily',

            'path' \=\> storage\_path('logs/communication.log'),

            'level' \=\> 'info',

            'days' \=\> 90,

            'replace\_placeholders' \=\> true,

        \],

    \],

\];

## COMANDOS DE CONFIGURACIÓN

\# Limpiar caché de configuración

php artisan config:clear

\# Cachear configuración para producción

php artisan config:cache

\# Verificar configuración actual

php artisan config:show sigc

\# Listar todas las configuraciones

php artisan config:list

\# Validar configuración SIGC

php artisan sigc:validate-config

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de archivos de configuración para proyecto SIGC describiendo todas las configuraciones de Laravel incluyendo app, auth, cache, database, filesystems, logging, mail, queue, sanctum, session, view, cors, y configuraciones específicas SIGC para académico, cumplimiento, finanzas, documentos, comunicación, auditoría, seguridad y permisos por rol.  

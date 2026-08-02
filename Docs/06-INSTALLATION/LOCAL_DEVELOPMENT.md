## LOCAL\_DEVELOPMENT.md \- DESARROLLO LOCAL \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe la configuración completa del entorno de desarrollo local para el Sistema Integral de Gestión Catequística SIGC. Incluye instalación de herramientas, configuración de IDE, servicios locales requeridos, workflows de desarrollo, debugging, y mejores prácticas para desarrollo eficiente. Sirve como referencia para nuevos desarrolladores que se incorporan al proyecto y para equipos que necesitan estandarizar sus entornos de desarrollo.

## REQUISITOS DE SISTEMA PARA DESARROLLO

El equipo de desarrollo debe contar con procesador de 4 núcleos mínimo (8 núcleos recomendado para múltiples servicios), memoria RAM de 8 GB mínimo (16 GB recomendado para Docker y múltiples servicios), almacenamiento SSD de 50 GB mínimo para proyecto y dependencias, sistema operativo Windows 10/11, macOS 12+, o Ubuntu 22.04+, y conexión a internet estable para descarga de dependencias y actualizaciones.

## INSTALACIÓN DE HERRAMIENTAS BASE

### PHP y Extensiones

Instalar PHP 8.2 mediante paquete oficial del sistema operativo. En Ubuntu ejecutar sudo apt install php8.2 php8.2-cli php8.2-common php8.2-mysql php8.2-zip php8.2-gd php8.2-mbstring php8.2-curl php8.2-xml php8.2-bcmath php8.2-json php8.2-xdebug \-y. En macOS usar Homebrew ejecutando brew install php@8.2. En Windows descargar instalador de windows.php.net o usar WSL2 con Ubuntu. Verificar instalación ejecutando php \-v que debe mostrar PHP 8.2.x. Configurar php.ini habilitando extensiones requeridas quitando punto y coma de líneas extension=mysqli, extension=pdo\_mysql, extension=mbstring, extension=xml, extension=curl, extension=bcmath, extension=gd, extension=zip. Configurar memoria mínima de 512MB con memory\_limit \= 512M. Configurar timezone con date.timezone \= America/Mexico\_City.

### Composer

Instalar Composer 2.x siguiendo documentación oficial de getcomposer.org. En Linux/macOS ejecutar curl \-sS [https://getcomposer.org/installer](https://getcomposer.org/installer) | php seguido de sudo mv composer.phar /usr/local/bin/composer. En Windows descargar Composer-Setup.exe del sitio oficial. Verificar instalación ejecutando composer \-v que debe mostrar Composer 2.x. Configurar autenticación para paquetes privados si es necesario con composer config \-g github-oauth.github.com TOKEN. Configurar repositorios adicionales si se usan paquetes personalizados.

### Node.js y NPM

Instalar Node.js 18.x LTS desde nodejs.org o mediante gestor de versiones. En Linux usar curl \-fsSL [https://deb.nodesource.com/setup\_18.x](https://deb.nodesource.com/setup_18.x) | sudo \-E bash \- seguido de sudo apt install \-y nodejs. En macOS usar brew install node@18. En Windows usar instalador oficial. Verificar instalación ejecutando node \-v que debe mostrar v18.x.x y npm \-v que debe mostrar 9.x.x o superior. Configurar npm para usar registry oficial o espejo local si hay restricciones de red. Instalar dependencias globales útiles como npm install \-g npm-check-updates para actualizar dependencias.

### Git

Instalar Git desde git-scm.com o mediante paquete del sistema. En Linux ejecutar sudo apt install git \-y. En macOS usar brew install git. En Windows descargar Git for Windows. Configurar usuario global ejecutando git config \--global user.name "Tu Nombre" y git config \--global user.email "[tu@email.com](mailto:tu@email.com)". Configurar editor preferido con git config \--global core.editor "code \--wait" para VS Code. Generar clave SSH para GitHub ejecutando ssh-keygen \-t ed25519 \-C "[tu@email.com](mailto:tu@email.com)" y agregando clave pública a cuenta de GitHub.

## INSTALACIÓN DE SERVICIOS LOCALES

### MySQL

Instalar MySQL 8.0 o MariaDB 10.6+ según preferencia. En Ubuntu ejecutar sudo apt install mysql-server \-y. En macOS usar brew install mysql. En Windows descargar instalador oficial de mysql.com. Durante instalación configurar contraseña de root segura y habilitar autenticación por socket para desarrollo local. Crear base de datos de desarrollo ejecutando CREATE DATABASE sigc\_local CHARACTER SET utf8mb4 COLLATE utf8mb4\_unicode\_ci. Crear usuario de desarrollo ejecutando CREATE USER sigc\_dev@localhost IDENTIFIED BY password123. Asignar permisos ejecutando GRANT ALL PRIVILEGES ON sigc\_local.\* TO sigc\_dev@localhost. Verificar conexión ejecutando mysql \-u sigc\_dev \-p sigc\_local.

### Redis

Instalar Redis 6.0+ para caché y colas en desarrollo. En Ubuntu ejecutar sudo apt install redis-server \-y. En macOS usar brew install redis. En Windows usar WSL2 o Docker. Configurar Redis para desarrollo editando /etc/redis/redis.conf estableciendo bind 127.0.0.1, protected-mode yes, y requirepass null para desarrollo (solo localhost). Iniciar servicio ejecutando sudo systemctl start redis y habilitar inicio automático con sudo systemctl enable redis. Verificar instalación ejecutando redis-cli ping que debe retornar PONG.

### Xdebug

Instalar Xdebug 3.x para debugging y profiling en desarrollo. En Ubuntu ejecutar sudo apt install php8.2-xdebug \-y. En macOS usar brew install [php@8.2-xdebug](mailto:php@8.2-xdebug). En Windows descargar dll de xdebug.org. Configurar Xdebug creando archivo /etc/php/8.2/mods-available/xdebug.ini con contenido zend\_extension=xdebug.so, xdebug.mode=debug, xdebug.start\_with\_request=yes, xdebug.client\_host=127.0.0.1, xdebug.client\_port=9003, xdebug.log=/var/log/xdebug.log. Habilitar extensión ejecutando sudo phpenmod xdebug. Reiniciar PHP-FPM o Apache. Verificar instalación creando archivo PHP con phpinfo() y buscando sección Xdebug.

## CONFIGURACIÓN DE PROYECTO LOCAL

### Clonado de Repositorio

Crear directorio para proyectos ejecutando mkdir \-p \~/Projects y navegar con cd \~/Projects. Clonar repositorio ejecutando git clone [git@github.com](mailto:git@github.com):tu-usuario/sigc.git. Navegar al directorio del proyecto con cd sigc. Verificar ramas disponibles ejecutando git branch \-a. Crear rama de desarrollo personal ejecutando git checkout \-b feature/tu-nombre-desarrollo.

### Instalación de Dependencias

Instalar dependencias de PHP ejecutando composer install para desarrollo incluyendo dependencias de testing y debugging. Verificar que archivo composer.json tiene require-dev con paquetes de testing. Instalar dependencias de frontend ejecutando npm install para instalar paquetes de Node.js. Verificar que package.json tiene scripts de build y dev configurados. Generar clave de aplicación ejecutando php artisan key:generate para encriptación de datos. Copiar archivo de entorno ejecutando cp .env.example .env.

### Configuración de Variables de Entorno

Editar archivo .env configurando APP\_ENV=local para modo desarrollo. Configurar APP\_DEBUG=true para mostrar errores detallados. Configurar APP\_URL=[http://localhost:8000](http://localhost:8000) para URL local. Configurar DB\_CONNECTION=mysql, DB\_HOST=127.0.0.1, DB\_PORT=3306, DB\_DATABASE=sigc\_local, DB\_USERNAME=sigc\_dev, DB\_PASSWORD=password123. Configurar CACHE\_DRIVER=file para simplicidad en desarrollo. Configurar SESSION\_DRIVER=file para sesiones locales. Configurar QUEUE\_CONNECTION=sync para procesamiento síncrono sin Redis en desarrollo básico. Configurar MAIL\_MAILER=log para que emails se guarden en logs en lugar de enviarse. Configurar LOG\_CHANNEL=single para logs en archivo único. Dejar SENTRY\_LARAVEL\_DSN=vacío para no enviar errores de desarrollo a Sentry.

### Ejecución de Migraciones

Ejecutar migraciones creando esquema de base de datos con php artisan migrate. Verificar que todas las tablas se crearon ejecutando mysql \-u sigc\_dev \-p sigc\_local \-e "SHOW TABLES". Ejecutar seeders poblando datos iniciales con php artisan db:seed. Verificar datos seed ejecutando consultas SELECT en tablas principales. Para reinicio completo ejecutar php artisan migrate:fresh \--seed que elimina todas las tablas, recrea esquema y pobla datos.

### Compilación de Assets

Compilar assets de frontend ejecutando npm run build para producción local. Para desarrollo con hot reload ejecutar npm run dev que inicia Vite con recarga automática. Verificar que archivos CSS y JS se generan en directorio public/build. Configurar VITE\_APP\_URL en .env apuntando a URL local de Vite para desarrollo.

## SERVIDOR DE DESARROLLO

### PHP Built-in Server

Iniciar servidor de desarrollo ejecutando php artisan serve que inicia en [http://localhost:8000](http://localhost:8000). Para cambiar puerto ejecutar php artisan serve \--port=8080. Para permitir acceso desde otras máquinas ejecutar php artisan serve \--host=0.0.0.0. El servidor se ejecuta en primer plano y debe mantenerse abierto durante desarrollo. Detener servidor con Ctrl+C en terminal.

### Laravel Valet (macOS)

Instalar Valet ejecutando composer global require laravel/valet seguido de valet install. Configurar dominio ejecutando valet domain test. Vincular proyecto ejecutando valet link sigc. Acceder en [http://sigc.test](http://sigc.test). Valet ejecuta Nginx en background sin configuración manual. Comandos útiles incluyen valet park para vincular todo el directorio, valet unlink para desvincular, valet stop para detener.

### Docker Development

Crear archivo docker-compose.yml en raíz del proyecto configurando servicios app, web, db, redis. Servicio app usa imagen php:8.2-fpm con extensiones instaladas. Servicio web usa nginx:alpine con configuración para Laravel. Servicio db usa mysql:8.0 con volumen persistente. Servicio redis usa redis:alpine. Ejecutar docker-compose up \-d para iniciar todos los servicios. Acceder en [http://localhost](http://localhost). Usar docker-compose exec app php artisan para comandos de Laravel dentro de contenedor.

## CONFIGURACIÓN DE IDE

### Visual Studio Code

Instalar extensiones recomendadas incluyendo PHP Intelephense para autocompletado PHP, Laravel Blade Snippets para templates Blade, Laravel Artisan para comandos desde IDE, MySQL para conexión a base de datos, GitLens para integración Git, ESLint para JavaScript, Prettier para formateo de código, y Docker para gestión de contenedores. Configurar settings.json con php.validate.enable true, editor.formatOnSave true, files.exclude para ocultar vendor y node\_modules. Configurar debugger creando archivo .vscode/launch.json con configuración para Xdebug con port 9003 y pathMappings para mapear rutas locales a servidor.

### PhpStorm

Configurar interpreter de PHP en Settings/PHP apuntando a PHP 8.2 local. Configurar Laravel plugin instalando desde marketplace. Configurar database connection en Database panel con credenciales locales. Configurar Xdebug en Settings/PHP/Debug con port 9003 y path mappings. Configurar Laravel Artisan en Settings/Laravel para ejecución de comandos desde IDE. Configurar code style en Settings/Editor/Code Style/PHP siguiendo PSR-12. Configurar file watchers para compilación automática de assets cuando cambian archivos.

### Terminal y Shell

Usar terminal con soporte para múltiples pestañas como iTerm2 en macOS, Windows Terminal en Windows, o Tilix en Linux. Configurar shell con Zsh y Oh My Zsh para autocompletado y temas. Instalar plugins útiles como zsh-autosuggestions, zsh-syntax-highlighting, y git plugin. Configurar aliases útiles como alias a=php artisan, alias art=php artisan, alias composer=c, alias npm=n. Configurar prompt para mostrar rama de Git actual y estado de directorio.

## WORKFLOWS DE DESARROLLO

### Workflow para Nueva Funcionalidad

Crear rama Git desde main ejecutando git checkout main seguido de git pull origin main y git checkout \-b feature/nombre-funcionalidad. Crear migración si hay cambios de base de datos ejecutando php artisan make:migration create\_nombre\_tabla. Editar migración definiendo columnas y ejecutar php artisan migrate. Crear modelo ejecutando php artisan make:model Nombre \--migration si no se creó con migración. Crear controlador ejecutando php artisan make:controller NombreController \--resource. Crear requests de validación ejecutando php artisan make:request NombreRequest. Crear vistas o componentes Livewire según necesidad. Escribir tests ejecutando php artisan make:test NombreTest. Ejecutar tests con php artisan test verificando que pasan. Commit cambios con mensaje descriptivo siguiendo convenciones del proyecto. Push a rama remota ejecutando git push origin feature/nombre-funcionalidad. Crear Pull Request en GitHub para code review.

### Workflow para Bug Fix

Reproducir bug en ambiente local verificando que existe. Crear rama Git ejecutando git checkout \-b fix/descripcion-bug. Identificar causa raíz revisando logs y código relevante. Crear test que falla reproduciendo el bug. Implementar fix corrigiendo código. Ejecutar test verificando que ahora pasa. Ejecutar suite completa de tests verificando que no hay regresiones. Commit cambios con mensaje que referencia issue o bug tracker. Push y crear Pull Request para review.

### Workflow para Code Review

Revisar Pull Request de otro desarrollador en GitHub. Verificar que tests pasan en CI/CD. Revisar cambios de código línea por línea comentando problemas o sugerencias. Verificar que sigue estándares de código del proyecto. Verificar que no hay código hardcodeado o credenciales expuestas. Aprobar PR cuando todos los comentarios están resueltos. Merge a main después de aprobación requerida.

## DEBUGGING

### Xdebug Configuration

Configurar Xdebug en php.ini con xdebug.mode=debug, xdebug.start\_with\_request=yes, xdebug.client\_host=127.0.0.1, xdebug.client\_port=9003, xdebug.log=/var/log/xdebug.log. Configurar IDE para escuchar en port 9003\. Colocar breakpoint en código haciendo click en margen izquierdo del editor. Iniciar sesión de debug en IDE. Ejecutar código en navegador que activa el breakpoint. IDE pausa ejecución en breakpoint mostrando variables y stack trace. Usar step over, step into, step out para navegar por código. Inspeccionar variables en panel de variables del IDE. Evaluar expresiones en consola de debug.

### Laravel Debugging

Usar dd() para dump and die mostrando variables y deteniendo ejecución. Usar dump() para mostrar variables sin detener ejecución. Usar Log::info(), Log::debug(), Log::error() para logging estructurado. Revisar logs en storage/logs/laravel.log. Usar Laravel Telescope en desarrollo instalando composer require laravel/telescope y php artisan telescope:install. Acceder a Telescope en [http://localhost:8000/telescope](http://localhost:8000/telescope) para ver requests, queries, logs, mails. Usar Laravel Debugbar instalando composer require barryvdh/laravel-debugbar para toolbar de debug en navegador mostrando queries, rutas, views, y más.

### Database Debugging

Usar DB::listen() en AppServiceProvider para loggear todas las queries ejecutadas. Habilitar query log ejecutando DB::enableQueryLog() y ver con DB::getQueryLog(). Usar explain en MySQL para analizar rendimiento de queries. Usar Laravel Query Logger package para logging automático de queries. Revisar slow query log de MySQL configurando long\_query\_time \= 1 en my.cnf.

## TESTING LOCAL

### Ejecución de Tests

Ejecutar todos los tests con php artisan test. Ejecutar tests específicos con php artisan test \--filter NombreTest. Ejecutar tests de un módulo con php artisan test tests/Feature/Modules/Students. Ejecutar tests con coverage con php artisan test \--coverage. Ver reports de coverage en storage/logs/coverage. Ejecutar tests en paralelo con php artisan test \--parallel para mayor velocidad.

### Base de Datos de Testing

Configurar base de datos de testing en .env.testing con DB\_DATABASE=sigc\_testing. Laravel usa transacciones para aislar tests y rollback después de cada test. Usar RefreshDatabase trait en tests para migrar base de datos antes de tests. Usar DatabaseMigrations trait para migraciones sin transacciones si se requiere. Seed datos de prueba usando WithTestingSeeder trait o llamando $this-\>seed() en tests.

### Factories y Seeders de Testing

Crear factories ejecutando php artisan make:factory StudentFactory. Definir datos fake en factory usando Faker library. Usar factories en tests con Student::factory()-\>create() o Student::factory()-\>count(10)-\>create(). Crear seeders de testing ejecutando php artisan make:seeder TestingSeeder. Poblar datos específicos para testing en TestingSeeder.

## MEJORES PRÁCTICAS DE DESARROLLO

### Código y Estándares

Seguir PSR-12 para estilo de código PHP usando Laravel Pint con php artisan pint. Usar tipos estrictos declarando declare(strict\_types=1) al inicio de archivos PHP. Usar type hints en parámetros y return types de métodos. Usar PHPDoc para documentación de clases y métodos complejos. Nombrar variables y métodos descriptivamente en inglés o español consistente. Mantener métodos cortos con una sola responsabilidad. Usar early return para reducir anidación.

### Git y Versionado

Hacer commits pequeños y frecuentes con mensajes descriptivos. Seguir convenciones de mensajes de commit como feat:, fix:, docs:, style:, refactor:, test:, chore:. No commitear archivos generados como vendor, node\_modules, storage, bootstrap/cache. No commitear .env con credenciales reales. Usar .gitignore correctamente configurado. Crear ramas feature por funcionalidad no trabajar directo en main. Hacer pull de main frecuentemente para evitar conflictos grandes. Resolver conflictos de merge cuidadosamente verificando funcionalidad después.

### Seguridad en Desarrollo

Nunca commitear credenciales reales en código o .env. Usar .env.example con valores placeholder. Rotar credenciales si accidentalmente se commitean. Usar HTTPS incluso en desarrollo si es posible. Validar todos los inputs aunque sea desarrollo. No deshabilitar validaciones o seguridad para conveniencia. Usar contraseñas fuertes incluso en desarrollo.

### Performance en Desarrollo

Usar cache de configuración en desarrollo con php artisan config:cache para tests de performance. Deshabilitar Xdebug cuando no se usa para debugging porque ralentiza. Usar Redis para caché y colas incluso en desarrollo para detectar problemas temprano. Profilar queries lentas con Telescope o Debugbar. Usar eager loading para prevenir problemas N+1.

## SOLUCIÓN DE PROBLEMAS COMUNES

### Error de Migración Fallida

Verificar que base de datos existe y credenciales en .env son correctas. Ejecutar php artisan migrate:status para ver estado de migraciones. Si hay migración fallida ejecutar php artisan migrate:rollback y corregir migración. Si hay conflicto de migraciones ejecutar php artisan migrate:reset seguido de php artisan migrate.

### Error de Composer

Si hay error de memoria ejecutar COMPOSER\_MEMORY\_LIMIT=-1 composer install. Si hay conflicto de dependencias ejecutar composer update en lugar de install. Si hay error de autoloader ejecutar composer dump-autoload. Si hay packages corruptos ejecutar composer clear-cache seguido de composer install.

### Error de NPM

Si hay error de node-sass o dependencias nativas ejecutar npm install \--legacy-peer-deps. Si hay error de cache ejecutar npm cache clean \--force seguido de npm install. Si hay error de versión de Node verificar que es 18.x con node \-v.

### Error de Servidor

Si php artisan serve no inicia verificar que puerto 8000 no está en uso con lsof \-i:8000. Matar proceso ocupando puerto con kill \-9 PID. Si hay error de permisos verificar que storage y bootstrap/cache tienen permisos de escritura. Si hay error de extensión PHP verificar que está habilitada en php.ini con php \-m.

### Error de Xdebug

Si Xdebug no conecta verificar que port 9003 está abierto con netstat \-an | grep 9003\. Verificar que xdebug.ini está cargado con php \-m | grep xdebug. Verificar que client\_host en xdebug.ini coincide con IP de IDE. Revisar log de Xdebug en /var/log/xdebug.log para errores de conexión.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de guía de desarrollo local para proyecto SIGC describiendo instalación de herramientas, configuración de servicios locales, workflows de desarrollo, debugging, testing y mejores prácticas para Laravel 11 con MySQL 8.0 y Redis en entornos Windows, macOS y Linux.  

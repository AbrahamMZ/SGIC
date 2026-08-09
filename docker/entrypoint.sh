#!/usr/bin/env bash
set -e

cd /var/www/html

echo "==> SGIC entrypoint iniciado (APP_ENV=${APP_ENV:-production})"

# Crear .env desde variables de entorno del contenedor si no existe.
# Laravel lee las variables de entorno directamente, pero los comandos
# como config:cache necesitan persistirlas; el .env se genera mínimo.
if [ ! -f .env ] && [ -n "$APP_KEY" ]; then
    echo "==> No existe .env; se usarán las variables de entorno del contenedor"
fi

# Esperar a la base de datos (solo si es MySQL/MariaDB)
# Nota: DB_CONNECTION/DB_HOST se resuelven priorizando las variables de entorno
# del contenedor (docker-compose environment) sobre el archivo .env montado.
if [ "${DB_CONNECTION:-}" = "mysql" ] || [ "${DB_CONNECTION:-}" = "mariadb" ]; then
    if [ "${DB_WAIT:-true}" = "true" ]; then
        echo "==> Esperando a la base de datos en ${DB_HOST:-db}:${DB_PORT:-3306}..."
        retries=0
        until php -r "exit(@fsockopen(getenv('DB_HOST') ?: 'db', (int)(getenv('DB_PORT') ?: 3306)) ? 0 : 1);"; do
            retries=$((retries+1))
            if [ "$retries" -ge 30 ]; then
                echo "==> ERROR: la base de datos no respondió después de 30 intentos"
                exit 1
            fi
            sleep 2
        done
        echo "==> Base de datos disponible"
    fi
fi

# Permisos de escritura (por si el bind mount los alteró)
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
fi

# Migraciones opcionales al arrancar: MIGRATE=true
if [ "${MIGRATE:-false}" = "true" ]; then
    echo "==> Ejecutando migraciones..."
    php artisan migrate --force --no-interaction
fi

# Cacheo en producción (en local conviene no cachear config/rutas)
if [ "${APP_ENV:-local}" = "production" ]; then
    echo "==> Cacheando configuración, rutas y vistas..."
    php artisan config:cache --quiet || true
    php artisan route:cache --quiet || true
    php artisan view:cache --quiet || true
    php artisan event:cache --quiet || true
fi

echo "==> Arrancando servicios: $*"
exec "$@"

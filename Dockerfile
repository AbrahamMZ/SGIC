# syntax=docker/dockerfile:1

# ==========================================================================
# SGIC - Sistema Integral de Gestión Catequística
# Multi-stage build: Composer (PHP deps) + PNPM (assets) + PHP-FPM runtime
# ==========================================================================

ARG PHP_VERSION=8.3
ARG NODE_VERSION=24

# --------------------------------------------------------------------------
# Stage 1: Dependencias PHP con Composer
# --------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

ARG INSTALL_DEV=false
RUN if [ "$INSTALL_DEV" = "true" ]; then \
        composer install --no-interaction --no-progress --prefer-dist --no-scripts; \
    else \
        composer install --no-interaction --no-progress --prefer-dist --no-dev --no-scripts --optimize-autoloader; \
    fi

# Copiar el resto del código para generar el autoloader completo
COPY . .
RUN composer dump-autoload --optimize

# --------------------------------------------------------------------------
# Stage 2: Assets frontend con PNPM + Vite
# --------------------------------------------------------------------------
FROM node:${NODE_VERSION}-alpine AS frontend

ENV PNPM_HOME=/pnpm
ENV PATH=$PNPM_HOME:$PATH
RUN corepack enable

WORKDIR /app

# Cache de dependencias primero
COPY package.json pnpm-lock.yaml* ./
RUN pnpm install --frozen-lockfile || pnpm install

# Copiar fuentes necesarias para el build (Tailwind 4 via @tailwindcss/vite: no requiere postcss.config)
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN pnpm run build

# --------------------------------------------------------------------------
# Stage 3: Runtime PHP-FPM (app)
# --------------------------------------------------------------------------
FROM php:${PHP_VERSION}-fpm-alpine AS app

LABEL org.opencontainers.image.title="SGIC" \
      org.opencontainers.image.description="Sistema Integral de Gestión Catequística"

# Dependencias del sistema y extensiones PHP requeridas por el proyecto
RUN apk add --no-cache \
        bash \
        curl \
        icu-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        oniguruma-dev \
        supervisor \
        mysql-client \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        intl \
        bcmath \
        gd \
        zip \
        pcntl \
        opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps \
    && rm -rf /var/cache/apk/* /tmp/pear

# Configuración PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-sgic.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# Composer (para comandos artisan/dentro del contenedor si se requiere)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Código de la aplicación
COPY --chown=www-data:www-data . .

# Dependencias y assets desde stages anteriores
COPY --from=vendor --chown=www-data:www-data /app/vendor ./vendor
COPY --from=frontend --chown=www-data:www-data /app/public/build ./public/build

# Supervisor y entrypoint
COPY docker/supervisor/supervisord.conf /etc/supervisor/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/sgic-entrypoint
RUN chmod +x /usr/local/bin/sgic-entrypoint \
    && mkdir -p storage/framework/{sessions,views,cache/data} \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rw storage bootstrap/cache

USER www-data

EXPOSE 9000

ENTRYPOINT ["sgic-entrypoint"]
CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf"]

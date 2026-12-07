FROM mcr.microsoft.com/devcontainers/php:8.4-bookworm

USER root
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends libicu-dev libzip-dev libsqlite3-dev unzip libpng-dev libjpeg62-turbo-dev libfreetype6-dev libwebp-dev; \
    if ! php -r "exit(extension_loaded('gd') ? 0 : 1);"; then \
        docker-php-ext-configure gd --with-jpeg --with-freetype --with-webp; \
        docker-php-ext-install -j"$(nproc)" gd; \
    fi; \
    for extension in bcmath intl pdo_mysql pdo_sqlite zip pcntl posix exif; do \
        if ! php -r "exit(extension_loaded('$extension') ? 0 : 1);"; then \
            docker-php-ext-install -j"$(nproc)" "$extension"; \
        fi; \
    done; \
    if ! php -r "exit(extension_loaded('redis') ? 0 : 1);"; then \
        pecl install redis; \
        docker-php-ext-enable redis; \
    fi; \
    rm -rf /var/lib/apt/lists/*

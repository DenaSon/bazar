FROM mcr.microsoft.com/devcontainers/php:8.4-bookworm

USER root
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends libicu-dev libzip-dev libsqlite3-dev unzip; \
    for extension in bcmath intl pdo_mysql pdo_sqlite zip pcntl; do \
        if ! php -r "exit(extension_loaded('$extension') ? 0 : 1);"; then \
            docker-php-ext-install -j"$(nproc)" "$extension"; \
        fi; \
    done; \
    rm -rf /var/lib/apt/lists/*

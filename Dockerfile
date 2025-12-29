# Estágio 1: Instalar dependências
FROM composer:2.5 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./

# Instala dependências. Preferir 'dist' é mais rápido para builds.
RUN composer install --no-interaction --no-scripts --prefer-dist --ignore-platform-reqs

# Estágio 2: Imagem final da aplicação
FROM php:8.2-fpm-alpine

WORKDIR /var/www

# Instala as extensões PHP necessárias para Laravel com Postgres
# 'build-base' é necessário para compilar as extensões
RUN apk add --no-cache $PHPIZE_DEPS \
    postgresql-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && apk del $PHPIZE_DEPS

# Copia as dependências já instaladas do estágio anterior
COPY --from=vendor /app/vendor /var/www/vendor

# Copia o código da aplicação
COPY . .

# Expõe a porta 8000, que será usada pelo 'artisan serve'
EXPOSE 8000

# O comando para iniciar o servidor é definido no docker-compose.yml
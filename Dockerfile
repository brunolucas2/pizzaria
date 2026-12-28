
FROM php:8.5-apache

# Dependências e extensão PostgreSQL
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Diretório do projeto
WORKDIR /var/www/html

# Copia os arquivos
COPY . .

# Instala dependências
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Configura o Apache para utilizar a porta 10000
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf

# Bloqueia acesso público aos arquivos internos
RUN printf '%s\n' \
    '<Directory /var/www/html>' \
    '    Require all denied' \
    '</Directory>' \
    '<Directory /var/www/html/api>' \
    '    Require all granted' \
    '    Options -Indexes' \
    '</Directory>' \
    > /etc/apache2/conf-available/api-only.conf \
    && a2enconf api-only

EXPOSE 10000

CMD ["apache2-foreground"]

# Imagen de la aplicación: PHP 8.4 + Apache + CodeIgniter 4.
# La documentación está en README.md, sección "Docker".
FROM php:8.4.27-apache

# Extensiones que exige CodeIgniter 4 (intl y mbstring),
# el driver de MySQL (mysqli) y la caché de opcodes (opcache).
RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libonig-dev \
    && docker-php-ext-install intl mbstring mysqli opcache \
    && rm -rf /var/lib/apt/lists/*

# Configuración de PHP para producción (sin mostrar errores en pantalla).
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo "date.timezone=America/Lima" > "$PHP_INI_DIR/conf.d/timezone.ini"

# mod_rewrite: necesario para las URL limpias de public/.htaccess.
# El DocumentRoot apunta a public/ para no exponer app/, system/ ni writable/.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN a2enmod rewrite \
    && sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# Código de la aplicación. CodeIgniter 4 trae sus dependencias en
# system/ThirdParty, así que no hace falta ejecutar Composer.
WORKDIR /var/www/html
COPY app/ app/
COPY public/ public/
COPY system/ system/
COPY spark preload.php ./

# Apache corre como www-data y solo necesita escribir en writable/
# (logs, caché y sesiones).
COPY --chown=www-data:www-data writable/ writable/

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD curl -fsS http://localhost/login > /dev/null || exit 1

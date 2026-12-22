FROM php:8.3-apache-bookworm

RUN docker-php-ext-install pdo_mysql \
    && php -r 'foreach (["pdo_mysql", "mbstring", "curl", "session", "fileinfo"] as $extension) { if (!extension_loaded($extension)) exit(1); }' \
    && sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' '<Directory /var/www/html/public>' '    Options -Indexes' '    AllowOverride None' '    Require all granted' '    DirectoryIndex index.php' '</Directory>' > /etc/apache2/conf-available/ccjnkr.conf \
    && a2enconf ccjnkr

WORKDIR /var/www/html
COPY app/ app/
COPY public/ public/
COPY database/ database/
COPY scripts/ scripts/
COPY config.example.php .

ENV CCJNKR_SESSION_DRIVER=database \
    CCJNKR_FORCE_HTTPS=1 \
    CCJNKR_TRUST_VERCEL_PROXY=1 \
    CCJNKR_NOTIFICATION_TRANSPORT=resend

EXPOSE 80
CMD ["apache2-foreground"]

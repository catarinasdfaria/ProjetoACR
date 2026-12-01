#!/bin/sh
set -e

# O Render indica a porta através da variável PORT
PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:clear
php artisan migrate --force

# Dados de exemplo só no primeiro deploy: defina RUN_SEED=true no Render e depois remova
if [ "${RUN_SEED}" = "true" ]; then
    php artisan db:seed --force
fi

exec apache2-foreground

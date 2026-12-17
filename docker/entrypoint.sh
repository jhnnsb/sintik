#!/bin/sh
set -e

mkdir -p storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan migrate --force
php artisan config:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground

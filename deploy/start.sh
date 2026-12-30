#!/bin/sh
set -eu

mkdir -p \
    /var/www/html/storage/app/private \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

php /var/www/html/artisan migrate --force
php /var/www/html/artisan db:seed --class=TrainingCatalogSeeder --force
php /var/www/html/artisan optimize

exec apache2-foreground

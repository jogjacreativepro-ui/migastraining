#!/bin/sh
set -eu

mkdir -p \
    /var/www/html/storage/app/private \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

php -r '
$host = getenv("DB_HOST") ?: "db";
$port = getenv("DB_PORT") ?: "3306";
$db = getenv("DB_DATABASE") ?: "migas_training";
$user = getenv("DB_USERNAME") ?: "migas_app";
$pass = getenv("DB_PASSWORD") ?: "";
for ($i = 0; $i < 30; $i++) {
    try {
        new PDO("mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4", $user, $pass, [PDO::ATTR_TIMEOUT => 3]);
        exit(0);
    } catch (Throwable $e) {
        sleep(1);
    }
}
fwrite(STDERR, "Database connection timed out.\n");
exit(1);
'

php /var/www/html/artisan migrate --force
php /var/www/html/artisan db:seed --class=TrainingCatalogSeeder --force
php /var/www/html/artisan optimize

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage/framework /var/www/html/storage/logs /var/www/html/bootstrap/cache
if [ -f /var/www/html/storage/app/private/.app_key ]; then
    chmod 600 /var/www/html/storage/app/private/.app_key
fi

exec apache2-foreground

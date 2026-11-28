#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link --force || true
php artisan migrate --force

# Seed initial data once if roles table is empty
ROLE_COUNT=$(php artisan tinker --execute="echo App\Models\Role::count();" 2>/dev/null | tr -dc '0-9')
if [ "$ROLE_COUNT" = "0" ] || [ -z "$ROLE_COUNT" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:clear || true
php artisan view:cache

exec apache2-foreground

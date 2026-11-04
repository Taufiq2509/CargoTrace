#!/usr/bin/env bash
set -e

cd /var/www/html

# Generate APP_KEY on first boot if the platform didn't set one.
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Cache config/routes/views for production speed. Safe to re-run on every boot.
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Apply migrations (and seed once, guarded by the seeder's own idempotency
# checks — see database/seeders/ShipmentSeeder.php). Set SKIP_SEED=1 to skip.
php artisan migrate --force
if [ "$SKIP_SEED" != "1" ]; then
    php artisan db:seed --force || true
fi

PORT="${PORT:-8080}"
exec php artisan serve --host 0.0.0.0 --port "$PORT"

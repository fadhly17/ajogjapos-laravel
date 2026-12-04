#!/bin/bash
set -e

echo "==> Starting aJogjaPOS Laravel Application..."

# Update Apache port to Render's PORT env variable
PORT=${PORT:-80}
echo "==> Using PORT: $PORT"
sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf
sed -i "s/*:80/*:$PORT/g" /etc/apache2/sites-available/000-default.conf

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    echo "==> Generating APP_KEY..."
    php artisan key:generate --force
fi

# Clear and cache config
echo "==> Caching configuration..."
php artisan config:clear
php artisan config:cache

# Run database migrations and initial seed (idempotent)
echo "==> Running database migrations..."
php artisan migrate --force
echo "==> Seeding initial data if empty..."
php artisan db:seed --force

# Cache routes and views
php artisan route:cache
php artisan view:cache

echo "==> Application ready! Starting Apache on port $PORT..."

# Start Apache
exec "$@"

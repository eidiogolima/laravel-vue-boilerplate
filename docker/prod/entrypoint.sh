#!/bin/sh
set -e

echo "──────────────────────────────────────────"
echo "  Starting container"
echo "──────────────────────────────────────────"

MISSING=""
[ -z "$APP_KEY" ] && MISSING="$MISSING APP_KEY"
[ -z "$DB_CONNECTION" ] && MISSING="$MISSING DB_CONNECTION"

if [ "$DB_CONNECTION" != "sqlite" ]; then
    [ -z "$DB_HOST" ] && MISSING="$MISSING DB_HOST"
    [ -z "$DB_DATABASE" ] && MISSING="$MISSING DB_DATABASE"
    [ -z "$DB_USERNAME" ] && MISSING="$MISSING DB_USERNAME"
fi

if [ -n "$MISSING" ]; then
    echo "ERROR: missing environment variables:$MISSING"
    exit 1
fi

case "$DB_CONNECTION" in
    pgsql) DB_DRIVER="pgsql"; DB_PORT="${DB_PORT:-5432}" ;;
    mysql|mariadb) DB_DRIVER="mysql"; DB_PORT="${DB_PORT:-3306}" ;;
    *) DB_DRIVER="" ;;
esac

if [ -n "$DB_DRIVER" ]; then
    echo "→ Waiting for the database at $DB_HOST:$DB_PORT..."
    until php -r "new PDO('${DB_DRIVER}:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD:-}');" 2>/dev/null; do
        sleep 2
    done
    echo "→ Database available."
fi

# ── Permissions ──────────────────────
mkdir -p \
    /var/www/html/storage/logs \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

chmod -R 775 \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

# ── Migrations ────────────────────────────────────────────────────────────────
echo "→ Running migrations..."
php /var/www/html/artisan migrate --force --no-interaction

# ── Cache de config, rotas e views ────────────────────────────────────────────
echo "→ Building production caches..."
php /var/www/html/artisan optimize --no-interaction

echo "→ Starting services..."
echo "──────────────────────────────────────────"

exec /usr/bin/supervisord -c /etc/supervisord.conf

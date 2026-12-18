#!/bin/sh
set -e

mkdir -p storage/framework/views \
         storage/framework/cache \
         storage/framework/sessions \
         storage/logs

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Laravel a besoin d'un fichier .env, même vide : la config vient des variables d'env.
touch /var/www/html/.env

echo "[entrypoint] APP_KEY set: $([ -n "$APP_KEY" ] && echo YES || echo NO)"
php artisan config:cache

# Base de données : on attend MySQL, puis migrations + catalogue (seulement si vide).
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "[entrypoint] Attente de MySQL..."
    i=0
    until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: 3306), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); } catch (Throwable $e) { exit(1); }'; do
        i=$((i + 1))
        if [ "$i" -ge 60 ]; then echo "[entrypoint] MySQL injoignable, abandon."; exit 1; fi
        sleep 2
    done
    php artisan migrate --force
    php artisan db:seed --force
fi

exec "$@"

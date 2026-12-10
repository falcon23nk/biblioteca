#!/usr/bin/env bash
#
# Prepara el proyecto biblioteca en el EC2.
# Uso: bash scripts/instalar.sh
#
set -euo pipefail

cd "$(dirname "$0")/.."

echo "==> Instalando dependencias de Composer"
composer install --no-interaction

if [ ! -f .env ]; then
    echo "==> Creando .env a partir de .env.example"
    cp .env.example .env
    php artisan key:generate
fi

echo "==> Añadiendo el campo role a la migración de users"
php scripts/patch_users_migration.php

echo "==> Ejecutando migraciones y seeders"
php artisan migrate --seed --force

echo "==> Ajustando permisos para Apache"
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

echo "==> Limpiando cachés"
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "==> Listo"

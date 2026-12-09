#!/usr/bin/env bash
set -e

mkdir -p src

echo ">> Construyendo imagen PHP..."
docker compose build app

if [ ! -f src/artisan ]; then
  echo ">> Instalando Laravel (tarda un par de minutos)..."
  docker compose run --rm --no-deps app sh -c \
    "composer create-project laravel/laravel /tmp/app --prefer-dist --no-interaction && cp -a /tmp/app/. /var/www/html/"
fi

echo ">> Aplicando codigo de la todolist..."
cp -r overlay/. src/

echo ">> Levantando contenedores..."
docker compose up -d

echo ">> Permisos y migraciones..."
docker compose exec app sh -c "chmod -R 777 storage bootstrap/cache && php artisan migrate --force"

echo ""

docker compose exec -T app sh -c "chmod -R 777 storage bootstrap/cache"
until docker compose exec -T app php artisan migrate --force; do
  echo "Esperando a la base de datos..."
  sleep 3
done

echo "Listo: http://localhost:8080"

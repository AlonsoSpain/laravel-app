# Laravel Todo List (Docker + Nginx + MySQL)

## Requisitos
Docker y Docker Compose.

## Puesta en marcha
    ./setup.sh

Abre http://localhost:8080

## Comandos utiles
    docker compose up -d                          # arrancar
    docker compose down                           # parar (los datos persisten en el volumen)
    docker compose down -v                        # parar y borrar la BD
    docker compose exec app php artisan migrate   # migraciones
    docker compose exec app php artisan tinker

## Estructura
- `docker-compose.yml`, `Dockerfile`, `docker/nginx/default.conf`: infraestructura
- `overlay/`: codigo de la app (migracion, modelo, controlador, rutas, vista). `setup.sh` lo copia sobre el Laravel instalado en `src/`
- `src/`: proyecto Laravel (se genera con setup.sh). Edita aqui despues del primer setup.

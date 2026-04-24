# Docker setup

Стек для локальной разработки:

- `nginx` для раздачи Laravel-приложения
- `php-fpm` с PHP 8.2 и Composer
- `node` для `Vite`, `Vue`, `Inertia`, `Tailwind`
- `postgres` как основная БД
- `redis` для кеша, очередей и сессий

Быстрый старт:

```bash
cp .env .env
docker compose up --build
```

Полезные команды:

```bash
docker compose exec php-fpm composer install
docker compose exec php-fpm php artisan key:generate
docker compose exec php-fpm php artisan migrate
docker compose exec node npm install
```

Фронтенд в dev-режиме доступен через `Vite` на порту `${VITE_PORT}`.

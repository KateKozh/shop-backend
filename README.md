# Интернет-магазин украшений

## Запуск
    docker compose up --build -d
# администратор (один раз):
    docker compose exec app php bin/create-admin.php admin@shop.test admin_magazin505 Админ Магазина
Сайт: http://localhost:8080 (страницы) и http://localhost:8080/api/... (API).

Если базу нужно создать заново: `docker compose down -v`,  `docker compose up --build -d`.

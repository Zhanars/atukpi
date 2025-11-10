
# ATU PHP App

Минимальный PHP-проект (PHP ≥ 8.0) с базовым MVC, встроенным Kanban-трекером задач **без внешних систем**, 
готовый к запуску в GitHub Codespaces/Dev Containers. Часовой пояс: Asia/Almaty (+06:00).

## Быстрый старт (Codespaces)
1. Создайте репозиторий на GitHub и загрузите эти файлы.
2. Откройте **Code → Create codespace on main**.
3. Через ~30с откроется проброшенный порт **8000** → сайт доступен.

## Локальный запуск
```bash
cp .env.example .env
composer install
php -S 0.0.0.0:8000 -t public
# Откройте http://localhost:8000/
```

## Полезные URL
- `/` — главная.
- `/about`, `/contacts` (форма пишет в лог).
- `/login`, `/register`.
- `/admin` — панель.
- `/admin/kanban` — Kanban-трекер (drag&drop).
- API: `/api/tasks` (GET/POST), `/api/tasks/{id}` (PATCH/DELETE).

Логин по умолчанию (после `database/seeders/demo_seeder.php`): `admin@example.com` / `admin123`

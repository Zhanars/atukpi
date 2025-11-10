
# Архитектура
- `public/index.php` — фронт-контроллер, Router + Middlewares.
- `app/Core/*` — ядро (Router, Request/Response, View, Env).
- `app/Controllers/*` — контроллеры.
- `app/Services/*` — прикладные сервисы (TaskService: JSON-хранилище + опциональный апсерт в БД).
- `app/Models/*` — простые модели-DTO.
- `resources/views/*` — шаблоны (чистый PHP).
- `storage/*` — логи и `tasks.json` (истина).
- `database/migrations/*` — SQL под PostgreSQL.
- `scripts/sync_tasks_json_to_db.php` — CRON-safe синхронизация JSON→DB.

## Потоки данных задач
UI (Kanban) → REST API → TaskService → `storage/tasks/tasks.json` (file lock) → (опционально) DB апсерт.

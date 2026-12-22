# FieldFlow — Core (Logistics Management System)

**Портфолио-проект.**
Ядро системы управления грузовыми перевозками для нефтесервисной компании.
Этот репозиторий содержит backend (PHP/Laravel): API, бизнес-логику, RBAC, аудит, дашборд.

## 📖 О проекте
Система предназначена для управления заявками на перевозку, справочниками транспорта и водителей, а также отслеживания статусов рейсов.
Этот репозиторий содержит только backend-ядро (v1). 

## 🛠 Стек технологий
* **Backend:** PHP 8.3, Laravel 11
* **База данных:** PostgreSQL 16
* **Инфраструктура:** Docker, Laravel Sail
* **API-документация:** OpenAPI/Swagger (l5-swagger)
* **Качество кода:** Laravel Pint, Larastan (PHPStan)

## 🚀 Как запустить (Docker)
1. Убедитесь, что у вас установлен Docker.
2. Склонируйте репозиторий:
   ```bash
   git clone git@github.com:fieldflow-project/core.git
   cd core
   composer install
   ```
3. Скопируйте файл окружения и настройте его:
   ```bash
   cp .env.example .env
   ```
4. Запустите контейнеры (проект будет доступен на порту 8000):
   ```bash
   ./vendor/bin/sail up -d
   ```
5. Выполните миграции:
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```
   
## 📚 API Documentation
Swagger UI: [http://localhost:8000/api/documentation](http://localhost:8000/api/documentation)
Для авторизации в Swagger UI используйте токен, полученный через `POST /api/login`.

## 🔐 Роли
* `admin` — всё
* `dispatcher` — заявки, рейсы, транспорт, водители, дашборд
* `manager` — создание/просмотр своих заявок, контрагенты, договоры
* `driver` — просмотр своих рейсов

## 🏗 Архитектура
```text
UI (Vue/React) → BFF (Node) → Core (PHP/Laravel) → PostgreSQL
                                    ↓
                            Go (realtime) / Python (analytics)
```

## 🧩 Часть системы FieldFlow
- **fieldflow-core** (этот репозиторий) — ядро на PHP/Laravel
- `fieldflow-ui` — SPA-фронтенд (v2, в планах)
- `fieldflow-analytics` — аналитика на Python (v3, в планах)
- `fieldflow-realtime` — WebSocket на Go (v4, в планах)

## 📈 Roadmap (План развития)
- [x] Инициализация ядра (Laravel + Sail + PostgreSQL)
- [x] Проектирование схемы БД (миграции и модели)
- [x] Реализация аутентификации и ролей (RBAC)
- [x] CRUD для справочников (контрагенты, транспорт, водители)
- [x] Жизненный цикл заявок (State Machine)
- [x] Расчёты (TripEstimator)
- [x] Swagger/OpenAPI для всех эндпоинтов
- [x] Аудит
- [x] Дашборд (админ, диспетчер)
- [x] Rate limiting на login
- [x] Laravel Pint, Larastan (PHPStan)
- [ ] v2 — UI (Vue/React)
- [ ] v3 — аналитика (Python)
- [ ] v4 — realtime (Go)

## ⚠️ Ограничения v1
* Пет-проект, не для продакшена.
* Телематика не интегрирована (в v2 — симулятор).
* Расчёты упрощённые (гаверсинус, константная скорость).
* UI отсутствует (v2).
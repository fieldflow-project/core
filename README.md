# FieldFlow — Core (Logistics Management System)

** Портфолио-проект.** 
Ядро системы управления грузовыми перевозками для нефтесервисной компании.

## 📖 О проекте
Система предназначена для управления заявками на перевозку, справочниками транспорта и водителей, а также отслеживания статусов рейсов.
Этот репозиторий содержит только backend-ядро и базовый интерфейс (v1). 

## 🛠 Стек технологий
* **Backend:** PHP 8.3, Laravel 11
* **База данных:** PostgreSQL 16
* **Инфраструктура:** Docker, Laravel Sail

## 🚀 Как запустить (Docker)
1. Убедитесь, что у вас установлен Docker.
2. Склонируйте репозиторий:
   ```bash
   git clone git@github.com:твой_аккаунт/core.git
   cd core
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
   ./vendor/bin/sail artisan migrate
   ```
   
## 📚 API Documentation
Swagger UI: [http://localhost:8000/api/documentation](http://localhost:8000/api/documentation)

Для авторизации в Swagger UI используйте токен, полученный через `POST /api/login`.
## 📈 Roadmap (План развития)
### ☑ Инициализация ядра (Laravel + Sail + PostgreSQL)
* [x] Проектирование схемы БД (миграции и модели)
* [x] Реализация аутентификации и ролей (RBAC)
* [x] CRUD для справочников (контрагенты, транспорт, водители)
* [x] Жизненный цикл заявок (State Machine)
* [x] Расчёты (TripEstimator)
* [x] Swagger/OpenAPI для всех эндпоинтов
* [x] Аудит
* [x] Дашборд диспетчера
* [x] Pint, PHPStan, rate limiting

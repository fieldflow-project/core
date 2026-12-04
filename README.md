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
   
## 📈 Roadmap (План развития)
### ☑ Инициализация ядра (Laravel + Sail + PostgreSQL)
* ** Проектирование схемы БД (миграции и модели)
* ** Реализация аутентификации и ролей (RBAC)
* ** CRUD для справочников (контрагенты, транспорт, водители)
* ** Жизненный цикл заявок (State Machine)
* ** Дашборд диспетчера

### Что делать после замены:
1. Сохрани файл (`Ctrl + S`).
2. Сделай коммит:
   ```bash
   git add README.md
   git commit -m "docs: replace default Laravel readme with project description and roadmap"
   git push origin main
   ```

# EcoMotorIS

Backend-проект на Laravel для курсовой работы на тему:

> Разработка серверной части информационной системы для планирования и контроля услуг сезонного хранения колес.

Проект автоматизирует работу ООО «Эко-Мотор»: хранит пользователей, автомобили, комплекты колес, складские ячейки, тарифы и бронирования. Существующий frontend сохранен по дизайну и подключен к Laravel API через `js/modules/utils/storage.js`.

## Стек

- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- SQLite по умолчанию, можно переключить на MySQL
- Eloquent ORM, migrations, seeders
- REST API с JSON-ответами

## Быстрый запуск

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

После запуска через встроенный сервер Laravel сайт доступен по адресу:

```text
http://127.0.0.1:8000
```

## Запуск через XAMPP

1. Запустите Apache в XAMPP.
2. Откройте проект через папку `public`, например:

```text
http://localhost/Eco-Motor_Project/public/
```

3. Если хотите использовать MySQL вместо SQLite, создайте базу `ecomotoris` и замените блок БД в `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecomotoris
DB_USERNAME=root
DB_PASSWORD=
```

Затем повторите:

```powershell
php artisan migrate:fresh --seed
```

## Тестовые пользователи

```text
Администратор: admin@ecomotor.ru / password
Администратор для старого frontend: admin@ya.ru / 12345Q!!
Клиент: client@ecomotor.ru / password
```

## Основные API

- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/profile`
- `GET|POST|PUT|DELETE /api/cars`
- `GET|POST|PUT|DELETE /api/wheel-sets`
- `GET /api/tariffs`
- `GET /api/storage-cells`
- `GET|POST|DELETE /api/bookings`
- `GET /api/admin/users`
- `GET /api/admin/bookings`
- `PUT /api/admin/bookings/{booking}/status`
- `GET|POST|PUT /api/admin/storage-cells`
- `GET|POST|PUT /api/admin/tariffs`

Sanctum-токен возвращается после регистрации или входа. Для защищенных маршрутов передавайте заголовок:

```http
Authorization: Bearer <token>
```

## Структура

- `app/Models` - модели Eloquent и связи.
- `app/Http/Controllers` - API-контроллеры.
- `app/Http/Middleware/EnsureUserIsAdmin.php` - проверка роли администратора.
- `database/migrations` - структура БД по ТЗ.
- `database/seeders/DatabaseSeeder.php` - тестовые данные.
- `routes/api.php` - REST API.
- `public/` - точка входа Laravel и копия текущего frontend.

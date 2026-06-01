# lw4 — Классы и Composer

Первые классы в PHP, автозагрузка PSR-4 (`namespace Lw4`), зависимости через Composer.

## Задания

| Файл / класс | Тема |
|--------------|------|
| `src/NumberFilter.php`, `src/indexT1V2.php` | Класс-фильтр чисел (чётные, нечётные, больше порога) |
| `src/OrderManager.php`, `src/indexT2V2.php` | Менеджер заказов: создание, смена статуса, выборка |

## Установка и запуск

```bash
composer install
php src/indexT1V2.php
php src/indexT2V2.php
```

Статический анализ (при необходимости): `composer phpstan`.

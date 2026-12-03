# Практическая работа №7 — PHP MVC интернет-магазин

Дисциплина: «Технологии разработки программного обеспечения».
Каркас учебного интернет-магазина без фреймворка: единая точка входа, Router, контроллеры, модели и представления. Маршруты и тексты берутся из `dataset/`.

## Технологии

PHP 8.1+ (используются `readonly`-свойства и constructor promotion), HTML, CSS. Composer и внешние библиотеки не нужны.

## Запуск

```bash
git clone <ссылка-на-репозиторий> trpo-practicals
cd trpo-practicals/pr07
php -S localhost:8000 -t public
```

Откройте http://localhost:8000/. Для Apache используйте `public/` как DocumentRoot (есть `public/.htaccess`).

## Структура

| Путь | Назначение |
| --- | --- |
| `public/index.php` | единая точка входа: собирает объекты, читает dataset, запускает Router |
| `src/Core/Router.php` | выбирает действие контроллера по методу и пути; HTML не формирует |
| `src/Core/RouteLoader.php` | читает `dataset/routes.csv` |
| `src/Core/View.php` | `render()` — передаёт массив данных в шаблон и оборачивает его в layout |
| `src/Controller/` | `HomeController`, `CatalogController`, `ErrorController` — готовят данные и выбирают view |
| `src/Model/` | `PageRepository` (читает `pages.json`), `Product`, `ProductRepository` (тестовые данные) |
| `views/` | только HTML: `layout.php`, `home/`, `catalog/`, `errors/` |
| `dataset/` | исходные данные: `routes.csv`, `pages.json`, `assets/shop-logo.svg` |
| `public/assets/shop-logo.svg` | копия логотипа из dataset, чтобы веб-сервер мог её отдавать |
| `data/` | зарезервирована под данные следующей работы (модель каталога) |

## Как данные dataset используются

- `routes.csv` — `RouteLoader` читает таблицу, `index.php` регистрирует каждую строку в Router.
- `pages.json` — `PageRepository` отдаёт название магазина (шапка, `<title>`), описание и блок преимуществ (главная, «О магазине»).
- `shop-logo.svg` — логотип в шапке (`views/layout.php`).

## Маршруты (проверены вручную)

| Метод | Маршрут | Контроллер | Действие | Представление | Статус |
| --- | --- | --- | --- | --- | --- |
| GET | `/` | HomeController | index | `views/home/index.php` | 200 |
| GET | `/catalog` | CatalogController | index | `views/catalog/index.php` | 200 |
| GET | `/about` | HomeController | about | `views/home/about.php` | 200 |
| GET | `/missing` | ErrorController | notFound | `views/errors/404.php` | 404 |
| GET | любой другой | ErrorController | notFound (fallback в Router) | `views/errors/404.php` | 404 |

## Поток данных

`public/index.php` → `Router::dispatch()` → `Controller::action()` → `Repository` → `View::render()` → `views/layout.php` + шаблон.

## Обработка ошибок

- Неизвестный URL → собственная страница 404 со статусом HTTP 404.
- Нет/повреждён `pages.json` → значения по умолчанию, страницы не падают.
- Пустой список товаров / преимуществ → сообщение вместо пустого блока.
- Необработанное исключение → страница «Ошибка сервера» со статусом 500, подробности пишутся в `error_log`.

## Ответственность слоёв

- **Router** — сопоставляет путь с действием; не знает про HTML.
- **Controller** — получает данные от модели и выбирает представление.
- **Model** — источник данных (JSON, тестовый массив).
- **View** — только разметка; решений о маршрутах не принимает и файлов не читает.

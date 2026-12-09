# Практическая работа №8 — PHP MVC интернет-магазин

Каталог товаров использует модели `Product` и `Category`, JSON-репозиторий и контроллер. Исходные данные находятся в `dataset/products.json` и `dataset/categories.json`.

## Требования

- PHP 8.1 или новее
- Встроенный веб-сервер PHP
- Расширение JSON (обычно включено в PHP)

## Запуск

Из корня репозитория:

```bash
cd trpo-pr08-vorobev
php -S localhost:8000 -t public
```

Откройте в браузере:

- http://localhost:8000/catalog — каталог
- http://localhost:8000/catalog?category=1 — товары категории «Книги»
- http://localhost:8000/catalog?sort=price&direction=desc — сортировка по цене
- http://localhost:8000/product?id=1 — карточка товара
- http://localhost:8000/product?id=999 — проверка ответа 404

## Проверка сценариев dataset

В отдельном окне терминала из папки практической работы:

```bash
php tests/catalog_cases.php
```

Тест читает исходный `dataset/catalog_cases.csv` с разделителем `;`. Поле `expected_min` задаёт минимальное ожидаемое количество товаров. Проверяются все товары, категория «Книги» и неизвестная категория.

## Структура

```text
trpo-pr08-vorobev/
├── dataset/
│   ├── products.json
│   ├── categories.json
│   └── catalog_cases.csv
├── public/
│   ├── index.php
│   └── style.css
├── src/
│   ├── bootstrap.php
│   ├── Core/
│   │   ├── Router.php
│   │   └── View.php
│   ├── Controller/
│   │   └── CatalogController.php
│   ├── Model/
│   │   ├── Category.php
│   │   └── Product.php
│   └── Repository/
│       └── ProductRepository.php
├── tests/
│   └── catalog_cases.php
└── views/
    ├── catalog/
    ├── errors/
    └── layout.php
```

## Как проходит запрос

1. `public/index.php` подключает автозагрузчик и создаёт зависимости.
2. `Router` выбирает действие по HTTP-методу и пути.
3. `CatalogController` получает `ProductRepository` через конструктор.
4. `ProductRepository` читает JSON, связывает товары с категориями и возвращает объекты `Product`.
5. Контроллер фильтрует и сортирует готовые объекты до передачи в `View`.
6. Представление только выводит подготовленные свойства и не читает файлы.

## Основные решения

- `Product` содержит ID, название, цену, объект категории и остаток на складе.
- `Category` описывает категорию товара.
- `ProductRepository` отвечает за чтение JSON и преобразование строк в модели.
- Фильтрация и сортировка доступны через query string, поэтому параметры сохраняются в URL.
- Неизвестный ID товара возвращает HTTP 404 и отдельное представление.
- Пустая выборка показывает сообщение, а не пустую страницу.
- Namespace `App` загружается через `spl_autoload_register`.

## История изменений

Работа добавлена отдельной папкой `trpo-pr08-vorobev`; предыдущая практическая №7 не изменяется.

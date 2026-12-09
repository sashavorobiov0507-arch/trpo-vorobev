# Практическая работа №10

Оформление заказа в интернет-магазине на PHP

## Запуск

Из корня репозитория

```bash
cd trpo-pr10-vorobev
php -S localhost:8000 -t public
```

Открыть http://localhost:8000/catalog

## Проверка

```bash
php tests/order_cases.php
```

## Заказ

- Доставка берётся из delivery_methods.json
- Проверка формы находится в OrderValidator
- Заказ сохраняется в orders_seed.json
- После оформления корзина очищается


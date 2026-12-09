# Практическая работа №9

Корзина интернет-магазина на PHP, данные товаров берутся из JSON

## Запуск

Из корня репозитория

```bash
cd trpo-pr09-vorobev
php -S localhost:8000 -t public
```

Открыть http://localhost:8000/catalog

## Проверка

```bash
php tests/cart_scenarios.php
```

## Корзина

- В session хранятся ID товаров и их количество
- Добавление, удаление и изменение количества выполняются POST-запросами
- После действия открывается страница корзины, повторной отправки формы нет
- Сумма считается в CartService
- Сообщение об операции показывается один раз

## Структура

```text
dataset
public
src
  Controller
  Core
  Service
tests
views
```

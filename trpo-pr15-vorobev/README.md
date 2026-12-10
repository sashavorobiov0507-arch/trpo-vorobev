# Практическая работа №15 — Vue погодный менеджер

## Результат
Одностраничное приложение на Vue 3 (Composition API, `<script setup>`), которое позволяет выбрать город, получить текущую погоду и прогноз на три дня из Open-Meteo API. Есть offline-demo режим, состояния loading/error/empty и повторная загрузка.

## Технологии
- Vue 3 и Composition API
- Vite
- Open-Meteo Forecast API
- JavaScript Fetch API, URL и URLSearchParams
- CSS без сторонних UI-библиотек

## Требования
- Node.js 18 или новее
- npm

## Запуск
```bash
npm install
npm run dev
```
Откройте адрес, который покажет Vite (обычно `http://localhost:5173`).

## Production build
```bash
npm run build
npm run preview
```
Собранные файлы появятся в `dist/`.

## Структура
```text
trpo-pr15-vorobev/
├── dataset/
│   ├── api_fields.json
│   ├── cities.csv
│   ├── mock_forecast.json
│   └── weather_codes.json
├── docs/
│   └── test-checklist.md
├── src/
│   ├── components/
│   │   ├── CitySelector.vue
│   │   ├── CurrentWeather.vue
│   │   └── ForecastList.vue
│   ├── composables/
│   │   └── useWeather.js
│   ├── data/
│   │   └── dataset.js
│   ├── App.vue
│   ├── main.js
│   └── style.css
├── index.html
├── package.json
└── vite.config.js
```

## Как используются данные dataset
- `cities.csv` читается и преобразуется в массив городов. Координаты не дублируются в компонентах.
- `api_fields.json` определяет, какие `current` и `daily` поля отправляются в API.
- `weather_codes.json` используется для перевода числового `weather_code` в понятную подпись и значок.
- `mock_forecast.json` используется в режиме «Демо без интернета».

## Data-flow
1. `CitySelector` передаёт выбранный город в `App`.
2. `App` вызывает `loadWeather(city)`.
3. `useWeather` формирует URL через `URL` и `URLSearchParams`.
4. Выполняется `fetch`; сначала проверяется `response.ok`, затем разбирается JSON.
5. Проверяется структура ответа и нормализуются значения.
6. `CurrentWeather` и `ForecastList` получают готовые данные через props.

## Пример запроса
Для Москвы запрос строится динамически. Пример URL (параметры могут быть закодированы браузером):
```text
https://api.open-meteo.com/v1/forecast?latitude=55.7558&longitude=37.6176&current=temperature_2m%2Cweather_code%2Cwind_speed_10m&daily=weather_code%2Ctemperature_2m_max%2Ctemperature_2m_min&timezone=Europe%2FMoscow&forecast_days=3
```
Используются параметры `latitude`, `longitude`, `current`, `daily`, `timezone`, `forecast_days`. Ключ API не требуется.

## Проверка ошибок
Внизу интерфейса есть блок «Проверка состояний»: можно выбрать штатную загрузку, имитацию недоступной сети, некорректный JSON или состояние без выбранного города. Это учебные сценарии; в обычном режиме запрос идёт к Open-Meteo.

## Git
Для выполнения требования о нескольких коммитах создайте историю по этапам, например:
```bash
git add .
git commit -m "chore: create Vue weather project"
git add src/data dataset
git commit -m "feat: load city and weather datasets"
git add src/composables src/components
git commit -m "feat: add Open-Meteo weather loading"
git add src/App.vue src/style.css
git commit -m "feat: build weather manager interface"
git add README.md docs
git commit -m "docs: add run instructions and test checklist"
git push
```
Коммиты нужно действительно выполнить в своём Git-репозитории — архив не может создать их за вас.

## Контрольные вопросы
Краткие ориентиры для подготовки к защите находятся в `docs/test-checklist.md`.

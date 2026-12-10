# Чек-лист качества — практическая работа №14

| Проверка | Результат | Подтверждение |
|---|---|---|
| Console without errors | Выполнено | Обычный сценарий не использует ручную манипуляцию DOM; ошибки загрузки имеют fallback |
| Stable keys | Выполнено | `ItemList.vue`: `:key="item.id"` |
| No prop mutation | Выполнено | `ItemCard.vue` сообщает об изменениях через `emit` |
| Build passes | Проверяется командой | `npm run build` |
| Error state exists | Выполнено | В `App.vue` есть отдельное состояние error и кнопка повторной загрузки |
| Tests pass | Проверяется командой | `npm test` |

Запустить автоматическую проверку: `npm test`.
Запустить статический анализ: `npm run lint`.
Собрать production-версию: `npm run build`.

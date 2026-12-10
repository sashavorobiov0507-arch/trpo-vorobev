# Проверка работы

- [x] Сохранены 12 исходных задач и четыре фильтра
- [x] Сохранены состояния loading, error, empty и success
- [x] Фильтр и поиск работают по прежним правилам
- [x] Добавление, удаление и смена статуса сохранены
- [x] App переведён на Composition API (`script setup`)
- [x] `data` заменён на `ref`
- [x] `computed` оформлен через `computed()`
- [x] `mounted` заменён на `onMounted()`
- [x] `props` и `emits` заменены на `defineProps()` и `defineEmits()`
- [x] Общая логика списка вынесена в `useTasks`
- [x] Добавлены проверки миграции и логики

Запуск проверки: `npm test`. Проверка сборки: `npm run build`.

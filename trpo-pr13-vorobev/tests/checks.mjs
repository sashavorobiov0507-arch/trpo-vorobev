import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import {
  createItem,
  filterItems,
  nextStatus,
  prepareItems,
  removeItem,
} from '../src/utils/tasks.js';

const readJson = async (name) => {
  const content = await readFile(new URL('../src/data/' + name, import.meta.url), 'utf8');
  return JSON.parse(content);
};

const [rawItems, filters, uiStates] = await Promise.all([
  readJson('items.json'),
  readJson('filters.json'),
  readJson('ui_states.json'),
]);

const items = prepareItems(rawItems);
const checks = [];

function check(name, callback) {
  callback();
  checks.push(name);
}

check('dataset содержит 12 задач', () => assert.equal(items.length, 12));
check('идентификаторы задач уникальны', () => {
  assert.equal(new Set(items.map((item) => item.id)).size, items.length);
});
check('у каждой задачи корректный статус', () => {
  assert.ok(items.every((item) => ['new', 'doing', 'done'].includes(item.status)));
});
check('фильтры содержат все статусы', () => {
  assert.deepEqual(filters.map((filter) => filter.id), ['all', 'new', 'doing', 'done']);
});
check('dataset содержит четыре состояния интерфейса', () => {
  assert.deepEqual(uiStates.map((state) => state.state), ['loading', 'error', 'empty', 'success']);
});
check('фильтр статуса возвращает нужные задачи', () => {
  assert.ok(filterItems(items, 'done', '').every((item) => item.status === 'done'));
});
check('поиск не зависит от регистра', () => {
  assert.equal(filterItems([{ id: 1, title: 'Отчёт', status: 'new' }], 'all', 'ОТЧ').length, 1);
});
check('создание задачи очищает пробелы и выдаёт новый id', () => {
  const item = createItem(items, '  Новая задача  ');
  assert.equal(item.title, 'Новая задача');
  assert.equal(item.id, 13);
  assert.equal(item.status, 'new');
});
check('пустое название не принимается', () => {
  assert.throws(() => createItem(items, '   '), /Введите название/);
});
check('статус меняется по кругу, удаление убирает запись', () => {
  assert.equal(nextStatus('new'), 'doing');
  assert.equal(nextStatus('doing'), 'done');
  assert.equal(nextStatus('done'), 'new');
  assert.equal(removeItem(items, 1).some((item) => item.id === 1), false);
});

const appSource = await readFile(new URL('../src/App.vue', import.meta.url), 'utf8');
const composableSource = await readFile(new URL('../src/composables/useTasks.js', import.meta.url), 'utf8');
const componentSources = await Promise.all([
  'FilterPanel.vue', 'ItemCard.vue', 'ItemList.vue',
].map((name) => readFile(new URL('../src/components/' + name, import.meta.url), 'utf8')));

check('App использует Composition API и onMounted', () => {
  assert.match(appSource, /<script setup>/);
  assert.match(appSource, /onMounted\(loadItems\)/);
  assert.doesNotMatch(appSource, /export default/);
});
check('логика задач вынесена в composable', () => {
  assert.match(composableSource, /export function useTasks/);
  assert.match(composableSource, /ref\(/);
  assert.match(composableSource, /computed\(/);
});
check('компоненты используют defineProps и defineEmits', () => {
  for (const source of componentSources) {
    assert.match(source, /defineProps|defineEmits/);
    assert.doesNotMatch(source, /export default/);
  }
});

console.log('Проверки пройдены: ' + checks.length);
checks.forEach((name, index) => console.log((index + 1) + '. ' + name));

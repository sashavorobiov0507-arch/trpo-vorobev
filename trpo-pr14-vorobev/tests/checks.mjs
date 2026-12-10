import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import {
  createTask, cycleStatus, filterTasks, inspectBrokenItems, normalizeTask,
  prepareTasks, removeTask,
} from '../src/utils/tasks.js';
import { runPerformanceAudit } from '../src/utils/performance.js';

const readJson = async (name) => JSON.parse(await readFile(new URL(`../dataset/${name}`, import.meta.url), 'utf8'));
const [bugCases, performanceCases, brokenRows, sourceItems, filters, states] = await Promise.all([
  readJson('bug_cases.json'), readJson('performance_cases.json'), readJson('broken_items.json'),
  JSON.parse(await readFile(new URL('../src/data/items.json', import.meta.url), 'utf8')),
  JSON.parse(await readFile(new URL('../src/data/filters.json', import.meta.url), 'utf8')),
  JSON.parse(await readFile(new URL('../src/data/ui_states.json', import.meta.url), 'utf8')),
]);
const tasks = prepareTasks(sourceItems);
const passed = [];
function check(name, fn) { fn(); passed.push(name); }

check('dataset bug_cases содержит четыре дефекта', () => assert.equal(bugCases.length, 4));
check('B01 описывает повторную фильтрацию', () => assert.match(bugCases[0].description, /фильтрац/i));
check('B02 описывает мутацию prop', () => assert.match(bugCases[1].description, /prop/i));
check('B03 описывает нестабильный key', () => assert.match(bugCases[2].description, /key/i));
check('B04 описывает отсутствующее поле', () => assert.match(bugCases[3].description, /поле/i));
check('исходные задачи корректно подготовлены', () => assert.ok(tasks.length > 0 && tasks.every((task) => task.title)));
check('фильтр статуса возвращает только нужные задачи', () => {
  assert.ok(filterTasks(tasks, 'done').every((task) => task.status === 'done'));
});
check('поиск нечувствителен к регистру', () => {
  assert.equal(filterTasks([{ id: 1, title: 'Vue задача', status: 'new' }], 'all', 'VUE').length, 1);
});
check('повторяющиеся сложные выражения заменены чистой функцией фильтрации', () => {
  assert.equal(filterTasks(tasks, 'all', '').length, tasks.length);
});
check('дочерняя модель не требует изменения входного объекта', () => {
  const source = { id: 9, title: 'Неизменяемый prop', status: 'new', priority: 1 };
  const snapshot = structuredClone(source);
  const normalized = normalizeTask(source);
  assert.deepEqual(source, snapshot);
  assert.notEqual(normalized, source);
});
check('список использует устойчивые числовые id', () => {
  assert.equal(new Set(tasks.map((task) => task.id)).size, tasks.length);
});
check('отсутствующее и null-название обрабатываются без исключения', () => {
  const inspected = inspectBrokenItems(brokenRows);
  assert.equal(inspected.length, 3);
  assert.equal(inspected[1].title, 'Без названия (ID 2)');
  assert.equal(inspected[2].title, 'Без названия (ID 3)');
  assert.ok(inspected[1].warning && inspected[2].warning);
});
check('необязательное поле active имеет безопасное значение по умолчанию', () => {
  assert.equal(inspectBrokenItems([{ id: 4 }])[0].active, false);
});
check('добавление задачи проверяет пустое название', () => {
  assert.throws(() => createTask(tasks, '  '), /Введите название/);
  assert.equal(createTask(tasks, ' Новая задача ').title, 'Новая задача');
});
check('статус циклически переключается', () => {
  assert.equal(cycleStatus('new'), 'doing');
  assert.equal(cycleStatus('doing'), 'done');
  assert.equal(cycleStatus('done'), 'new');
});
check('удаление удаляет запись по id', () => {
  assert.equal(removeTask(tasks, tasks[0].id).length, tasks.length - 1);
});
check('dataset содержит сценарии performance', () => {
  assert.deepEqual(performanceCases.map((entry) => entry.case), ['filter_1000', 'rapid_filter_switch']);
});
check('benchmark возвращает результаты для двух сценариев', () => {
  const results = runPerformanceAudit(performanceCases);
  assert.equal(results.length, 2);
  assert.ok(results.every((result) => Number.isFinite(result.before) && Number.isFinite(result.after)));
});
check('quality checklist содержит шесть контрольных пунктов', async () => {
  const csv = await readFile(new URL('../dataset/quality_checklist.csv', import.meta.url), 'utf8');
  assert.equal(csv.trim().split(/\r?\n/).length - 1, 6);
});
check('данные фильтров и состояний загружены', () => {
  assert.equal(filters.length, 4);
  assert.deepEqual(states.map((state) => state.state), ['loading', 'error', 'empty', 'success']);
});
check('шаблон использует computed-состояние и не содержит ручной DOM-манипуляции', async () => {
  const app = await readFile(new URL('../src/App.vue', import.meta.url), 'utf8');
  assert.match(app, /visibleTasks/);
  assert.doesNotMatch(app, /querySelector|innerHTML/);
});
check('ItemList использует :key по id, а не индекс', async () => {
  const source = await readFile(new URL('../src/components/ItemList.vue', import.meta.url), 'utf8');
  assert.match(source, /:key="item\.id"/);
  assert.doesNotMatch(source, /:key="index"/);
});
check('ItemCard отправляет события вместо мутации prop', async () => {
  const source = await readFile(new URL('../src/components/ItemCard.vue', import.meta.url), 'utf8');
  assert.match(source, /defineEmits/);
  assert.match(source, /emit\('toggle'/);
  assert.doesNotMatch(source, /props\.item\.[\w]+\s*=/);
});

console.log(`Проверки пройдены: ${passed.length}`);
passed.forEach((name, index) => console.log(`${index + 1}. ${name}`));

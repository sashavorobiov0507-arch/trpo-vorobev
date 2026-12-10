import { filterTasks } from './tasks.js';

function measure(callback, rounds = 20) {
  const startedAt = performance.now();
  for (let index = 0; index < rounds; index += 1) callback();
  return Number((performance.now() - startedAt).toFixed(3));
}

function createSyntheticTasks(count) {
  return Array.from({ length: count }, (_, index) => ({
    id: index + 1,
    title: `Задача ${index + 1} ${index % 2 ? 'отчёт' : 'проверка'}`,
    status: ['new', 'doing', 'done'][index % 3],
    priority: (index % 3) + 1,
  }));
}

// Модель состояния «до»: шаблон/рендер повторно выполняет одну и ту же фильтрацию.
function legacyRepeatedFilter(tasks, status, query) {
  filterTasks(tasks, status, query);
  filterTasks(tasks, status, query);
  return filterTasks(tasks, status, query);
}

// Модель состояния «после»: один вызов filterTasks, результат хранится в computed.
function optimizedFilter(tasks, status, query) {
  return filterTasks(tasks, status, query);
}

export function runPerformanceAudit(cases) {
  const results = [];

  for (const testCase of cases) {
    if (testCase.case === 'filter_1000') {
      const tasks = createSyntheticTasks(Number(testCase.items) || 1000);
      const before = measure(() => legacyRepeatedFilter(tasks, 'doing', 'отчёт'), 30);
      const after = measure(() => optimizedFilter(tasks, 'doing', 'отчёт'), 30);
      results.push({
        id: testCase.case,
        title: `Фильтрация ${tasks.length} записей`,
        before,
        after,
        detail: '30 повторов одного сценария; до — три одинаковых прохода, после — один.',
      });
    }

    if (testCase.case === 'rapid_filter_switch') {
      const tasks = createSyntheticTasks(1000);
      const queries = Array.from({ length: Number(testCase.switches) || 50 }, (_, index) =>
        index % 2 ? 'отчёт' : 'проверка'
      );
      const before = measure(() => {
        for (const query of queries) legacyRepeatedFilter(tasks, 'all', query);
      }, 5);
      const after = measure(() => {
        for (const query of queries) optimizedFilter(tasks, 'all', query);
      }, 5);
      results.push({
        id: testCase.case,
        title: `Быстрое переключение фильтра (${queries.length} раз)`,
        before,
        after,
        detail: '5 серий по 50 переключений; до — три прохода на переключение, после — один.',
      });
    }
  }

  return results;
}

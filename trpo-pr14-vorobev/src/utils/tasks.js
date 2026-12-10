const STATUSES = ['new', 'doing', 'done'];

export function normalizeTask(row, fallbackId = 1) {
  const safeRow = row && typeof row === 'object' ? row : {};
  const idValue = Number(safeRow.id);
  const id = Number.isInteger(idValue) && idValue > 0 ? idValue : fallbackId;
  const title = typeof safeRow.title === 'string' && safeRow.title.trim()
    ? safeRow.title.trim()
    : `Задача без названия №${id}`;
  const status = STATUSES.includes(safeRow.status) ? safeRow.status : 'new';
  const priorityValue = Number(safeRow.priority);
  const priority = Number.isInteger(priorityValue) && priorityValue >= 1 && priorityValue <= 3
    ? priorityValue
    : 1;

  return { id, title, status, priority };
}

export function prepareTasks(rows) {
  if (!Array.isArray(rows)) {
    throw new Error('Источник задач должен содержать массив');
  }

  const usedIds = new Set();
  return rows.map((row, index) => {
    const task = normalizeTask(row, index + 1);
    let id = task.id;
    while (usedIds.has(id)) id += 1;
    usedIds.add(id);
    return { ...task, id };
  });
}

export function filterTasks(tasks, status = 'all', query = '') {
  const normalizedQuery = String(query ?? '').trim().toLocaleLowerCase('ru');

  return tasks.filter((task) => {
    const title = String(task?.title ?? '').toLocaleLowerCase('ru');
    const matchesStatus = status === 'all' || task?.status === status;
    return matchesStatus && title.includes(normalizedQuery);
  });
}

export function createTask(tasks, title) {
  const normalizedTitle = String(title ?? '').trim();
  if (!normalizedTitle) throw new Error('Введите название задачи');

  const nextId = tasks.reduce((maxId, task) => Math.max(maxId, Number(task.id) || 0), 0) + 1;
  return { id: nextId, title: normalizedTitle, status: 'new', priority: 1 };
}

export function cycleStatus(status) {
  const index = STATUSES.indexOf(status);
  if (index < 0) return 'new';
  return STATUSES[(index + 1) % STATUSES.length];
}

export function removeTask(tasks, id) {
  return tasks.filter((task) => task.id !== id);
}

export function normalizeBrokenItem(row, index = 0) {
  const safeRow = row && typeof row === 'object' ? row : {};
  const rawId = Number(safeRow.id);
  const id = Number.isInteger(rawId) && rawId > 0 ? rawId : index + 1;
  const title = typeof safeRow.title === 'string' && safeRow.title.trim()
    ? safeRow.title.trim()
    : `Без названия (ID ${id})`;
  const active = typeof safeRow.active === 'boolean' ? safeRow.active : false;
  const warning = !('title' in safeRow) || safeRow.title == null || !String(safeRow.title).trim()
    ? 'Отсутствует название — подставлено значение по умолчанию'
    : '';

  return { id, title, active, warning };
}

export function inspectBrokenItems(rows) {
  if (!Array.isArray(rows)) return [];
  return rows.map((row, index) => normalizeBrokenItem(row, index));
}

const STATUSES = ['new', 'doing', 'done'];

export function prepareItems(rows) {
  if (!Array.isArray(rows)) {
    throw new Error('Не удалось загрузить список задач');
  }

  const ids = new Set();

  return rows.map((row) => {
    const id = Number(row.id);
    const title = String(row.title ?? '').trim();
    const status = String(row.status ?? '');
    const priority = Number(row.priority);

    if (!Number.isInteger(id) || id < 1 || ids.has(id)) {
      throw new Error('В данных найдены некорректные идентификаторы');
    }

    if (!title || !STATUSES.includes(status) || !Number.isInteger(priority)) {
      throw new Error('В данных найдена некорректная задача');
    }

    ids.add(id);
    return { id, title, status, priority };
  });
}

export function filterItems(items, status, query) {
  const normalizedQuery = query.trim().toLocaleLowerCase('ru');

  return items.filter((item) => {
    const matchesStatus = status === 'all' || item.status === status;
    const matchesQuery = item.title.toLocaleLowerCase('ru').includes(normalizedQuery);

    return matchesStatus && matchesQuery;
  });
}

export function createItem(items, title) {
  const normalizedTitle = title.trim();

  if (!normalizedTitle) {
    throw new Error('Введите название задачи');
  }

  const id = items.reduce((maxId, item) => Math.max(maxId, item.id), 0) + 1;

  return {
    id,
    title: normalizedTitle,
    status: 'new',
    priority: 1,
  };
}

export function nextStatus(status) {
  const currentIndex = STATUSES.indexOf(status);

  if (currentIndex === -1) {
    throw new Error('Неизвестный статус задачи');
  }

  return STATUSES[(currentIndex + 1) % STATUSES.length];
}

export function removeItem(items, id) {
  return items.filter((item) => item.id !== id);
}

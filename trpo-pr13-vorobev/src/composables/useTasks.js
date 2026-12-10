import { computed, ref } from 'vue';
import itemsData from '../data/items.json';
import {
  createItem,
  filterItems,
  nextStatus,
  prepareItems,
  removeItem,
} from '../utils/tasks.js';

// Общая логика списка задач вынесена из компонентов в composable.
export function useTasks() {
  const items = ref([]);
  const activeFilter = ref('all');
  const searchQuery = ref('');
  const newTitle = ref('');
  const formError = ref('');
  const loading = ref(true);
  const error = ref('');

  const visibleItems = computed(() =>
    filterItems(items.value, activeFilter.value, searchQuery.value)
  );
  const totalCount = computed(() => items.value.length);
  const doneCount = computed(() =>
    items.value.filter((item) => item.status === 'done').length
  );

  function loadItems() {
    loading.value = true;
    error.value = '';

    try {
      items.value = prepareItems(itemsData);
    } catch (loadError) {
      error.value = loadError instanceof Error
        ? loadError.message
        : 'Не удалось загрузить данные';
    } finally {
      loading.value = false;
    }
  }

  function createTask() {
    try {
      items.value.push(createItem(items.value, newTitle.value));
      newTitle.value = '';
      formError.value = '';
      activeFilter.value = 'all';
      searchQuery.value = '';
      return true;
    } catch (createError) {
      formError.value = createError.message;
      return false;
    }
  }

  function changeStatus(id) {
    const item = items.value.find((entry) => entry.id === id);
    if (item) item.status = nextStatus(item.status);
  }

  function deleteTask(id) {
    items.value = removeItem(items.value, id);
  }

  return {
    items,
    activeFilter,
    searchQuery,
    newTitle,
    formError,
    loading,
    error,
    visibleItems,
    totalCount,
    doneCount,
    loadItems,
    createTask,
    changeStatus,
    deleteTask,
  };
}

import { computed, ref } from 'vue';
import itemsData from '../data/items.json';
import { createTask, cycleStatus, filterTasks, prepareTasks, removeTask } from '../utils/tasks.js';

export function useTasks() {
  const tasks = ref([]);
  const activeFilter = ref('all');
  const searchQuery = ref('');
  const newTitle = ref('');
  const formError = ref('');
  const loading = ref(true);
  const error = ref('');

  // Производный список вычисляется один раз на изменение зависимостей.
  const visibleTasks = computed(() =>
    filterTasks(tasks.value, activeFilter.value, searchQuery.value)
  );
  const completedCount = computed(() =>
    tasks.value.filter((task) => task.status === 'done').length
  );

  function loadTasks() {
    loading.value = true;
    error.value = '';
    try {
      tasks.value = prepareTasks(itemsData);
    } catch (loadError) {
      error.value = loadError instanceof Error ? loadError.message : 'Неизвестная ошибка загрузки';
    } finally {
      loading.value = false;
    }
  }

  function addTask() {
    try {
      tasks.value = [...tasks.value, createTask(tasks.value, newTitle.value)];
      newTitle.value = '';
      formError.value = '';
      activeFilter.value = 'all';
      searchQuery.value = '';
      return true;
    } catch (errorValue) {
      formError.value = errorValue.message;
      return false;
    }
  }

  function changeTaskStatus(id) {
    tasks.value = tasks.value.map((task) =>
      task.id === id ? { ...task, status: cycleStatus(task.status) } : task
    );
  }

  function deleteTask(id) {
    tasks.value = removeTask(tasks.value, id);
  }

  return {
    tasks, activeFilter, searchQuery, newTitle, formError, loading, error,
    visibleTasks, completedCount, loadTasks, addTask, changeTaskStatus, deleteTask,
  };
}

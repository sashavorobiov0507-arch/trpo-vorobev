<script setup>
import { computed, onMounted, ref } from 'vue';
import filtersData from './data/filters.json';
import uiStatesData from './data/ui_states.json';
import { useTasks } from './composables/useTasks.js';
import FilterPanel from './components/FilterPanel.vue';
import ItemList from './components/ItemList.vue';

const {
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
} = useTasks();

const filters = filtersData;
const uiStates = uiStatesData;
const previewState = ref(null);

const currentState = computed(() => {
  if (previewState.value) return previewState.value;
  if (loading.value) return 'loading';
  if (error.value) return 'error';
  return visibleItems.value.length === 0 ? 'empty' : 'success';
});

const currentErrorMessage = computed(() => {
  const errorState = uiStates.find((state) => state.state === 'error');
  return error.value || errorState?.message || 'Не удалось загрузить данные';
});

function submitTask() {
  if (createTask()) previewState.value = null;
}

function handleStatusChange(id) {
  changeStatus(id);
  previewState.value = null;
}

function handleDelete(id) {
  deleteTask(id);
  previewState.value = null;
}

function setPreviewState(state) {
  if (uiStates.some((entry) => entry.state === state)) {
    previewState.value = state;
  }
}

function resetPreview() {
  previewState.value = null;
}

function retryLoading() {
  resetPreview();
  loadItems();
}

onMounted(loadItems);
</script>

<template>
  <div class="page">
    <header class="topbar">
      <a class="brand" href="#" aria-label="Мои задачи">
        <span class="brand-mark">T</span>
        <span>Мои задачи</span>
      </a>
      <span class="topbar-note">Личный список дел</span>
    </header>

    <main class="content">
      <section class="intro">
        <div>
          <p class="eyebrow">ПЛАНИРОВАНИЕ</p>
          <h1>Задачи</h1>
          <p class="intro-text">Все дела в одном месте, без лишнего.</p>
        </div>
        <div class="date-label">Vue 3 · Composition API</div>
      </section>

      <section class="stats" aria-label="Статистика задач">
        <div class="stat-card">
          <span class="stat-label">Всего задач</span>
          <strong>{{ totalCount }}</strong>
        </div>
        <div class="stat-card">
          <span class="stat-label">Выполнено</span>
          <strong>{{ doneCount }}</strong>
        </div>
        <div class="stat-card">
          <span class="stat-label">Осталось</span>
          <strong>{{ totalCount - doneCount }}</strong>
        </div>
      </section>

      <section class="panel create-panel">
        <div class="section-heading">
          <div>
            <p class="eyebrow">НОВАЯ ЗАПИСЬ</p>
            <h2>Добавить задачу</h2>
          </div>
        </div>
        <form class="create-form" @submit.prevent="submitTask">
          <label class="sr-only" for="task-title">Название задачи</label>
          <input
            id="task-title"
            v-model="newTitle"
            type="text"
            maxlength="100"
            placeholder="Например, подготовить отчёт"
            :aria-invalid="Boolean(formError)"
            aria-describedby="task-error"
          >
          <button class="primary-button" type="submit">Добавить</button>
        </form>
        <p v-if="formError" id="task-error" class="field-error" role="alert">
          {{ formError }}
        </p>
      </section>

      <section class="panel list-panel">
        <div class="section-heading">
          <div>
            <p class="eyebrow">МОЙ СПИСОК</p>
            <h2>Все задачи</h2>
          </div>
          <span class="count-label">{{ visibleItems.length }} записей</span>
        </div>

        <FilterPanel
          :filters="filters"
          :active-filter="activeFilter"
          :query="searchQuery"
          @update:filter="activeFilter = $event"
          @update:query="searchQuery = $event"
        />

        <div v-if="currentState !== 'success'" class="state-area">
          <div v-if="currentState === 'loading'" class="state-message">
            <span class="loader" aria-hidden="true"></span>
            <h3>Загружаем задачи</h3>
            <p>Подождите немного</p>
          </div>

          <div v-else-if="currentState === 'error'" class="state-message">
            <span class="state-icon error-icon">!</span>
            <h3>Не удалось загрузить данные</h3>
            <p>{{ currentErrorMessage }}</p>
            <button class="secondary-button" type="button" @click="retryLoading">
              Повторить
            </button>
          </div>

          <div v-else class="state-message">
            <span class="state-icon">✓</span>
            <h3>Задач пока нет</h3>
            <p>Измени фильтр или добавь новую задачу</p>
            <button
              v-if="searchQuery || activeFilter !== 'all'"
              class="secondary-button"
              type="button"
              @click="activeFilter = 'all'; searchQuery = ''; resetPreview()"
            >
              Сбросить фильтры
            </button>
          </div>
        </div>

        <ItemList
          v-else
          :items="visibleItems"
          @select="handleStatusChange"
          @remove="handleDelete"
        />
      </section>

      <section class="state-tools">
        <div>
          <strong>Проверка состояний</strong>
          <p>Можно вручную посмотреть, как выглядят разные состояния списка.</p>
        </div>
        <div class="state-buttons">
          <button
            v-for="state in uiStates"
            :key="state.state"
            class="state-button"
            :class="{ active: previewState === state.state }"
            type="button"
            @click="setPreviewState(state.state)"
          >
            {{ state.state }}
          </button>
          <button
            v-if="previewState"
            class="state-button reset-button"
            type="button"
            @click="resetPreview"
          >
            Сбросить
          </button>
        </div>
      </section>
    </main>

    <footer class="footer">Практическая работа №13</footer>
  </div>
</template>

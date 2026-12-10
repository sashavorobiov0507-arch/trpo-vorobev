<script>
import itemsData from './data/items.json';
import filtersData from './data/filters.json';
import uiStatesData from './data/ui_states.json';
import { createItem, filterItems, nextStatus, prepareItems, removeItem } from './utils/tasks.js';
import FilterPanel from './components/FilterPanel.vue';
import ItemList from './components/ItemList.vue';

export default {
  name: 'App',
  components: {
    FilterPanel,
    ItemList,
  },
  data() {
    return {
      items: [],
      filters: filtersData,
      uiStates: uiStatesData,
      activeFilter: 'all',
      searchQuery: '',
      newTitle: '',
      formError: '',
      loading: true,
      error: '',
      previewState: null,
    };
  },
  computed: {
    visibleItems() {
      return filterItems(this.items, this.activeFilter, this.searchQuery);
    },
    totalCount() {
      return this.items.length;
    },
    doneCount() {
      return this.items.filter((item) => item.status === 'done').length;
    },
    currentState() {
      if (this.previewState) {
        return this.previewState;
      }

      if (this.loading) {
        return 'loading';
      }

      if (this.error) {
        return 'error';
      }

      return this.visibleItems.length === 0 ? 'empty' : 'success';
    },
    currentErrorMessage() {
      const errorState = this.uiStates.find((state) => state.state === 'error');
      return this.error || errorState?.message || 'Не удалось загрузить данные';
    },
  },
  mounted() {
    this.loadItems();
  },
  methods: {
    loadItems() {
      this.loading = true;
      this.error = '';

      try {
        this.items = prepareItems(itemsData);
      } catch (error) {
        this.error = error instanceof Error
          ? error.message
          : 'Не удалось загрузить данные';
      } finally {
        this.loading = false;
      }
    },
    createTask() {
      try {
        this.items.push(createItem(this.items, this.newTitle));
        this.newTitle = '';
        this.formError = '';
        this.activeFilter = 'all';
        this.searchQuery = '';
        this.previewState = null;
      } catch (error) {
        this.formError = error.message;
      }
    },
    changeStatus(id) {
      const item = this.items.find((entry) => entry.id === id);

      if (item) {
        item.status = nextStatus(item.status);
        this.previewState = null;
      }
    },
    deleteTask(id) {
      this.items = removeItem(this.items, id);
      this.previewState = null;
    },
    setPreviewState(state) {
      if (this.uiStates.some((entry) => entry.state === state)) {
        this.previewState = state;
      }
    },
    resetPreview() {
      this.previewState = null;
    },
  },
};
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
        <div class="date-label">Vue 3 · Options API</div>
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
        <form class="create-form" @submit.prevent="createTask">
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
            <button class="secondary-button" type="button" @click="resetPreview(); loadItems()">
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
          @select="changeStatus"
          @remove="deleteTask"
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

    <footer class="footer">Практическая работа №12</footer>
  </div>
</template>

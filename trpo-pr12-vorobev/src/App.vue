<script>
import itemsData from './data/items.json';
import filtersData from './data/filters.json';
import uiStatesData from './data/ui_states.json';
import FilterPanel from './components/FilterPanel.vue';
import ItemList from './components/ItemList.vue';

const allowedStatuses = new Set(['new', 'doing', 'done']);

function prepareItems(rows) {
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

    if (!title || !allowedStatuses.has(status) || !Number.isInteger(priority)) {
      throw new Error('В данных найдена некорректная задача');
    }

    ids.add(id);
    return { id, title, status, priority };
  });
}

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
      const query = this.searchQuery.trim().toLocaleLowerCase('ru');

      return this.items.filter((item) => {
        const matchesFilter = this.activeFilter === 'all'
          || item.status === this.activeFilter;
        const matchesQuery = item.title.toLocaleLowerCase('ru').includes(query);

        return matchesFilter && matchesQuery;
      });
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
    createItem() {
      const title = this.newTitle.trim();

      if (!title) {
        this.formError = 'Введите название задачи';
        return;
      }

      const nextId = this.items.reduce((maxId, item) => Math.max(maxId, item.id), 0) + 1;

      this.items.push({
        id: nextId,
        title,
        status: 'new',
        priority: 1,
      });

      this.newTitle = '';
      this.formError = '';
      this.activeFilter = 'all';
      this.searchQuery = '';
      this.previewState = null;
    },
    changeStatus(id) {
      const statusOrder = ['new', 'doing', 'done'];
      const item = this.items.find((entry) => entry.id === id);

      if (!item) {
        return;
      }

      const currentIndex = statusOrder.indexOf(item.status);
      item.status = statusOrder[(currentIndex + 1) % statusOrder.length];
      this.previewState = null;
    },
    removeItem(id) {
      this.items = this.items.filter((item) => item.id !== id);
      this.previewState = null;
    },
    setPreviewState(state) {
      const exists = this.uiStates.some((entry) => entry.state === state);

      if (exists) {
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
        <form class="create-form" @submit.prevent="createItem">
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
          @remove="removeItem"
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

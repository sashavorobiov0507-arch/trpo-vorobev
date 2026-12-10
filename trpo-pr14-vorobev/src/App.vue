<script setup>
import { computed, onMounted, ref } from 'vue';
import bugCases from '../dataset/bug_cases.json';
import performanceCases from '../dataset/performance_cases.json';
import brokenItemsData from '../dataset/broken_items.json';
import filters from './data/filters.json';
import { useTasks } from './composables/useTasks.js';
import { inspectBrokenItems } from './utils/tasks.js';
import { runPerformanceAudit } from './utils/performance.js';
import ItemList from './components/ItemList.vue';
import FilterPanel from './components/FilterPanel.vue';
import checklistCsv from '../dataset/quality_checklist.csv?raw';

const {
  tasks, activeFilter, searchQuery, newTitle, formError, loading, error,
  visibleTasks, completedCount, loadTasks, addTask, changeTaskStatus, deleteTask,
} = useTasks();

const brokenItems = inspectBrokenItems(brokenItemsData);
const checklist = computed(() => {
  const [, ...rows] = checklistCsv.trim().split(/\r?\n/);
  return rows.map((line) => {
    const [check, status = ''] = line.split(';');
    return { check, status: status.trim() || 'Выполняется автоматически' };
  });
});
const performanceResults = ref([]);
const benchmarkWasRun = ref(false);
const totalCount = computed(() => tasks.value.length);
const currentState = computed(() => {
  if (loading.value) return 'loading';
  if (error.value) return 'error';
  return visibleTasks.value.length ? 'success' : 'empty';
});

function submitTask() {
  addTask();
}

function runBenchmarks() {
  performanceResults.value = runPerformanceAudit(performanceCases);
  benchmarkWasRun.value = true;
}

onMounted(loadTasks);
</script>

<template>
  <div class="page">
    <header class="topbar">
      <a class="brand" href="#" aria-label="Аудит задач">
        <span class="brand-mark">14</span>
        <span>Аудит задач</span>
      </a>
      <span class="topbar-note">Практическая работа №14 · Vue 3</span>
    </header>

    <main class="content">
      <section class="hero">
        <div>
          <p class="eyebrow">ОПТИМИЗАЦИЯ И КАЧЕСТВО</p>
          <h1>Проверка приложения задач</h1>
          <p class="hero-text">Исправление дефектов, безопасная обработка данных и измерение лишней работы.</p>
        </div>
        <span class="version-chip">PR13 → PR14</span>
      </section>

      <section class="stats">
        <article class="stat-card"><span>Всего задач</span><strong>{{ totalCount }}</strong></article>
        <article class="stat-card"><span>Выполнено</span><strong>{{ completedCount }}</strong></article>
        <article class="stat-card"><span>Найдено дефектов в dataset</span><strong>{{ bugCases.length }}</strong></article>
      </section>

      <section class="panel">
        <div class="section-heading">
          <div><p class="eyebrow">СПИСОК ДЕЛ</p><h2>Мои задачи</h2></div>
          <span class="count-label">{{ visibleTasks.length }} показано</span>
        </div>
        <form class="create-form" @submit.prevent="submitTask">
          <label class="sr-only" for="task-title">Название новой задачи</label>
          <input id="task-title" v-model="newTitle" maxlength="100" placeholder="Например, проверить отчёт">
          <button class="primary-button" type="submit">Добавить</button>
        </form>
        <p v-if="formError" class="field-error" role="alert">{{ formError }}</p>

        <FilterPanel
          :filters="filters"
          :active-filter="activeFilter"
          :query="searchQuery"
          @update:filter="activeFilter = $event"
          @update:query="searchQuery = $event"
        />

        <div v-if="currentState === 'loading'" class="state-message"><span class="loader"></span><h3>Загрузка задач…</h3></div>
        <div v-else-if="currentState === 'error'" class="state-message error-state">
          <h3>Не удалось загрузить список</h3><p>{{ error }}</p>
          <button class="secondary-button" type="button" @click="loadTasks">Повторить</button>
        </div>
        <div v-else-if="currentState === 'empty'" class="state-message">
          <h3>Ничего не найдено</h3><p>Измени запрос или сбрось фильтры.</p>
          <button class="secondary-button" type="button" @click="activeFilter = 'all'; searchQuery = ''">Сбросить фильтры</button>
        </div>
        <ItemList v-else :items="visibleTasks" @toggle="changeTaskStatus" @remove="deleteTask" />
      </section>

      <section class="panel">
        <div class="section-heading">
          <div><p class="eyebrow">B01–B04</p><h2>Найденные дефекты</h2></div>
          <span class="count-label">bug_cases.json</span>
        </div>
        <div class="bug-grid">
          <article v-for="bug in bugCases" :key="bug.id" class="bug-card">
            <span class="bug-id">{{ bug.id }}</span>
            <p>{{ bug.description }}</p>
            <span class="fixed-label">Исправлено</span>
          </article>
        </div>
      </section>

      <section class="panel">
        <div class="section-heading">
          <div><p class="eyebrow">НЕГАТИВНЫЕ ДАННЫЕ</p><h2>Проверка пропущенных полей</h2></div>
          <span class="count-label">broken_items.json</span>
        </div>
        <p class="section-description">Приложение безопасно отображает записи, даже если у них отсутствует название или оно равно null.</p>
        <div class="broken-list">
          <article v-for="item in brokenItems" :key="item.id" class="broken-row">
            <strong>#{{ item.id }}</strong>
            <span>{{ item.title }}</span>
            <span :class="item.active ? 'active-state' : 'inactive-state'">{{ item.active ? 'Активна' : 'Неактивна' }}</span>
            <small v-if="item.warning">{{ item.warning }}</small>
          </article>
        </div>
      </section>

      <section class="panel">
        <div class="section-heading">
          <div><p class="eyebrow">PERFORMANCE</p><h2>Измерение производительности</h2></div>
          <span class="count-label">performance_cases.json</span>
        </div>
        <p class="section-description">Сравнение модели «до» (три одинаковых фильтрационных прохода) и «после» (один проход, результат хранится в computed).</p>
        <button class="primary-button" type="button" @click="runBenchmarks">Запустить измерение</button>
        <div v-if="benchmarkWasRun" class="benchmark-results">
          <article v-for="result in performanceResults" :key="result.id" class="benchmark-card">
            <h3>{{ result.title }}</h3>
            <div class="timing-grid">
              <div><span>До, мс</span><strong>{{ result.before }}</strong></div>
              <div><span>После, мс</span><strong>{{ result.after }}</strong></div>
              <div><span>Разница, мс</span><strong>{{ (result.before - result.after).toFixed(3) }}</strong></div>
            </div>
            <p>{{ result.detail }}</p>
          </article>
        </div>
        <p v-else class="hint">Нажми кнопку, чтобы получить замеры в текущем браузере. Значения зависят от устройства и нагрузки.</p>
      </section>

      <section class="panel">
        <div class="section-heading">
          <div><p class="eyebrow">QUALITY CHECKLIST</p><h2>Контроль качества</h2></div>
          <span class="count-label">quality_checklist.csv</span>
        </div>
        <div class="checklist">
          <div v-for="entry in checklist" :key="entry.check" class="check-row">
            <span>{{ entry.check }}</span>
            <span class="check-status">{{ entry.status || 'Проверяется' }}</span>
          </div>
        </div>
      </section>
    </main>
    <footer class="footer">Практическая работа №14 · Vue 3 · Composition API</footer>
  </div>
</template>

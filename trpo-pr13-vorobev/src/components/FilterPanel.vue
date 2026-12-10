<script setup>
defineProps({
  filters: { type: Array, required: true },
  activeFilter: { type: String, required: true },
  query: { type: String, required: true },
});

const emit = defineEmits(['update:filter', 'update:query']);

function selectFilter(id) {
  emit('update:filter', id);
}

function updateQuery(event) {
  emit('update:query', event.target.value);
}
</script>

<template>
  <div class="filter-panel">
    <div class="filter-tabs" role="group" aria-label="Фильтр по статусу">
      <button
        v-for="filter in filters"
        :key="filter.id"
        class="filter-button"
        :class="{ active: activeFilter === filter.id }"
        type="button"
        :aria-pressed="activeFilter === filter.id"
        @click="selectFilter(filter.id)"
      >
        {{ filter.title }}
      </button>
    </div>

    <label class="search-field">
      <span class="sr-only">Поиск задач</span>
      <span class="search-icon" aria-hidden="true">⌕</span>
      <input
        :value="query"
        type="search"
        placeholder="Найти задачу"
        @input="updateQuery"
      >
    </label>
  </div>
</template>

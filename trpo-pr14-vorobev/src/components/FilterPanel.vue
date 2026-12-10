<script setup>
defineProps({
  filters: { type: Array, required: true },
  activeFilter: { type: String, required: true },
  query: { type: String, required: true },
});
const emit = defineEmits(['update:filter', 'update:query']);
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
        @click="emit('update:filter', filter.id)"
      >
        {{ filter.title }}
      </button>
    </div>
    <label class="search-field">
      <span class="sr-only">Поиск задач</span>
      <span aria-hidden="true" class="search-icon">⌕</span>
      <input
        :value="query"
        type="search"
        placeholder="Найти задачу"
        @input="emit('update:query', $event.target.value)"
      >
    </label>
  </div>
</template>

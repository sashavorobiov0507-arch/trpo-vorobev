<script setup>
import { computed } from 'vue';

const props = defineProps({
  item: { type: Object, required: true },
});
const emit = defineEmits(['toggle', 'remove']);

const statusLabels = { new: 'Новая', doing: 'В работе', done: 'Готово' };
const statusLabel = computed(() => statusLabels[props.item.status] ?? 'Неизвестно');
const priorityLabel = computed(() => ({
  1: 'Низкий приоритет',
  2: 'Обычный приоритет',
  3: 'Высокий приоритет',
}[props.item.priority] ?? 'Без приоритета'));
</script>

<template>
  <article class="task-card" :class="'status-' + item.status">
    <div class="task-copy">
      <span class="task-dot" aria-hidden="true"></span>
      <div>
        <h3>{{ item.title }}</h3>
        <div class="task-meta">
          <span>{{ statusLabel }}</span>
          <span>{{ priorityLabel }}</span>
        </div>
      </div>
    </div>
    <div class="task-actions">
      <button class="text-button" type="button" @click="emit('toggle', item.id)">
        Следующий статус
      </button>
      <button class="icon-button" type="button" :aria-label="`Удалить ${item.title}`" @click="emit('remove', item.id)">
        ×
      </button>
    </div>
  </article>
</template>

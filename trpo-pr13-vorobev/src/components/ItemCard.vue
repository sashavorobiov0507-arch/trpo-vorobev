<script setup>
import { computed } from 'vue';

const statusLabels = {
  new: 'Новая',
  doing: 'В работе',
  done: 'Готово',
};

const priorityLabels = {
  1: 'Низкий приоритет',
  2: 'Обычный приоритет',
  3: 'Высокий приоритет',
};

const props = defineProps({
  item: {
    type: Object,
    required: true,
    validator(item) {
      return Number.isInteger(item.id)
        && typeof item.title === 'string'
        && Object.hasOwn(statusLabels, item.status);
    },
  },
});

const emit = defineEmits(['select', 'remove']);

const statusLabel = computed(() => statusLabels[props.item.status]);
const priorityLabel = computed(() =>
  priorityLabels[props.item.priority] ?? 'Без приоритета'
);

function selectItem() {
  emit('select', props.item.id);
}

function removeItem() {
  emit('remove', props.item.id);
}
</script>

<template>
  <article class="item-card" :class="'status-' + item.status">
    <div class="item-main">
      <span class="item-marker" aria-hidden="true"></span>
      <div class="item-copy">
        <h3>{{ item.title }}</h3>
        <div class="item-meta">
          <span class="status-label">{{ statusLabel }}</span>
          <span class="priority-label">{{ priorityLabel }}</span>
        </div>
      </div>
    </div>

    <div class="item-actions">
      <button class="text-button" type="button" @click="selectItem">
        Изменить статус
      </button>
      <button
        class="icon-button"
        type="button"
        :aria-label="'Удалить ' + item.title"
        @click="removeItem"
      >
        ×
      </button>
    </div>
  </article>
</template>

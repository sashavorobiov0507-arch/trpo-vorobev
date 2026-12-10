<script setup>
import ItemCard from './ItemCard.vue';

defineProps({
  items: { type: Array, required: true },
});

defineEmits(['select', 'remove']);
</script>

<template>
  <div class="item-list">
    <ItemCard
      v-for="item in items"
      :key="item.id"
      :item="item"
      @select="$emit('select', $event)"
      @remove="$emit('remove', $event)"
    />
  </div>
</template>

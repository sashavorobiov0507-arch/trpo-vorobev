<script>
import ItemCard from './ItemCard.vue';

export default {
  name: 'ItemList',
  components: {
    ItemCard,
  },
  props: {
    items: {
      type: Array,
      required: true,
    },
  },
  emits: ['select', 'remove'],
};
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

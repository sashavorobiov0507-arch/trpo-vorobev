<script setup>
defineProps({
  cities: { type: Array, required: true },
  modelValue: { type: String, default: '' },
  disabled: { type: Boolean, default: false },
})
defineEmits(['update:modelValue'])
</script>

<template>
  <label class="field-label" for="city-select">Город</label>
  <div class="select-wrap">
    <select
      id="city-select"
      :value="modelValue"
      :disabled="disabled"
      @change="$emit('update:modelValue', $event.target.value)"
    >
      <option value="">Выберите город</option>
      <option v-for="city in cities" :key="city.id" :value="city.id">
        {{ city.name }}
      </option>
    </select>
    <span aria-hidden="true">⌄</span>
  </div>
</template>
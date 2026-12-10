<script setup>
import { computed } from 'vue'
defineProps({ days: { type: Array, required: true } })

const weekday = (value, index) => {
  if (index === 0) return 'Сегодня'
  if (index === 1) return 'Завтра'
  return new Intl.DateTimeFormat('ru-RU', { weekday: 'long' }).format(new Date(`${value}T12:00:00`))
}
const formatDate = (value) => new Intl.DateTimeFormat('ru-RU', { day: 'numeric', month: 'short' }).format(new Date(`${value}T12:00:00`))
</script>

<template>
  <section class="forecast-section">
    <div class="section-heading">
      <div><p class="eyebrow">ПЛАНИРУЙТЕ ДЕНЬ</p><h2>Прогноз на 3 дня</h2></div>
      <span class="section-note">Ежедневно</span>
    </div>
    <div class="forecast-grid">
      <article v-for="(day, index) in days" :key="day.date" class="forecast-card">
        <div class="forecast-date">
          <b>{{ weekday(day.date, index) }}</b>
          <small>{{ formatDate(day.date) }}</small>
        </div>
        <span class="forecast-icon">{{ day.icon }}</span>
        <p class="forecast-condition">{{ day.description }}</p>
        <div class="temperatures">
          <strong>{{ day.max }}°</strong>
          <span>{{ day.min }}°</span>
        </div>
      </article>
    </div>
  </section>
</template>
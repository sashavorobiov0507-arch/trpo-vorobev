<script setup>
defineProps({ weather: { type: Object, required: true }, cityName: { type: String, required: true } })
</script>

<template>
  <section class="current-card">
    <div class="current-main">
      <div>
        <p class="eyebrow">СЕЙЧАС В ГОРОДЕ</p>
        <h2>{{ cityName }}</h2>
        <p class="condition">{{ weather.description }}</p>
      </div>
      <div class="current-temp">
        <span class="weather-icon">{{ weather.icon }}</span>
        <strong>{{ weather.temperature }}°</strong>
      </div>
    </div>
    <div class="weather-meta">
      <div class="meta-item">
        <span class="meta-icon">💨</span>
        <span><small>Ветер</small><b>{{ weather.wind.toFixed(1) }} м/с</b></span>
      </div>
      <div class="meta-item">
        <span class="meta-icon">🌡️</span>
        <span><small>Погодный код</small><b>{{ weather.code }}</b></span>
      </div>
    </div>
  </section>
</template>
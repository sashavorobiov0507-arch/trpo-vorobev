<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import CitySelector from './components/CitySelector.vue'
import CurrentWeather from './components/CurrentWeather.vue'
import ForecastList from './components/ForecastList.vue'
import { cities } from './data/dataset'
import { useWeather } from './composables/useWeather'

const selectedCityId = ref(cities[0]?.id || '')
const offline = ref(false)
const scenario = ref('normal')
const { data, loading, error, updatedAt, source, loadWeather, reset } = useWeather()

const selectedCity = computed(() => cities.find((city) => city.id === selectedCityId.value) || null)
const formattedUpdate = computed(() => updatedAt.value
  ? new Intl.DateTimeFormat('ru-RU', { hour: '2-digit', minute: '2-digit', day: 'numeric', month: 'long' }).format(updatedAt.value)
  : '')

async function refresh() {
  if (scenario.value === 'empty') {
    selectedCityId.value = ''
    reset()
    await loadWeather(null)
    return
  }
  await loadWeather(selectedCity.value, {
    offline: offline.value,
    scenario: scenario.value === 'normal' ? '' : scenario.value,
  })
}

watch(selectedCityId, () => {
  if (selectedCity.value) refresh()
  else reset()
})

watch(offline, () => {
  if (selectedCity.value) refresh()
})

onMounted(() => {
  if (selectedCity.value) refresh()
})
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <a class="brand" href="#" aria-label="Weather Manager">
        <span class="brand-mark">☼</span>
        <span>weather<span class="brand-light">desk</span></span>
      </a>
      <div class="topbar-right"><span class="live-dot"></span> Погодный менеджер <span class="topbar-divider">/</span> Практическая №15</div>
    </header>

    <main class="page-content">
      <section class="hero">
        <div class="hero-copy">
          <span class="hero-tag"><span class="tag-spark">✦</span> YOUR DAILY FORECAST</span>
          <h1>Погода под<br /><em>контролем.</em></h1>
          <p>Актуальные условия и прогноз на ближайшие дни в одном месте. Выберите город — остальное мы сделаем.</p>
        </div>
        <div class="hero-art" aria-hidden="true">
          <div class="sun-halo"></div><div class="sun-core"></div>
          <span class="cloud cloud-one"></span><span class="cloud cloud-two"></span>
          <span class="art-spark spark-one">✦</span><span class="art-spark spark-two">✧</span>
        </div>
      </section>

      <section class="control-panel">
        <div class="control-left">
          <div class="control-icon">⌖</div>
          <div class="control-copy">
            <label class="eyebrow" for="city-select">ВАША ЛОКАЦИЯ</label>
            <CitySelector v-model="selectedCityId" :cities="cities" :disabled="loading" />
          </div>
        </div>
        <div class="control-actions">
          <label class="offline-toggle">
            <input v-model="offline" type="checkbox" />
            <span class="toggle-track"></span>
            <span>Демо-режим</span>
          </label>
          <button class="refresh-button" type="button" :disabled="loading || !selectedCity" @click="refresh">
            <span :class="{ spinning: loading }">↻</span> {{ loading ? 'Загрузка' : 'Обновить' }}
          </button>
        </div>
      </section>

      <div class="status-line" aria-live="polite">
        <span v-if="source === 'demo'" class="source-pill demo-pill">● OFFLINE DEMO</span>
        <span v-else-if="source === 'api' && data" class="source-pill">● OPEN-METEO LIVE</span>
        <span v-if="formattedUpdate" class="updated-label">Обновлено в {{ formattedUpdate }}</span>
      </div>

      <section v-if="loading" class="state-card loading-state" aria-live="polite">
        <span class="loader"></span><h2>Получаем прогноз…</h2><p>Запрашиваем погодные данные для выбранного города.</p>
      </section>
      <section v-else-if="error" class="state-card error-state" role="alert">
        <div class="state-symbol">!</div><h2>Не удалось загрузить погоду</h2><p>{{ error }}</p>
        <button class="secondary-button" type="button" @click="refresh">Попробовать снова</button>
      </section>
      <section v-else-if="!selectedCity || !data" class="state-card empty-state">
        <div class="state-symbol">⌖</div><h2>Выберите город</h2><p>После выбора города здесь появятся текущая погода и прогноз.</p>
      </section>
      <template v-else>
        <CurrentWeather :weather="data.current" :city-name="selectedCity.name" />
        <ForecastList :days="data.days" />
      </template>

      <section class="testing-panel">
        <div class="testing-heading">
          <div><p class="eyebrow">ДЛЯ ПРОВЕРКИ</p><h2>Сценарии приложения</h2></div>
          <span class="testing-caption">Учебные тесты состояний</span>
        </div>
        <div class="scenario-row">
          <label for="scenario-select">Сценарий</label>
          <select id="scenario-select" v-model="scenario">
            <option value="normal">Обычная загрузка</option>
            <option value="network">Недоступная сеть</option>
            <option value="invalid">Некорректный ответ API</option>
            <option value="empty">Город не выбран</option>
          </select>
          <button class="test-button" type="button" :disabled="loading" @click="refresh">Запустить тест</button>
        </div>
        <p class="testing-help">Выберите сценарий и нажмите «Запустить тест». Для реального запроса выберите «Обычная загрузка» и отключите демо-режим.</p>
      </section>

      <footer class="footer">
        <span>WEATHERDESK <b>·</b> TRPO / 2026</span>
        <span>Данные прогноза: <a href="https://open-meteo.com/" target="_blank" rel="noreferrer">Open-Meteo</a></span>
      </footer>
    </main>
  </div>
</template>
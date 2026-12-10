import { ref } from 'vue'
import { apiParameters, demoForecast, describeWeather, weatherIcon } from '../data/dataset'

function validateForecast(payload) {
  const current = payload?.current
  const daily = payload?.daily
  const requiredCurrent = apiParameters.current
  const requiredDaily = apiParameters.daily

  if (!current || !daily) throw new Error('Сервис вернул неполные данные: отсутствует current или daily.')
  if (!requiredCurrent.every((field) => Object.hasOwn(current, field))) {
    throw new Error('Некорректный ответ: в current отсутствуют ожидаемые поля.')
  }
  if (!requiredDaily.every((field) => Object.hasOwn(daily, field))) {
    throw new Error('Некорректный ответ: в daily отсутствуют ожидаемые поля.')
  }

  const count = daily.time?.length
  if (!Array.isArray(daily.time) || !count ||
      !Array.isArray(daily.temperature_2m_max) ||
      !Array.isArray(daily.temperature_2m_min) ||
      !Array.isArray(daily.weather_code) ||
      daily.temperature_2m_max.length !== count ||
      daily.temperature_2m_min.length !== count ||
      daily.weather_code.length !== count) {
    throw new Error('Некорректный ответ: массивы прогноза имеют разную длину или пусты.')
  }
  if (!Number.isFinite(Number(current.temperature_2m)) ||
      !Number.isFinite(Number(current.wind_speed_10m))) {
    throw new Error('Некорректный ответ: значения текущей погоды не являются числами.')
  }
}

function normalizeForecast(payload) {
  validateForecast(payload)
  const current = payload.current
  const daily = payload.daily
  return {
    current: {
      temperature: Math.round(current.temperature_2m),
      code: Number(current.weather_code),
      description: describeWeather(Number(current.weather_code)),
      icon: weatherIcon(Number(current.weather_code)),
      wind: Number(current.wind_speed_10m),
    },
    days: daily.time.map((date, index) => {
      const code = Number(daily.weather_code[index])
      return {
        date,
        code,
        description: describeWeather(code),
        icon: weatherIcon(code),
        max: Math.round(daily.temperature_2m_max[index]),
        min: Math.round(daily.temperature_2m_min[index]),
      }
    }),
  }
}

export function useWeather() {
  const data = ref(null)
  const loading = ref(false)
  const error = ref('')
  const updatedAt = ref(null)
  const source = ref('api')

  async function loadWeather(city, options = {}) {
    if (!city) {
      data.value = null
      error.value = 'Сначала выберите город.'
      source.value = 'none'
      return
    }
    if (loading.value) return

    loading.value = true
    error.value = ''
    source.value = options.offline ? 'demo' : 'api'

    try {
      let payload
      if (options.scenario === 'network') {
        throw new Error('Не удалось подключиться к Open-Meteo. Проверьте интернет и повторите попытку.')
      }
      if (options.scenario === 'invalid') {
        payload = { current: { temperature_2m: 'не число' }, daily: {} }
      } else if (options.offline) {
        payload = demoForecast
      } else {
        const url = new URL('https://api.open-meteo.com/v1/forecast')
        url.searchParams.set('latitude', String(city.latitude))
        url.searchParams.set('longitude', String(city.longitude))
        url.searchParams.set('current', apiParameters.current.join(','))
        url.searchParams.set('daily', apiParameters.daily.join(','))
        url.searchParams.set('timezone', city.timezone)
        url.searchParams.set('forecast_days', '3')

        const response = await fetch(url)
        if (!response.ok) throw new Error(`Ошибка сервера: HTTP ${response.status}. Попробуйте обновить данные.`)
        payload = await response.json()
      }

      data.value = normalizeForecast(payload)
      updatedAt.value = new Date()
    } catch (err) {
      data.value = null
      error.value = err instanceof SyntaxError
        ? 'Сервис вернул данные в неизвестном формате. Попробуйте позже.'
        : (err?.message || 'Неизвестная ошибка при загрузке погоды.')
    } finally {
      loading.value = false
    }
  }

  function reset() {
    data.value = null
    error.value = ''
    updatedAt.value = null
    source.value = 'none'
  }

  return { data, loading, error, updatedAt, source, loadWeather, reset }
}
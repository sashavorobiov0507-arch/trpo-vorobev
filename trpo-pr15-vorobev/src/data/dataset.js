import citiesCsv from '../../dataset/cities.csv?raw'
import apiFields from '../../dataset/api_fields.json'
import weatherCodes from '../../dataset/weather_codes.json'
import mockForecast from '../../dataset/mock_forecast.json'

function parseCities(csv) {
  const lines = csv.trim().split(/\r?\n/)
  const headers = lines.shift().split(';')
  return lines
    .filter(Boolean)
    .map((line) => {
      const values = line.split(';')
      return Object.fromEntries(headers.map((header, index) => [header, values[index]]))
    })
    .map((city, index) => ({
      id: `${city.name}-${index}`,
      name: city.name,
      latitude: Number(city.latitude),
      longitude: Number(city.longitude),
      timezone: city.timezone,
    }))
    .filter((city) => city.name && Number.isFinite(city.latitude) && Number.isFinite(city.longitude))
}

export const cities = parseCities(citiesCsv)
export const apiParameters = apiFields
export const weatherDictionary = weatherCodes
export const demoForecast = mockForecast

export function describeWeather(code) {
  const known = weatherDictionary[String(code)]
  if (known) return known
  if (code >= 51 && code <= 67) return 'Осадки'
  if (code >= 71 && code <= 77) return 'Снег'
  if (code >= 80 && code <= 82) return 'Ливень'
  if (code >= 95) return 'Гроза'
  return 'Условия неизвестны'
}

export function weatherIcon(code) {
  if (code === 0 || code === 1) return '☀️'
  if (code === 2) return '🌤️'
  if (code === 3) return '☁️'
  if ((code >= 51 && code <= 67) || (code >= 80 && code <= 82)) return '🌧️'
  if (code >= 71 && code <= 77) return '❄️'
  if (code >= 95) return '⛈️'
  return '🌡️'
}
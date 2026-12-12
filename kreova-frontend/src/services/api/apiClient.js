import axios from 'axios'

/**
 * Axios client pre-configured for future Laravel API integration.
 * Not invoked while VITE_CONTENT_SOURCE is set to 'json'.
 */
const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000/api/v1',
  timeout: 10000,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

apiClient.interceptors.request.use((config) => {
  const lang = localStorage.getItem('kreova_lang') || 'id'
  config.headers['Accept-Language'] = lang
  return config
})

export default apiClient

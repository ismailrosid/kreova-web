import { jsonProvider } from './jsonProvider'
import apiClient from '@/services/api/apiClient'

/**
 * Future Laravel API provider.
 * Enable by setting VITE_CONTENT_SOURCE=api when backend endpoints are ready.
 */
const apiProvider = {
  async getHomeContent(lang) {
    const { data } = await apiClient.get('/home', { params: { lang } })
    return data
  },
  async getNavigation(lang) {
    const { data } = await apiClient.get('/navigation', { params: { lang } })
    return data
  },
  async getServices(lang) {
    const { data } = await apiClient.get('/services', { params: { lang } })
    return data
  },
  async getPortfolio(lang) {
    const { data } = await apiClient.get('/portfolio', { params: { lang } })
    return data
  },
  async getSiteSettings(lang) {
    const { data } = await apiClient.get('/site-settings', { params: { lang } })
    return data
  },
}

const useApi = import.meta.env.VITE_CONTENT_SOURCE === 'api'
const activeProvider = useApi ? apiProvider : jsonProvider

export const contentService = {
  getHomeContent: (lang) => activeProvider.getHomeContent(lang),
  getNavigation: (lang) => activeProvider.getNavigation(lang),
  getServices: (lang) => activeProvider.getServices(lang),
  getPortfolio: (lang) => activeProvider.getPortfolio(lang),
  getSiteSettings: (lang) => activeProvider.getSiteSettings(lang),
}

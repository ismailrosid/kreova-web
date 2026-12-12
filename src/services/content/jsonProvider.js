import homeId from '@/data/home/id.json'
import homeEn from '@/data/home/en.json'
import navigationData from '@/data/navigation.json'
import servicesData from '@/data/services.json'
import portfolioData from '@/data/portfolio.json'
import siteSettingsData from '@/data/site-settings.json'

export const ADMIN_DB_STORAGE_KEY = 'kreova_admin_db_v1'

const resolveLang = (lang) => (lang === 'en' ? 'en' : 'id')

export function getDefaultDatabaseSnapshot() {
  return structuredClone({
    home: {
      id: homeId,
      en: homeEn,
    },
    navigation: navigationData,
    services: servicesData,
    portfolio: portfolioData,
    siteSettings: siteSettingsData,
  })
}

function readStoredDb() {
  if (typeof window === 'undefined') return null
  try {
    const raw = localStorage.getItem(ADMIN_DB_STORAGE_KEY)
    return raw ? JSON.parse(raw) : null
  } catch {
    return null
  }
}

function getDb() {
  return readStoredDb() || getDefaultDatabaseSnapshot()
}

export const jsonProvider = {
  async getHomeContent(lang) {
    return getDb().home[resolveLang(lang)]
  },

  async getNavigation(lang) {
    return getDb().navigation[resolveLang(lang)]
  },

  async getServices(lang) {
    return getDb().services[resolveLang(lang)]
  },

  async getPortfolio(lang) {
    return getDb().portfolio[resolveLang(lang)]
  },

  async getSiteSettings(lang) {
    return getDb().siteSettings[resolveLang(lang)]
  },
}

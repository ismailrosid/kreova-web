import { defineStore } from 'pinia'
import { ref } from 'vue'
import {
  ADMIN_DB_STORAGE_KEY,
  getDefaultDatabaseSnapshot,
} from '@/services/content/jsonProvider'

function loadInitialDb() {
  if (typeof window !== 'undefined') {
    try {
      const raw = localStorage.getItem(ADMIN_DB_STORAGE_KEY)
      if (raw) return JSON.parse(raw)
    } catch {
      // Fallback to defaults if stored JSON is corrupted
    }
  }
  return getDefaultDatabaseSnapshot()
}

export const useAdminStore = defineStore('admin', () => {
  const db = ref(loadInitialDb())
  const lastSavedAt = ref(null)

  function persist() {
    if (typeof window !== 'undefined') {
      localStorage.setItem(ADMIN_DB_STORAGE_KEY, JSON.stringify(db.value))
    }
    lastSavedAt.value = new Date().toLocaleTimeString()
  }

  function resetToDefaults() {
    db.value = getDefaultDatabaseSnapshot()
    if (typeof window !== 'undefined') {
      localStorage.removeItem(ADMIN_DB_STORAGE_KEY)
    }
    lastSavedAt.value = null
  }

  function addService(lang, service) {
    db.value.services[lang].push(service)
    persist()
  }

  function deleteService(lang, index) {
    db.value.services[lang].splice(index, 1)
    persist()
  }

  function addPortfolioItem(lang, item) {
    db.value.portfolio[lang].items.unshift(item)
    persist()
  }

  function deletePortfolioItem(lang, index) {
    db.value.portfolio[lang].items.splice(index, 1)
    persist()
  }

  function addTestimonial(lang, item) {
    db.value.home[lang].testimonials.items.push(item)
    persist()
  }

  function deleteTestimonial(lang, index) {
    db.value.home[lang].testimonials.items.splice(index, 1)
    persist()
  }

  return {
    db,
    lastSavedAt,
    persist,
    resetToDefaults,
    addService,
    deleteService,
    addPortfolioItem,
    deletePortfolioItem,
    addTestimonial,
    deleteTestimonial,
  }
})

import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

const STORAGE_KEY = 'kreova_lang'
const SUPPORTED_LANGS = ['id', 'en']

export const useLanguageStore = defineStore('language', () => {
  const saved = typeof window !== 'undefined' ? localStorage.getItem(STORAGE_KEY) : null
  const initialLang = SUPPORTED_LANGS.includes(saved) ? saved : 'id'

  const currentLang = ref(initialLang)

  if (typeof document !== 'undefined') {
    document.documentElement.lang = initialLang
  }

  const isIndonesian = computed(() => currentLang.value === 'id')
  const isEnglish = computed(() => currentLang.value === 'en')

  function setLanguage(lang) {
    if (!SUPPORTED_LANGS.includes(lang) || lang === currentLang.value) return
    currentLang.value = lang
    if (typeof window !== 'undefined') {
      localStorage.setItem(STORAGE_KEY, lang)
    }
    if (typeof document !== 'undefined') {
      document.documentElement.lang = lang
    }
  }

  function toggleLanguage() {
    setLanguage(currentLang.value === 'id' ? 'en' : 'id')
  }

  return {
    currentLang,
    isIndonesian,
    isEnglish,
    setLanguage,
    toggleLanguage,
  }
})

import { ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useLanguageStore } from '@/stores/languageStore'
import { contentService } from '@/services/content/contentService'

export function useHomeContent() {
  const languageStore = useLanguageStore()
  const { currentLang } = storeToRefs(languageStore)

  const homeContent = ref(null)
  const services = ref([])
  const portfolio = ref({ categories: [], items: [] })
  const isLoading = ref(true)
  const error = ref(null)

  async function loadHomeData(lang) {
    isLoading.value = true
    error.value = null
    try {
      const [homeRes, servicesRes, portfolioRes] = await Promise.all([
        contentService.getHomeContent(lang),
        contentService.getServices(lang),
        contentService.getPortfolio(lang),
      ])
      homeContent.value = homeRes
      services.value = servicesRes
      portfolio.value = portfolioRes
    } catch (err) {
      error.value = err?.message || 'Failed to load homepage content.'
    } finally {
      isLoading.value = false
    }
  }

  watch(
    currentLang,
    (newLang) => {
      loadHomeData(newLang)
    },
    { immediate: true }
  )

  return {
    currentLang,
    homeContent,
    services,
    portfolio,
    isLoading,
    error,
    reload: () => loadHomeData(currentLang.value),
  }
}

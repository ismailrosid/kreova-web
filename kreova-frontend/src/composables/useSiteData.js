import { ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useLanguageStore } from '@/stores/languageStore'
import { contentService } from '@/services/content/contentService'

export function useSiteData() {
  const languageStore = useLanguageStore()
  const { currentLang } = storeToRefs(languageStore)

  const navigation = ref(null)
  const siteSettings = ref(null)
  const isLoading = ref(true)

  async function loadSiteData(lang) {
    isLoading.value = true
    try {
      const [navRes, settingsRes] = await Promise.all([
        contentService.getNavigation(lang),
        contentService.getSiteSettings(lang),
      ])
      navigation.value = navRes
      siteSettings.value = settingsRes
    } finally {
      isLoading.value = false
    }
  }

  watch(
    currentLang,
    (newLang) => {
      loadSiteData(newLang)
    },
    { immediate: true }
  )

  return {
    currentLang,
    navigation,
    siteSettings,
    isLoading,
  }
}

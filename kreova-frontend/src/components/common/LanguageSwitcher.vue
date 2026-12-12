<script setup>
import { storeToRefs } from 'pinia'
import { useLanguageStore } from '@/stores/languageStore'

const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)
</script>

<template>
  <div
    class="inline-flex items-center rounded-md border border-border bg-surface-alt p-0.5"
    role="group"
    aria-label="Language switcher"
  >
    <button
      type="button"
      :aria-pressed="currentLang === 'id'"
      class="rounded px-2.5 py-1 text-xs font-semibold transition-colors cursor-pointer"
      :class="
        currentLang === 'id'
          ? 'bg-navy text-white shadow-2xs'
          : 'text-muted hover:text-navy'
      "
      @click="languageStore.setLanguage('id')"
    >
      ID
    </button>
    <button
      type="button"
      :aria-pressed="currentLang === 'en'"
      class="rounded px-2.5 py-1 text-xs font-semibold transition-colors cursor-pointer"
      :class="
        currentLang === 'en'
          ? 'bg-navy text-white shadow-2xs'
          : 'text-muted hover:text-navy'
      "
      @click="languageStore.setLanguage('en')"
    >
      EN
    </button>
  </div>
</template>

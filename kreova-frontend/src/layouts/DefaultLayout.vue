<script setup>
import AppHeader from '@/components/common/AppHeader.vue'
import AppFooter from '@/components/common/AppFooter.vue'
import { useSiteData } from '@/composables/useSiteData'

const { navigation, siteSettings } = useSiteData()
</script>

<template>
  <div class="flex min-h-screen flex-col bg-surface text-ink">
    <AppHeader :navigation="navigation" />
    <main class="flex-1">
      <slot />
    </main>
    <AppFooter :settings="siteSettings" />
  </div>
</template>

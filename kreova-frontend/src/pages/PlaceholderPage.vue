<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { ArrowLeft } from 'lucide-vue-next'
import BaseButton from '@/components/common/BaseButton.vue'
import { useHomeContent } from '@/composables/useHomeContent'
import { useSeo } from '@/composables/useSeo'

const route = useRoute()
const { homeContent } = useHomeContent()

const pageTitle = computed(() => {
  const baseTitle = route.meta?.titleKey || route.name || 'KREOVA'
  return route.params.slug ? `${baseTitle} — ${route.params.slug}` : baseTitle
})

useSeo(() => ({
  title: `${pageTitle.value} | KREOVA`,
  description: homeContent.value?.seo?.description,
}))
</script>

<template>
  <section class="bg-surface-alt py-20 sm:py-28">
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
      <p
        v-if="homeContent?.placeholder?.eyebrow"
        class="text-xs font-semibold tracking-[0.16em] text-blue uppercase"
      >
        {{ homeContent.placeholder.eyebrow }}
      </p>
      <h1 class="mt-4 font-heading text-3xl font-bold tracking-tight text-navy sm:text-4xl">
        {{ pageTitle }}
      </h1>
      <p
        v-if="homeContent?.placeholder?.description"
        class="mt-4 text-base leading-relaxed text-muted"
      >
        {{ homeContent.placeholder.description }}
      </p>
      <div class="mt-8">
        <BaseButton to="/" variant="primary" size="md">
          <ArrowLeft class="h-4 w-4" />
          <span>{{ homeContent?.placeholder?.backHomeLabel }}</span>
        </BaseButton>
      </div>
    </div>
  </section>
</template>

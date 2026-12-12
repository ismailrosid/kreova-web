<script setup>
import { RouterLink } from 'vue-router'
import { Globe, Cpu, Palette, Film, TrendingUp, ArrowRight, Check } from 'lucide-vue-next'
import SectionHeader from '@/components/common/SectionHeader.vue'
import BaseButton from '@/components/common/BaseButton.vue'
import { useScrollReveal } from '@/composables/useScrollReveal'

defineProps({
  sectionMeta: {
    type: Object,
    required: true,
  },
  services: {
    type: Array,
    default: () => [],
  },
})

const iconMap = {
  Globe,
  Cpu,
  Palette,
  Film,
  TrendingUp,
}

const { targetRef, isVisible } = useScrollReveal()
</script>

<template>
  <section
    id="services"
    ref="targetRef"
    class="reveal-section border-y border-border bg-surface-alt py-16 sm:py-20 lg:py-24"
    :class="{ 'is-visible': isVisible }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
        <SectionHeader
          :eyebrow="sectionMeta.eyebrow"
          :title="sectionMeta.title"
          :description="sectionMeta.description"
        />
        <BaseButton
          v-if="sectionMeta.allServicesLink"
          :to="sectionMeta.allServicesLink"
          variant="outline"
          size="md"
        >
          {{ sectionMeta.allServicesLabel }}
        </BaseButton>
      </div>

      <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article
          v-for="service in services"
          :key="service.slug"
          class="group flex flex-col justify-between rounded-lg border border-border bg-white p-6 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-blue/50 hover:shadow-md"
        >
          <div>
            <div
              class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-navy/5 text-blue transition-colors group-hover:bg-navy group-hover:text-white"
            >
              <component :is="iconMap[service.icon] || Globe" class="h-5 w-5" />
            </div>

            <h3 class="mt-5 font-heading text-lg font-bold text-navy">
              {{ service.title }}
            </h3>

            <p class="mt-2.5 text-sm leading-relaxed text-muted">
              {{ service.description }}
            </p>

            <ul v-if="service.features?.length" class="mt-5 space-y-2 border-t border-border pt-4">
              <li
                v-for="feature in service.features"
                :key="feature"
                class="flex items-center gap-2 text-xs font-medium text-ink"
              >
                <Check class="h-3.5 w-3.5 shrink-0 text-cyan" />
                <span>{{ feature }}</span>
              </li>
            </ul>
          </div>

          <div class="mt-6 pt-2">
            <RouterLink
              :to="service.link"
              class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue transition-colors hover:text-navy"
            >
              <span>{{ sectionMeta.exploreLabel }}</span>
              <ArrowRight class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
            </RouterLink>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>

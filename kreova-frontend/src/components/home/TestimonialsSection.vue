<script setup>
import { Quote } from 'lucide-vue-next'
import SectionHeader from '@/components/common/SectionHeader.vue'
import { useScrollReveal } from '@/composables/useScrollReveal'

defineProps({
  data: {
    type: Object,
    default: null,
  },
})

const { targetRef, isVisible } = useScrollReveal()
</script>

<template>
  <section
    v-if="data?.isEnabled && data.items?.length"
    id="testimonials"
    ref="targetRef"
    class="reveal-section border-t border-border bg-surface-alt py-16 sm:py-20 lg:py-24"
    :class="{ 'is-visible': isVisible }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
        <SectionHeader
          :eyebrow="data.eyebrow"
          :title="data.title"
          :description="data.description"
        />
        <span
          v-if="data.demoBadge"
          class="inline-flex items-center rounded border border-orange/40 bg-orange/10 px-2.5 py-1 text-xs font-semibold text-navy"
        >
          {{ data.demoBadge }}
        </span>
      </div>

      <div class="mt-12 grid gap-6 md:grid-cols-3">
        <blockquote
          v-for="item in data.items"
          :key="item.name + item.company"
          class="flex flex-col justify-between rounded-lg border border-border bg-white p-6 shadow-2xs"
        >
          <div>
            <Quote class="h-5 w-5 text-cyan" aria-hidden="true" />
            <p class="mt-4 text-sm leading-relaxed text-ink">
              "{{ item.quote }}"
            </p>
          </div>

          <footer class="mt-6 flex items-center gap-3 border-t border-border pt-4">
            <img
              v-if="item.avatar"
              :src="item.avatar"
              :alt="item.name"
              loading="lazy"
              class="h-10 w-10 rounded-full object-cover"
            />
            <div
              v-else
              class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-xs font-bold text-white"
              aria-hidden="true"
            >
              {{ item.initials }}
            </div>
            <div>
              <cite class="block not-italic font-heading text-sm font-bold text-navy">
                {{ item.name }}
              </cite>
              <p class="text-xs text-muted">
                {{ item.position }} · {{ item.company }}
              </p>
            </div>
          </footer>
        </blockquote>
      </div>
    </div>
  </section>
</template>

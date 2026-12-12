<script setup>
import { Lightbulb, Award, Handshake, ShieldCheck, Layers, Sparkles } from 'lucide-vue-next'
import SectionHeader from '@/components/common/SectionHeader.vue'
import { useScrollReveal } from '@/composables/useScrollReveal'

defineProps({
  data: {
    type: Object,
    required: true,
  },
})

const iconMap = {
  Lightbulb,
  Award,
  Handshake,
  ShieldCheck,
  Layers,
  Sparkles,
}

const { targetRef, isVisible } = useScrollReveal()
</script>

<template>
  <section
    id="why-kreova"
    ref="targetRef"
    class="reveal-section border-y border-border bg-surface-alt py-16 sm:py-20 lg:py-24"
    :class="{ 'is-visible': isVisible }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <SectionHeader
        :eyebrow="data.eyebrow"
        :title="data.title"
        :description="data.description"
        align="center"
      />

      <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div
          v-for="item in data.items"
          :key="item.title"
          class="rounded-lg border border-border bg-white p-6 transition-colors hover:border-cyan/60"
        >
          <div class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-blue/10 text-blue">
            <component :is="iconMap[item.icon] || Sparkles" class="h-5 w-5" />
          </div>
          <h3 class="mt-4 font-heading text-base font-bold text-navy">
            {{ item.title }}
          </h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">
            {{ item.description }}
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

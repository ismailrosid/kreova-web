<script setup>
import { ArrowRight } from 'lucide-vue-next'
import BaseButton from '@/components/common/BaseButton.vue'
import { useScrollReveal } from '@/composables/useScrollReveal'

defineProps({
  data: {
    type: Object,
    required: true,
  },
})

const { targetRef, isVisible } = useScrollReveal()
</script>

<template>
  <section
    ref="targetRef"
    class="reveal-section bg-white py-16 sm:py-20"
    :class="{ 'is-visible': isVisible }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="relative overflow-hidden rounded-xl bg-navy px-6 py-12 sm:px-12 sm:py-16 lg:px-16">
        <!-- Subtle geometric corner accent -->
        <div
          class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border border-cyan/20"
          aria-hidden="true"
        ></div>
        <div
          class="pointer-events-none absolute -right-6 -top-6 h-40 w-40 rounded-full border border-cyan/15"
          aria-hidden="true"
        ></div>

        <div class="relative z-10 flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
          <div class="max-w-2xl">
            <p
              v-if="data.eyebrow"
              class="text-xs font-semibold tracking-[0.16em] text-cyan uppercase"
            >
              {{ data.eyebrow }}
            </p>
            <h2 class="mt-3 font-heading text-2xl font-bold tracking-tight text-white sm:text-3xl lg:text-4xl">
              {{ data.title }}
            </h2>
            <p class="mt-4 text-base leading-relaxed text-slate-300">
              {{ data.description }}
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3.5 shrink-0">
            <BaseButton
              :to="data.primaryCta.link"
              variant="secondary"
              size="lg"
              class="bg-cyan! text-navy! font-semibold hover:bg-white!"
            >
              <span>{{ data.primaryCta.label }}</span>
              <ArrowRight class="h-4 w-4" />
            </BaseButton>
            <BaseButton :to="data.secondaryCta.link" variant="outline-light" size="lg">
              {{ data.secondaryCta.label }}
            </BaseButton>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

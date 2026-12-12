<script setup>
import SectionHeader from '@/components/common/SectionHeader.vue'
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
    id="process"
    ref="targetRef"
    class="reveal-section bg-white py-16 sm:py-20 lg:py-24"
    :class="{ 'is-visible': isVisible }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <SectionHeader
        :eyebrow="data.eyebrow"
        :title="data.title"
        :description="data.description"
      />

      <!-- Horizontal timeline on desktop (lg+), vertical timeline on mobile/tablet -->
      <div class="relative mt-14">
        <!-- Desktop horizontal connector -->
        <div
          class="hidden lg:block absolute top-5 left-0 right-0 h-px bg-border"
          aria-hidden="true"
        ></div>

        <ol class="relative space-y-8 border-l border-border pl-6 lg:grid lg:grid-cols-6 lg:gap-5 lg:space-y-0 lg:border-l-0 lg:pl-0">
          <li
            v-for="item in data.steps"
            :key="item.step"
            class="relative lg:pt-0"
          >
            <!-- Mobile vertical dot -->
            <span
              class="absolute -left-[31px] top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full border-2 border-blue bg-white lg:hidden"
              aria-hidden="true"
            ></span>

            <!-- Step badge -->
            <div
              class="relative z-10 inline-flex h-10 w-10 items-center justify-center rounded-md border border-border bg-white font-heading text-xs font-extrabold text-navy shadow-2xs"
            >
              {{ item.step }}
            </div>

            <h3 class="mt-4 font-heading text-base font-bold text-navy">
              {{ item.title }}
            </h3>
            <p class="mt-2 text-xs leading-relaxed text-muted sm:text-sm lg:text-xs">
              {{ item.description }}
            </p>
          </li>
        </ol>
      </div>
    </div>
  </section>
</template>

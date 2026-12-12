<script setup>
import { ArrowRight } from 'lucide-vue-next'
import BaseButton from '@/components/common/BaseButton.vue'

defineProps({
  data: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <section class="relative overflow-hidden border-b border-border bg-white pt-12 pb-16 sm:pt-16 sm:pb-20 lg:pt-20 lg:pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
        <!-- Left Copy -->
        <div class="lg:col-span-6">
          <div
            class="inline-flex items-center gap-2 rounded-md border border-border bg-surface-alt px-3 py-1.5 text-xs font-semibold tracking-[0.14em] text-blue uppercase"
          >
            <span class="h-1.5 w-1.5 rounded-full bg-orange" aria-hidden="true"></span>
            {{ data.eyebrow }}
          </div>

          <h1
            class="mt-5 font-heading text-3xl font-extrabold tracking-tight text-navy sm:text-4xl lg:text-[3.125rem] lg:leading-[1.12]"
          >
            {{ data.title }}
          </h1>

          <p class="mt-5 max-w-xl text-base leading-relaxed text-muted sm:text-lg">
            {{ data.description }}
          </p>

          <div class="mt-8 flex flex-wrap items-center gap-3.5">
            <BaseButton :to="data.primaryCta.link" variant="primary" size="lg">
              <span>{{ data.primaryCta.label }}</span>
              <ArrowRight class="h-4 w-4" />
            </BaseButton>
            <BaseButton :to="data.secondaryCta.link" variant="outline" size="lg">
              {{ data.secondaryCta.label }}
            </BaseButton>
          </div>

          <!-- Key Highlights -->
          <div
            v-if="data.highlights?.length"
            class="mt-10 grid grid-cols-1 gap-4 border-t border-border pt-7 sm:grid-cols-3"
          >
            <div v-for="item in data.highlights" :key="item.label">
              <p class="text-xs font-medium tracking-wide text-muted uppercase">
                {{ item.label }}
              </p>
              <p class="mt-1 font-heading text-sm font-bold text-navy">
                {{ item.value }}
              </p>
            </div>
          </div>
        </div>

        <!-- Right Visual Illustration -->
        <div class="lg:col-span-6">
          <div class="relative rounded-xl border border-border bg-surface-alt p-2.5 shadow-sm">
            <img
              :src="data.image"
              :alt="data.imageAlt"
              class="w-full h-auto rounded-lg object-cover"
              width="640"
              height="500"
            />
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ArrowRight, CheckCircle2 } from 'lucide-vue-next'
import BaseButton from '@/components/common/BaseButton.vue'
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
    id="about"
    ref="targetRef"
    class="reveal-section bg-white py-16 sm:py-20 lg:py-24"
    :class="{ 'is-visible': isVisible }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">
        <!-- Illustration -->
        <div class="order-2 lg:order-1 lg:col-span-5">
          <div class="rounded-xl border border-border bg-surface-alt p-2.5 shadow-xs">
            <img
              :src="data.image"
              :alt="data.imageAlt"
              class="w-full h-auto rounded-lg"
              loading="lazy"
              width="560"
              height="440"
            />
          </div>
        </div>

        <!-- Copy & Capabilities -->
        <div class="order-1 lg:order-2 lg:col-span-7">
          <SectionHeader
            :eyebrow="data.eyebrow"
            :title="data.title"
            :description="data.description"
          />

          <p v-if="data.secondaryDescription" class="mt-4 text-base leading-relaxed text-muted">
            {{ data.secondaryDescription }}
          </p>

          <div
            v-if="data.capabilities?.length"
            class="mt-8 grid gap-4 sm:grid-cols-2"
          >
            <div
              v-for="cap in data.capabilities"
              :key="cap.title"
              class="rounded-lg border border-border bg-surface-alt/60 p-4 transition-colors hover:border-blue/40 hover:bg-white"
            >
              <div class="flex items-start gap-2.5">
                <CheckCircle2 class="mt-0.5 h-4 w-4 shrink-0 text-blue" />
                <div>
                  <h3 class="font-heading text-sm font-bold text-navy">
                    {{ cap.title }}
                  </h3>
                  <p class="mt-1 text-xs leading-relaxed text-muted">
                    {{ cap.description }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <div v-if="data.cta" class="mt-8">
            <BaseButton :to="data.cta.link" variant="primary" size="md">
              <span>{{ data.cta.label }}</span>
              <ArrowRight class="h-4 w-4" />
            </BaseButton>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

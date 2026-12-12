<script setup>
import { ref, computed } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowUpRight } from 'lucide-vue-next'
import SectionHeader from '@/components/common/SectionHeader.vue'
import BaseButton from '@/components/common/BaseButton.vue'
import { useScrollReveal } from '@/composables/useScrollReveal'

const props = defineProps({
  sectionMeta: {
    type: Object,
    required: true,
  },
  portfolio: {
    type: Object,
    default: () => ({ categories: [], items: [] }),
  },
})

const selectedCategory = ref('all')

const filteredItems = computed(() => {
  const items = props.portfolio?.items || []
  if (selectedCategory.value === 'all') return items
  return items.filter((item) => item.categorySlug === selectedCategory.value)
})

const { targetRef, isVisible } = useScrollReveal()
</script>

<template>
  <section
    id="portfolio"
    ref="targetRef"
    class="reveal-section bg-white py-16 sm:py-20 lg:py-24"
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
          v-if="sectionMeta.viewAllLink"
          :to="sectionMeta.viewAllLink"
          variant="outline"
          size="md"
        >
          {{ sectionMeta.viewAllLabel }}
        </BaseButton>
      </div>

      <!-- Category Filter -->
      <div
        v-if="portfolio?.categories?.length"
        class="mt-8 flex flex-wrap items-center gap-2"
        role="tablist"
      >
        <button
          type="button"
          role="tab"
          :aria-selected="selectedCategory === 'all'"
          class="rounded-md px-4 py-2 text-xs font-semibold transition-colors cursor-pointer"
          :class="
            selectedCategory === 'all'
              ? 'bg-navy text-white'
              : 'border border-border bg-surface-alt text-ink hover:border-blue hover:text-blue'
          "
          @click="selectedCategory = 'all'"
        >
          {{ sectionMeta.allFilterLabel }}
        </button>
        <button
          v-for="cat in portfolio.categories"
          :key="cat.slug"
          type="button"
          role="tab"
          :aria-selected="selectedCategory === cat.slug"
          class="rounded-md px-4 py-2 text-xs font-semibold transition-colors cursor-pointer"
          :class="
            selectedCategory === cat.slug
              ? 'bg-navy text-white'
              : 'border border-border bg-surface-alt text-ink hover:border-blue hover:text-blue'
          "
          @click="selectedCategory = cat.slug"
        >
          {{ cat.label }}
        </button>
      </div>

      <!-- Portfolio Grid -->
      <div v-if="filteredItems.length" class="mt-10 grid gap-6 md:grid-cols-2">
        <article
          v-for="project in filteredItems"
          :key="project.slug"
          class="group overflow-hidden rounded-lg border border-border bg-white shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-blue/50 hover:shadow-md"
        >
          <div class="relative aspect-16/10 overflow-hidden bg-surface-alt border-b border-border">
            <img
              :src="project.thumbnail"
              :alt="project.title"
              loading="lazy"
              class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
              width="600"
              height="380"
            />
            <span
              v-if="project.isSample && project.sampleLabel"
              class="absolute top-3 right-3 rounded bg-navy/90 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white"
            >
              {{ project.sampleLabel }}
            </span>
          </div>

          <div class="p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="text-xs font-semibold tracking-wider text-blue uppercase">
                {{ project.category }}
              </span>
              <span v-if="project.clientOrIndustry" class="text-xs text-muted">
                {{ project.clientOrIndustry }}
              </span>
            </div>

            <h3 class="mt-2.5 font-heading text-xl font-bold text-navy group-hover:text-blue transition-colors">
              {{ project.title }}
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-muted">
              {{ project.description }}
            </p>

            <div class="mt-5 flex items-center justify-between border-t border-border pt-4">
              <div class="flex flex-wrap gap-1.5">
                <span
                  v-for="tag in project.tags"
                  :key="tag"
                  class="rounded bg-surface-alt px-2 py-0.5 text-[11px] font-medium text-ink"
                >
                  {{ tag }}
                </span>
              </div>

              <RouterLink
                :to="`/portfolio/${project.slug}`"
                class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-navy hover:text-blue"
              >
                <span>{{ sectionMeta.viewProjectLabel }}</span>
                <ArrowUpRight class="h-4 w-4" />
              </RouterLink>
            </div>
          </div>
        </article>
      </div>

      <!-- Empty State -->
      <div
        v-else
        class="mt-10 rounded-lg border border-dashed border-border bg-surface-alt p-10 text-center text-sm text-muted"
      >
        {{ sectionMeta.emptyMessage }}
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  data: {
    type: Object,
    default: null,
  },
})
</script>

<template>
  <section
    v-if="data?.isEnabled && data.items?.length"
    class="border-b border-border bg-surface-alt py-10"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col items-start justify-between gap-2 sm:flex-row sm:items-center">
        <p class="text-xs font-semibold tracking-[0.15em] text-muted uppercase">
          {{ data.eyebrow }}
        </p>
        <p v-if="data.note" class="text-xs text-muted">
          {{ data.note }}
        </p>
      </div>

      <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <div
          v-for="item in data.items"
          :key="item.code + item.name"
          class="flex items-center gap-2.5 rounded-md border border-border bg-white px-3.5 py-3 text-sm font-medium text-ink transition-colors hover:border-cyan/60"
        >
          <span class="font-heading text-xs font-bold text-blue">{{ item.code }}</span>
          <span class="truncate">{{ item.name }}</span>
        </div>
      </div>
    </div>
  </section>
</template>

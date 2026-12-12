<script setup>
defineProps({
  eyebrow: {
    type: String,
    default: '',
  },
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    default: '',
  },
  align: {
    type: String,
    default: 'left',
    validator: (v) => ['left', 'center'].includes(v),
  },
})
</script>

<template>
  <div :class="align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl'">
    <p
      v-if="eyebrow"
      class="mb-3 inline-flex items-center gap-2 text-xs font-semibold tracking-[0.16em] text-blue uppercase"
    >
      <span class="h-px w-5 bg-cyan" aria-hidden="true"></span>
      {{ eyebrow }}
    </p>
    <h2 class="text-2xl font-bold tracking-tight text-navy sm:text-3xl lg:text-[2.25rem] lg:leading-[1.2]">
      {{ title }}
    </h2>
    <p v-if="description" class="mt-4 text-base leading-relaxed text-muted sm:text-lg">
      {{ description }}
    </p>
  </div>
</template>

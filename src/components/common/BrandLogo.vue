<script setup>
defineProps({
  light: {
    type: Boolean,
    default: false,
  },
})
</script>

<template>
  <span class="inline-flex items-center gap-2.5 select-none">
    <svg
      class="h-8 w-8 shrink-0"
      viewBox="0 0 40 40"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      aria-hidden="true"
    >
      <rect width="40" height="40" rx="8" :fill="light ? '#176B87' : '#102B46'" />
      <path d="M12 10V30" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" />
      <path
        d="M27 10L16.5 20L27.5 30"
        stroke="#48B8D2"
        stroke-width="3.2"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
      <circle cx="27.5" cy="10" r="2.2" fill="#F2A93B" />
    </svg>
    <span
      class="font-heading text-lg font-extrabold tracking-tight"
      :class="light ? 'text-white' : 'text-navy'"
    >
      KREOVA
    </span>
  </span>
</template>

<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (v) => ['primary', 'secondary', 'outline', 'outline-light', 'ghost'].includes(v),
  },
  size: {
    type: String,
    default: 'md',
    validator: (v) => ['sm', 'md', 'lg'].includes(v),
  },
  to: {
    type: [String, Object],
    default: null,
  },
  href: {
    type: String,
    default: null,
  },
  type: {
    type: String,
    default: 'button',
  },
})

const baseClasses =
  'inline-flex items-center justify-center gap-2 font-medium rounded-md transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue cursor-pointer whitespace-nowrap'

const variantClasses = computed(() => {
  switch (props.variant) {
    case 'primary':
      return 'bg-navy text-white hover:bg-blue shadow-xs hover:shadow-sm'
    case 'secondary':
      return 'bg-blue text-white hover:bg-navy shadow-xs hover:shadow-sm'
    case 'outline':
      return 'border border-border bg-white text-navy hover:border-blue hover:text-blue'
    case 'outline-light':
      return 'border border-white/30 bg-transparent text-white hover:bg-white/10 hover:border-white/60'
    case 'ghost':
      return 'text-navy hover:bg-surface-alt'
    default:
      return ''
  }
})

const sizeClasses = computed(() => {
  switch (props.size) {
    case 'sm':
      return 'px-3.5 py-2 text-sm'
    case 'lg':
      return 'px-6 py-3.5 text-base'
    default:
      return 'px-5 py-2.5 text-sm'
  }
})
</script>

<template>
  <RouterLink v-if="to" :to="to" :class="[baseClasses, variantClasses, sizeClasses]">
    <slot />
  </RouterLink>
  <a v-else-if="href" :href="href" :class="[baseClasses, variantClasses, sizeClasses]">
    <slot />
  </a>
  <button v-else :type="type" :class="[baseClasses, variantClasses, sizeClasses]">
    <slot />
  </button>
</template>

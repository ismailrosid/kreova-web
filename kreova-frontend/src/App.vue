<script setup>
import { computed } from 'vue'
import { RouterView, useRoute } from 'vue-router'
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import AdminLayout from '@/layouts/AdminLayout.vue'

const route = useRoute()
const layoutComponent = computed(() =>
  route.meta?.layout === 'admin' ? AdminLayout : DefaultLayout
)
</script>

<template>
  <component :is="layoutComponent">
    <RouterView />
  </component>
</template>

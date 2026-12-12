<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { ChevronDown, ChevronRight, Menu, X } from 'lucide-vue-next'
import BrandLogo from './BrandLogo.vue'
import LanguageSwitcher from './LanguageSwitcher.vue'
import BaseButton from './BaseButton.vue'

defineProps({
  navigation: {
    type: Object,
    default: null,
  },
})

const route = useRoute()
const isScrolled = ref(false)
const mobileMenuOpen = ref(false)
const activeDropdown = ref(null)
const activeSubDropdown = ref(null)
const expandedMobileGroup = ref(null)
const expandedMobileSubGroup = ref(null)

function handleScroll() {
  isScrolled.value = window.scrollY > 16
}

function toggleMobileGroup(label) {
  expandedMobileGroup.value = expandedMobileGroup.value === label ? null : label
  expandedMobileSubGroup.value = null
}

function toggleMobileSubGroup(label) {
  expandedMobileSubGroup.value = expandedMobileSubGroup.value === label ? null : label
}

function openDropdown(label) {
  activeDropdown.value = label
  activeSubDropdown.value = null
}

function closeDropdown() {
  activeDropdown.value = null
  activeSubDropdown.value = null
}

function closeAllMenus() {
  mobileMenuOpen.value = false
  activeDropdown.value = null
  activeSubDropdown.value = null
}

watch(
  () => route.fullPath,
  () => {
    closeAllMenus()
  }
)

onMounted(() => {
  window.addEventListener('scroll', handleScroll, { passive: true })
  handleScroll()
})

onBeforeUnmount(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<template>
  <header
    class="sticky top-0 z-50 w-full transition-all duration-200"
    :class="
      isScrolled
        ? 'border-b border-border bg-white/95 backdrop-blur-md shadow-xs'
        : 'border-b border-border/60 bg-white'
    "
  >
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
      <!-- Brand -->
      <RouterLink
        to="/"
        class="focus-visible:outline-2 focus-visible:outline-blue rounded-md"
        aria-label="KREOVA Home"
      >
        <BrandLogo />
      </RouterLink>

      <!-- Desktop Navigation -->
      <nav
        v-if="navigation"
        class="hidden items-center gap-1 lg:flex"
        :aria-label="navigation.menuAriaLabel"
      >
        <div
          v-for="item in navigation.items"
          :key="item.link + item.label"
          class="relative"
          @mouseenter="item.children ? openDropdown(item.label) : null"
          @mouseleave="closeDropdown"
        >
          <RouterLink
            :to="item.link"
            class="inline-flex items-center gap-1 rounded-md px-3.5 py-2 text-sm font-medium text-ink transition-colors hover:bg-surface-alt hover:text-blue"
            active-class="text-blue font-semibold"
          >
            <span>{{ item.label }}</span>
            <ChevronDown
              v-if="item.children"
              class="h-3.5 w-3.5 text-muted transition-transform duration-200"
              :class="{ 'rotate-180 text-blue': activeDropdown === item.label }"
            />
          </RouterLink>

          <!-- Level 1 Dropdown Menu -->
          <div
            v-if="item.children && activeDropdown === item.label"
            class="absolute left-0 top-full pt-1.5 w-64"
          >
            <div class="rounded-lg border border-border bg-white py-1.5 shadow-lg ring-1 ring-navy/5">
              <div
                v-for="child in item.children"
                :key="child.link"
                class="relative"
                @mouseenter="activeSubDropdown = child.children ? child.label : null"
              >
                <RouterLink
                  :to="child.link"
                  class="flex items-center justify-between px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-surface-alt hover:text-blue"
                  :class="{
                    'bg-surface-alt text-blue': activeSubDropdown === child.label,
                  }"
                  @click="closeDropdown"
                >
                  <span>{{ child.label }}</span>
                  <ChevronRight
                    v-if="child.children?.length"
                    class="h-3.5 w-3.5 shrink-0 text-muted"
                    :class="{ 'text-blue': activeSubDropdown === child.label }"
                  />
                </RouterLink>

                <!-- Level 2 Flyout Submenu -->
                <div
                  v-if="child.children?.length && activeSubDropdown === child.label"
                  class="absolute left-full top-0 pl-1.5 w-68"
                >
                  <div class="rounded-lg border border-border bg-white py-1.5 shadow-lg ring-1 ring-navy/5">
                    <RouterLink
                      v-for="sub in child.children"
                      :key="sub.link"
                      :to="sub.link"
                      class="block px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-surface-alt hover:text-blue"
                      @click="closeDropdown"
                    >
                      {{ sub.label }}
                    </RouterLink>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </nav>

      <!-- Desktop Actions -->
      <div v-if="navigation" class="hidden items-center gap-3 lg:flex">
        <LanguageSwitcher />
        <BaseButton :to="navigation.cta.link" variant="primary" size="sm">
          {{ navigation.cta.label }}
        </BaseButton>
      </div>

      <!-- Mobile Controls -->
      <div class="flex items-center gap-2.5 lg:hidden">
        <LanguageSwitcher />
        <button
          type="button"
          class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border text-navy hover:bg-surface-alt cursor-pointer"
          :aria-expanded="mobileMenuOpen"
          :aria-label="mobileMenuOpen ? navigation?.closeMenuLabel : navigation?.openMenuLabel"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <X v-if="mobileMenuOpen" class="h-5 w-5" />
          <Menu v-else class="h-5 w-5" />
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div
      v-if="mobileMenuOpen && navigation"
      class="max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-border bg-white lg:hidden"
    >
      <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6" :aria-label="navigation.menuAriaLabel">
        <div v-for="item in navigation.items" :key="item.link + item.label">
          <div v-if="item.children">
            <button
              type="button"
              class="flex w-full items-center justify-between rounded-md px-3 py-2.5 text-left text-sm font-medium text-ink hover:bg-surface-alt cursor-pointer"
              @click="toggleMobileGroup(item.label)"
            >
              <span>{{ item.label }}</span>
              <ChevronDown
                class="h-4 w-4 text-muted transition-transform duration-200"
                :class="{ 'rotate-180': expandedMobileGroup === item.label }"
              />
            </button>

            <div
              v-if="expandedMobileGroup === item.label"
              class="mt-1 space-y-1 border-l-2 border-border pl-3 ml-3"
            >
              <div v-for="child in item.children" :key="child.link">
                <div v-if="child.children?.length">
                  <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-ink hover:bg-surface-alt cursor-pointer"
                    @click="toggleMobileSubGroup(child.label)"
                  >
                    <span>{{ child.label }}</span>
                    <ChevronDown
                      class="h-3.5 w-3.5 text-muted transition-transform duration-200"
                      :class="{ 'rotate-180': expandedMobileSubGroup === child.label }"
                    />
                  </button>
                  <div
                    v-if="expandedMobileSubGroup === child.label"
                    class="mt-0.5 space-y-1 border-l border-border pl-3 ml-3"
                  >
                    <RouterLink
                      v-for="sub in child.children"
                      :key="sub.link"
                      :to="sub.link"
                      class="block rounded-md px-3 py-1.5 text-xs font-medium text-muted hover:bg-surface-alt hover:text-navy"
                      @click="closeAllMenus"
                    >
                      {{ sub.label }}
                    </RouterLink>
                  </div>
                </div>

                <RouterLink
                  v-else
                  :to="child.link"
                  class="block rounded-md px-3 py-2 text-sm text-muted hover:bg-surface-alt hover:text-navy"
                  @click="closeAllMenus"
                >
                  {{ child.label }}
                </RouterLink>
              </div>
            </div>
          </div>

          <RouterLink
            v-else
            :to="item.link"
            class="block rounded-md px-3 py-2.5 text-sm font-medium text-ink hover:bg-surface-alt hover:text-blue"
            @click="closeAllMenus"
          >
            {{ item.label }}
          </RouterLink>
        </div>

        <div class="pt-3 border-t border-border">
          <BaseButton :to="navigation.cta.link" variant="primary" size="md" class="w-full">
            {{ navigation.cta.label }}
          </BaseButton>
        </div>
      </nav>
    </div>
  </header>
</template>

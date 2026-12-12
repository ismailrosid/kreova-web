<script setup>
import { ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import {
  LayoutDashboard,
  FileText,
  Briefcase,
  FolderKanban,
  Menu as MenuIcon,
  Settings,
  Database,
  ExternalLink,
  RotateCcw,
  X,
  CheckCircle2,
} from 'lucide-vue-next'
import BrandLogo from '@/components/common/BrandLogo.vue'
import LanguageSwitcher from '@/components/common/LanguageSwitcher.vue'
import { useAdminStore } from '@/stores/adminStore'

const route = useRoute()
const adminStore = useAdminStore()
const mobileSidebarOpen = ref(false)

const navItems = [
  { label: 'Overview', to: '/admin', icon: LayoutDashboard, exact: true },
  { label: 'Homepage Sections', to: '/admin/home', icon: FileText },
  { label: 'Services', to: '/admin/services', icon: Briefcase },
  { label: 'Portfolio', to: '/admin/portfolio', icon: FolderKanban },
  { label: 'Navigation', to: '/admin/navigation', icon: MenuIcon },
  { label: 'Site Settings', to: '/admin/settings', icon: Settings },
  { label: 'Database Schema', to: '/admin/database', icon: Database },
]

function isActive(item) {
  if (item.exact) return route.path === item.to
  return route.path.startsWith(item.to)
}

function handleReset() {
  adminStore.resetToDefaults()
}
</script>

<template>
  <div class="flex min-h-screen bg-surface-alt text-ink">
    <!-- Desktop Sidebar -->
    <aside class="hidden w-64 shrink-0 flex-col bg-navy text-white lg:flex">
      <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
        <RouterLink to="/admin" class="flex items-center gap-2">
          <BrandLogo light />
        </RouterLink>
        <span class="rounded bg-cyan/20 px-2 py-0.5 text-[10px] font-bold tracking-wider text-cyan uppercase">
          CMS
        </span>
      </div>

      <nav class="flex-1 space-y-1 px-3 py-5" aria-label="Admin navigation">
        <RouterLink
          v-for="item in navItems"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors"
          :class="
            isActive(item)
              ? 'bg-blue text-white shadow-2xs'
              : 'text-slate-300 hover:bg-white/5 hover:text-white'
          "
        >
          <component :is="item.icon" class="h-4 w-4 shrink-0" />
          <span>{{ item.label }}</span>
        </RouterLink>
      </nav>

      <div class="border-t border-white/10 p-4 space-y-2">
        <RouterLink
          to="/"
          class="flex w-full items-center justify-center gap-2 rounded-md border border-white/20 px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/10"
        >
          <ExternalLink class="h-3.5 w-3.5" />
          <span>Lihat Halaman Depan</span>
        </RouterLink>
        <button
          type="button"
          class="flex w-full items-center justify-center gap-2 rounded-md px-3 py-2 text-xs font-medium text-slate-300 transition-colors hover:bg-white/5 hover:text-white cursor-pointer"
          @click="handleReset"
        >
          <RotateCcw class="h-3.5 w-3.5" />
          <span>Reset ke JSON Bawaan</span>
        </button>
      </div>
    </aside>

    <!-- Mobile Sidebar Drawer -->
    <div v-if="mobileSidebarOpen" class="fixed inset-0 z-50 flex lg:hidden">
      <div class="fixed inset-0 bg-navy/60" @click="mobileSidebarOpen = false"></div>
      <aside class="relative z-10 flex w-64 flex-col bg-navy text-white">
        <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
          <BrandLogo light />
          <button
            type="button"
            class="rounded p-1 text-slate-300 hover:text-white cursor-pointer"
            @click="mobileSidebarOpen = false"
          >
            <X class="h-5 w-5" />
          </button>
        </div>
        <nav class="flex-1 space-y-1 px-3 py-4">
          <RouterLink
            v-for="item in navItems"
            :key="item.to"
            :to="item.to"
            class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium"
            :class="isActive(item) ? 'bg-blue text-white' : 'text-slate-300 hover:bg-white/5'"
            @click="mobileSidebarOpen = false"
          >
            <component :is="item.icon" class="h-4 w-4 shrink-0" />
            <span>{{ item.label }}</span>
          </RouterLink>
        </nav>
      </aside>
    </div>

    <!-- Main Content Area -->
    <div class="flex flex-1 flex-col min-w-0">
      <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border bg-white px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
          <button
            type="button"
            class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-border text-navy lg:hidden cursor-pointer"
            @click="mobileSidebarOpen = true"
          >
            <MenuIcon class="h-5 w-5" />
          </button>
          <div>
            <h1 class="font-heading text-base font-bold text-navy sm:text-lg">
              {{ route.meta?.titleKey || 'Admin Dashboard' }}
            </h1>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <span
            v-if="adminStore.lastSavedAt"
            class="hidden sm:inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 border border-emerald-200"
          >
            <CheckCircle2 class="h-3.5 w-3.5" />
            Tersimpan {{ adminStore.lastSavedAt }}
          </span>
          <LanguageSwitcher />
          <RouterLink
            to="/"
            class="inline-flex items-center gap-1.5 rounded-md border border-border px-3 py-1.5 text-xs font-semibold text-navy hover:border-blue hover:text-blue lg:hidden"
          >
            <ExternalLink class="h-3.5 w-3.5" />
            <span>Site</span>
          </RouterLink>
        </div>
      </header>

      <main class="flex-1 p-4 sm:p-6 lg:p-8">
        <slot />
      </main>
    </div>
  </div>
</template>

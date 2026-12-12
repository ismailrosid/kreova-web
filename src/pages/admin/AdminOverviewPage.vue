<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import {
  Briefcase,
  FolderKanban,
  MessageSquareQuote,
  Database,
  ArrowRight,
  Globe,
  Layers,
} from 'lucide-vue-next'
import { useAdminStore } from '@/stores/adminStore'
import { useLanguageStore } from '@/stores/languageStore'
import { databaseTables } from '@/services/admin/schemaMetadata'

const adminStore = useAdminStore()
const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)

const homeData = computed(() => adminStore.db.home[currentLang.value])
const servicesList = computed(() => adminStore.db.services[currentLang.value])
const portfolioData = computed(() => adminStore.db.portfolio[currentLang.value])

const stats = computed(() => [
  {
    label: 'Kategori Layanan',
    value: servicesList.value.length,
    icon: Briefcase,
    to: '/admin/services',
    color: 'text-blue bg-blue/10',
  },
  {
    label: 'Proyek Portofolio',
    value: portfolioData.value.items.length,
    icon: FolderKanban,
    to: '/admin/portfolio',
    color: 'text-cyan bg-cyan/15',
  },
  {
    label: 'Testimoni Klien',
    value: homeData.value.testimonials.items.length,
    icon: MessageSquareQuote,
    to: '/admin/home',
    color: 'text-orange bg-orange/15',
  },
  {
    label: 'Tabel Database',
    value: databaseTables.length,
    icon: Database,
    to: '/admin/database',
    color: 'text-navy bg-navy/10',
  },
])

const sectionsStatus = computed(() => [
  { name: 'Hero Section', enabled: true, table: 'home_sections (hero)' },
  { name: 'Trusted By / Sektor', enabled: homeData.value.trustedBy?.isEnabled, table: 'trusted_items' },
  { name: 'About KREOVA', enabled: true, table: 'home_sections + about_capabilities' },
  { name: 'Services (5 Kategori)', enabled: true, table: 'services + service_features' },
  { name: 'Featured Portfolio', enabled: true, table: 'portfolio_categories + portfolio_projects' },
  { name: 'Why Choose KREOVA', enabled: true, table: 'advantages' },
  { name: 'Working Process (6 Step)', enabled: true, table: 'process_steps' },
  { name: 'Testimonials', enabled: homeData.value.testimonials?.isEnabled, table: 'testimonials' },
  { name: 'Call To Action & Footer', enabled: true, table: 'home_sections (cta) + site_settings' },
])
</script>

<template>
  <div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="rounded-lg border border-border bg-white p-6 shadow-2xs">
      <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
          <div class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider text-blue uppercase">
            <Globe class="h-3.5 w-3.5" />
            <span>Mode Bahasa Aktif: {{ currentLang.toUpperCase() }}</span>
          </div>
          <h2 class="mt-1.5 font-heading text-xl font-bold text-navy">
            KREOVA Content &amp; Database Management
          </h2>
          <p class="mt-1 text-sm text-muted">
            Perubahan yang Anda simpan di panel admin ini langsung tersinkronisasi ke halaman depan (/) melalui layer konten.
          </p>
        </div>
        <RouterLink
          to="/admin/home"
          class="inline-flex items-center gap-2 rounded-md bg-navy px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue transition-colors shrink-0"
        >
          <span>Edit Halaman Depan</span>
          <ArrowRight class="h-4 w-4" />
        </RouterLink>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <RouterLink
        v-for="stat in stats"
        :key="stat.label"
        :to="stat.to"
        class="group rounded-lg border border-border bg-white p-5 shadow-2xs transition-all hover:border-blue/50 hover:shadow-sm"
      >
        <div class="flex items-center justify-between">
          <div :class="stat.color" class="inline-flex h-10 w-10 items-center justify-center rounded-md">
            <component :is="stat.icon" class="h-5 w-5" />
          </div>
          <ArrowRight class="h-4 w-4 text-muted opacity-0 transition-opacity group-hover:opacity-100" />
        </div>
        <p class="mt-4 font-heading text-2xl font-extrabold text-navy">{{ stat.value }}</p>
        <p class="mt-0.5 text-xs font-medium text-muted">{{ stat.label }}</p>
      </RouterLink>
    </div>

    <!-- Section to DB Mapping -->
    <div class="rounded-lg border border-border bg-white shadow-2xs overflow-hidden">
      <div class="flex items-center justify-between border-b border-border px-6 py-4">
        <div class="flex items-center gap-2">
          <Layers class="h-4 w-4 text-blue" />
          <h3 class="font-heading text-sm font-bold text-navy">
            Pemetaan Section Halaman Depan &amp; Tabel Database
          </h3>
        </div>
        <RouterLink to="/admin/database" class="text-xs font-semibold text-blue hover:text-navy">
          Lihat Skema SQL →
        </RouterLink>
      </div>
      <div class="divide-y divide-border">
        <div
          v-for="sec in sectionsStatus"
          :key="sec.name"
          class="flex flex-col justify-between gap-2 px-6 py-3.5 sm:flex-row sm:items-center"
        >
          <div>
            <p class="text-sm font-semibold text-navy">{{ sec.name }}</p>
            <p class="text-xs font-mono text-muted">{{ sec.table }}</p>
          </div>
          <span
            class="inline-flex w-fit items-center rounded px-2.5 py-0.5 text-xs font-semibold"
            :class="
              sec.enabled
                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                : 'bg-slate-100 text-slate-600 border border-slate-200'
            "
          >
            {{ sec.enabled ? 'Aktif' : 'Disembunyikan' }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { storeToRefs } from 'pinia'
import { Save, Plus, Trash2 } from 'lucide-vue-next'
import { useAdminStore } from '@/stores/adminStore'
import { useLanguageStore } from '@/stores/languageStore'

const adminStore = useAdminStore()
const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)

const activeTab = ref('hero')
const tabs = [
  { id: 'hero', label: 'Hero' },
  { id: 'trustedBy', label: 'Trusted By' },
  { id: 'about', label: 'About' },
  { id: 'advantages', label: 'Why KREOVA' },
  { id: 'process', label: 'Process' },
  { id: 'testimonials', label: 'Testimonials' },
  { id: 'cta', label: 'CTA' },
]

const home = computed(() => adminStore.db.home[currentLang.value])

function saveChanges() {
  adminStore.persist()
}

function addNewTestimonial() {
  adminStore.addTestimonial(currentLang.value, {
    name: 'Klien Baru',
    position: 'Direktur',
    company: 'Perusahaan (Sample)',
    quote: 'Tulis testimoni klien di sini.',
    initials: 'KB',
    isDemo: true,
  })
}
</script>

<template>
  <div class="space-y-6">
    <!-- Tabs + Save Bar -->
    <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-white p-4 sm:flex-row sm:items-center">
      <div class="flex flex-wrap gap-1.5">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          type="button"
          class="rounded-md px-3 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
          :class="
            activeTab === tab.id
              ? 'bg-navy text-white'
              : 'bg-surface-alt text-ink hover:text-blue'
          "
          @click="activeTab = tab.id"
        >
          {{ tab.label }}
        </button>
      </div>

      <button
        type="button"
        class="inline-flex items-center justify-center gap-2 rounded-md bg-blue px-4 py-2 text-xs font-semibold text-white hover:bg-navy transition-colors cursor-pointer"
        @click="saveChanges"
      >
        <Save class="h-3.5 w-3.5" />
        <span>Simpan Perubahan ({{ currentLang.toUpperCase() }})</span>
      </button>
    </div>

    <!-- HERO TAB -->
    <div v-if="activeTab === 'hero'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <h2 class="font-heading text-base font-bold text-navy">Hero Section</h2>
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Eyebrow</span>
          <input v-model="home.hero.eyebrow" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Image Path</span>
          <input v-model="home.hero.image" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Headline</span>
        <input v-model="home.hero.title" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Description</span>
        <textarea v-model="home.hero.description" rows="3" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm"></textarea>
      </label>
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Primary CTA Label</span>
          <input v-model="home.hero.primaryCta.label" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Secondary CTA Label</span>
          <input v-model="home.hero.secondaryCta.label" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>
    </div>

    <!-- TRUSTED BY TAB -->
    <div v-if="activeTab === 'trustedBy'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h2 class="font-heading text-base font-bold text-navy">Trusted By / Sektor Industri</h2>
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
          <input v-model="home.trustedBy.isEnabled" type="checkbox" class="rounded border-border" />
          <span>Tampilkan Section</span>
        </label>
      </div>
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Eyebrow</span>
          <input v-model="home.trustedBy.eyebrow" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Note</span>
          <input v-model="home.trustedBy.note" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>
      <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="(item, idx) in home.trustedBy.items" :key="idx" class="rounded-md border border-border p-3 space-y-2">
          <input v-model="item.code" type="text" class="w-16 rounded border border-border px-2 py-1 text-xs font-mono" />
          <input v-model="item.name" type="text" class="w-full rounded border border-border px-2.5 py-1.5 text-sm" />
        </div>
      </div>
    </div>

    <!-- ABOUT TAB -->
    <div v-if="activeTab === 'about'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <h2 class="font-heading text-base font-bold text-navy">About KREOVA</h2>
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Eyebrow</span>
          <input v-model="home.about.eyebrow" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">CTA Label</span>
          <input v-model="home.about.cta.label" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Title</span>
        <input v-model="home.about.title" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Description</span>
        <textarea v-model="home.about.description" rows="3" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm"></textarea>
      </label>
      <div class="grid gap-4 sm:grid-cols-2">
        <div v-for="(cap, idx) in home.about.capabilities" :key="idx" class="rounded-md border border-border p-3 space-y-2">
          <input v-model="cap.title" type="text" class="w-full rounded border border-border px-2.5 py-1.5 text-sm font-semibold" />
          <textarea v-model="cap.description" rows="2" class="w-full rounded border border-border px-2.5 py-1.5 text-xs"></textarea>
        </div>
      </div>
    </div>

    <!-- ADVANTAGES TAB -->
    <div v-if="activeTab === 'advantages'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <h2 class="font-heading text-base font-bold text-navy">Why Choose KREOVA</h2>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Section Title</span>
        <input v-model="home.advantages.title" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="(adv, idx) in home.advantages.items" :key="idx" class="rounded-md border border-border p-3 space-y-2">
          <input v-model="adv.title" type="text" class="w-full rounded border border-border px-2.5 py-1.5 text-sm font-semibold" />
          <textarea v-model="adv.description" rows="3" class="w-full rounded border border-border px-2.5 py-1.5 text-xs"></textarea>
        </div>
      </div>
    </div>

    <!-- PROCESS TAB -->
    <div v-if="activeTab === 'process'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <h2 class="font-heading text-base font-bold text-navy">Our Working Process (6 Tahap)</h2>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Section Title</span>
        <input v-model="home.process.title" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="(step, idx) in home.process.steps" :key="idx" class="rounded-md border border-border p-3 space-y-2">
          <div class="flex items-center gap-2">
            <input v-model="step.step" type="text" class="w-12 rounded border border-border px-2 py-1 text-xs font-bold" />
            <input v-model="step.title" type="text" class="flex-1 rounded border border-border px-2.5 py-1 text-sm font-semibold" />
          </div>
          <textarea v-model="step.description" rows="3" class="w-full rounded border border-border px-2.5 py-1.5 text-xs"></textarea>
        </div>
      </div>
    </div>

    <!-- TESTIMONIALS TAB -->
    <div v-if="activeTab === 'testimonials'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-heading text-base font-bold text-navy">Testimonials</h2>
        <div class="flex items-center gap-4">
          <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
            <input v-model="home.testimonials.isEnabled" type="checkbox" class="rounded border-border" />
            <span>Tampilkan Section</span>
          </label>
          <button
            type="button"
            class="inline-flex items-center gap-1.5 rounded-md border border-border px-3 py-1.5 text-xs font-semibold text-navy hover:border-blue cursor-pointer"
            @click="addNewTestimonial"
          >
            <Plus class="h-3.5 w-3.5" />
            <span>Tambah Testimoni</span>
          </button>
        </div>
      </div>

      <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div v-for="(item, idx) in home.testimonials.items" :key="idx" class="rounded-md border border-border p-4 space-y-2.5">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-blue">Item #{{ idx + 1 }}</span>
            <button
              type="button"
              class="text-xs text-red-600 hover:text-red-700 cursor-pointer"
              @click="adminStore.deleteTestimonial(currentLang, idx)"
            >
              <Trash2 class="h-3.5 w-3.5" />
            </button>
          </div>
          <input v-model="item.name" type="text" placeholder="Nama" class="w-full rounded border border-border px-2.5 py-1.5 text-sm font-semibold" />
          <input v-model="item.position" type="text" placeholder="Jabatan" class="w-full rounded border border-border px-2.5 py-1.5 text-xs" />
          <input v-model="item.company" type="text" placeholder="Perusahaan" class="w-full rounded border border-border px-2.5 py-1.5 text-xs" />
          <textarea v-model="item.quote" rows="3" placeholder="Testimoni" class="w-full rounded border border-border px-2.5 py-1.5 text-xs"></textarea>
        </div>
      </div>
    </div>

    <!-- CTA TAB -->
    <div v-if="activeTab === 'cta'" class="rounded-lg border border-border bg-white p-6 space-y-4">
      <h2 class="font-heading text-base font-bold text-navy">Call To Action (CTA)</h2>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Title</span>
        <input v-model="home.cta.title" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>
      <label class="block">
        <span class="text-xs font-semibold text-ink">Description</span>
        <textarea v-model="home.cta.description" rows="2" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm"></textarea>
      </label>
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Primary Button</span>
          <input v-model="home.cta.primaryCta.label" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Secondary Button</span>
          <input v-model="home.cta.secondaryCta.label" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>
    </div>
  </div>
</template>

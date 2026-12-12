<script setup>
import { computed } from 'vue'
import { storeToRefs } from 'pinia'
import { Plus, Trash2, Save } from 'lucide-vue-next'
import { useAdminStore } from '@/stores/adminStore'
import { useLanguageStore } from '@/stores/languageStore'

const adminStore = useAdminStore()
const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)

const portfolio = computed(() => adminStore.db.portfolio[currentLang.value])

function addProject() {
  const slug = `sample-project-${Date.now()}`
  const firstCat = portfolio.value.categories[0] || { slug: 'website', label: 'Website' }
  adminStore.addPortfolioItem(currentLang.value, {
    slug,
    title: 'Proyek Baru',
    category: firstCat.label,
    categorySlug: firstCat.slug,
    clientOrIndustry: 'Studi Kasus Contoh',
    description: 'Deskripsi singkat proyek.',
    thumbnail: '/images/portfolio/project-web.svg',
    isSample: true,
    sampleLabel: currentLang.value === 'id' ? 'Proyek Contoh' : 'Sample Project',
    tags: ['Web', 'Digital'],
  })
}

function syncCategoryLabel(project) {
  const cat = portfolio.value.categories.find((c) => c.slug === project.categorySlug)
  if (cat) project.category = cat.label
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-white p-4 sm:flex-row sm:items-center">
      <div>
        <h2 class="font-heading text-base font-bold text-navy">
          Manajemen Portofolio ({{ portfolio.items.length }} Proyek)
        </h2>
        <p class="text-xs text-muted">
          Tabel terkait: <span class="font-mono">portfolio_categories</span> &amp; <span class="font-mono">portfolio_projects</span>
        </p>
      </div>
      <div class="flex items-center gap-2.5">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 rounded-md border border-border px-3 py-2 text-xs font-semibold text-navy hover:border-blue cursor-pointer"
          @click="addProject"
        >
          <Plus class="h-3.5 w-3.5" />
          <span>Tambah Proyek</span>
        </button>
        <button
          type="button"
          class="inline-flex items-center gap-1.5 rounded-md bg-blue px-4 py-2 text-xs font-semibold text-white hover:bg-navy cursor-pointer"
          @click="adminStore.persist()"
        >
          <Save class="h-3.5 w-3.5" />
          <span>Simpan</span>
        </button>
      </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
      <div
        v-for="(project, idx) in portfolio.items"
        :key="project.slug + idx"
        class="rounded-lg border border-border bg-white p-5 space-y-3 shadow-2xs"
      >
        <div class="flex items-center justify-between border-b border-border pb-3">
          <span class="font-mono text-xs text-blue">{{ project.slug }}</span>
          <button
            type="button"
            class="inline-flex items-center gap-1 text-xs font-medium text-red-600 hover:text-red-700 cursor-pointer"
            @click="adminStore.deletePortfolioItem(currentLang, idx)"
          >
            <Trash2 class="h-3.5 w-3.5" />
            <span>Hapus</span>
          </button>
        </div>

        <label class="block">
          <span class="text-xs font-semibold text-ink">Judul Proyek</span>
          <input v-model="project.title" type="text" class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-sm font-semibold" />
        </label>

        <div class="grid gap-3 sm:grid-cols-2">
          <label class="block">
            <span class="text-xs font-semibold text-ink">Kategori</span>
            <select
              v-model="project.categorySlug"
              class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-sm bg-white"
              @change="syncCategoryLabel(project)"
            >
              <option v-for="cat in portfolio.categories" :key="cat.slug" :value="cat.slug">
                {{ cat.label }}
              </option>
            </select>
          </label>
          <label class="block">
            <span class="text-xs font-semibold text-ink">Klien / Industri</span>
            <input v-model="project.clientOrIndustry" type="text" class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-sm" />
          </label>
        </div>

        <label class="block">
          <span class="text-xs font-semibold text-ink">Deskripsi</span>
          <textarea v-model="project.description" rows="2" class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-xs"></textarea>
        </label>

        <div class="flex items-center justify-between pt-1">
          <label class="inline-flex items-center gap-2 text-xs font-medium text-ink cursor-pointer">
            <input v-model="project.isSample" type="checkbox" class="rounded border-border" />
            <span>Tandai sebagai Proyek Contoh</span>
          </label>
          <input v-model="project.thumbnail" type="text" class="w-48 rounded border border-border px-2 py-1 text-[11px] font-mono text-muted" />
        </div>
      </div>
    </div>
  </div>
</template>

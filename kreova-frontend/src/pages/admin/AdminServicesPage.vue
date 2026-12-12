<script setup>
import { computed, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { Plus, Trash2, Save } from 'lucide-vue-next'
import { useAdminStore } from '@/stores/adminStore'
import { useLanguageStore } from '@/stores/languageStore'

const adminStore = useAdminStore()
const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)

const services = computed(() => adminStore.db.services[currentLang.value])
const newFeatureInputs = ref({})

function addFeature(serviceIndex) {
  const val = (newFeatureInputs.value[serviceIndex] || '').trim()
  if (!val) return
  services.value[serviceIndex].features.push(val)
  newFeatureInputs.value[serviceIndex] = ''
  adminStore.persist()
}

function removeFeature(serviceIndex, featureIndex) {
  services.value[serviceIndex].features.splice(featureIndex, 1)
  adminStore.persist()
}

function addNewService() {
  const id = `new-service-${Date.now()}`
  adminStore.addService(currentLang.value, {
    id,
    slug: id,
    icon: 'Globe',
    title: 'Layanan Baru',
    description: 'Deskripsi singkat kategori layanan baru.',
    features: ['Sub-layanan 1'],
    link: `/services/${id}`,
  })
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-white p-4 sm:flex-row sm:items-center">
      <div>
        <h2 class="font-heading text-base font-bold text-navy">
          Manajemen Layanan ({{ services.length }} Kategori)
        </h2>
        <p class="text-xs text-muted">
          Tabel terkait: <span class="font-mono">services</span> &amp; <span class="font-mono">service_features</span>
        </p>
      </div>
      <div class="flex items-center gap-2.5">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 rounded-md border border-border px-3 py-2 text-xs font-semibold text-navy hover:border-blue cursor-pointer"
          @click="addNewService"
        >
          <Plus class="h-3.5 w-3.5" />
          <span>Tambah Layanan</span>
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

    <div class="grid gap-5 lg:grid-cols-2">
      <div
        v-for="(service, sIdx) in services"
        :key="service.id + sIdx"
        class="rounded-lg border border-border bg-white p-5 space-y-4 shadow-2xs"
      >
        <div class="flex items-center justify-between border-b border-border pb-3">
          <span class="font-mono text-xs font-semibold text-blue">/{{ service.slug }}</span>
          <button
            type="button"
            class="inline-flex items-center gap-1 text-xs font-medium text-red-600 hover:text-red-700 cursor-pointer"
            @click="adminStore.deleteService(currentLang, sIdx)"
          >
            <Trash2 class="h-3.5 w-3.5" />
            <span>Hapus</span>
          </button>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
          <label class="block">
            <span class="text-xs font-semibold text-ink">Judul Layanan</span>
            <input v-model="service.title" type="text" class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-sm font-semibold" />
          </label>
          <label class="block">
            <span class="text-xs font-semibold text-ink">Ikon (Lucide)</span>
            <select v-model="service.icon" class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-sm bg-white">
              <option value="Globe">Globe</option>
              <option value="Cpu">Cpu</option>
              <option value="Palette">Palette</option>
              <option value="Film">Film</option>
              <option value="TrendingUp">TrendingUp</option>
            </select>
          </label>
        </div>

        <label class="block">
          <span class="text-xs font-semibold text-ink">Deskripsi</span>
          <textarea v-model="service.description" rows="2" class="mt-1 w-full rounded border border-border px-2.5 py-1.5 text-xs"></textarea>
        </label>

        <div class="space-y-2">
          <span class="text-xs font-semibold text-ink">Sub-Layanan (Features)</span>
          <div class="flex flex-wrap gap-1.5">
            <span
              v-for="(feat, fIdx) in service.features"
              :key="fIdx"
              class="inline-flex items-center gap-1.5 rounded bg-surface-alt border border-border px-2.5 py-1 text-xs text-ink"
            >
              <span>{{ feat }}</span>
              <button
                type="button"
                class="text-muted hover:text-red-600 cursor-pointer"
                @click="removeFeature(sIdx, fIdx)"
              >
                ×
              </button>
            </span>
          </div>
          <div class="flex gap-2 pt-1">
            <input
              v-model="newFeatureInputs[sIdx]"
              type="text"
              placeholder="Tambah sub-layanan..."
              class="flex-1 rounded border border-border px-2.5 py-1.5 text-xs"
              @keyup.enter="addFeature(sIdx)"
            />
            <button
              type="button"
              class="rounded bg-navy px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue cursor-pointer"
              @click="addFeature(sIdx)"
            >
              Tambah
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

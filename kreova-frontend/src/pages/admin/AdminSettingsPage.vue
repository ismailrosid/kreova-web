<script setup>
import { computed } from 'vue'
import { storeToRefs } from 'pinia'
import { Save } from 'lucide-vue-next'
import { useAdminStore } from '@/stores/adminStore'
import { useLanguageStore } from '@/stores/languageStore'

const adminStore = useAdminStore()
const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)

const settings = computed(() => adminStore.db.siteSettings[currentLang.value])
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-white p-4 sm:flex-row sm:items-center">
      <div>
        <h2 class="font-heading text-base font-bold text-navy">
          Pengaturan Situs &amp; Footer
        </h2>
        <p class="text-xs text-muted">
          Tabel terkait: <span class="font-mono">site_settings</span>
        </p>
      </div>
      <button
        type="button"
        class="inline-flex items-center gap-1.5 rounded-md bg-blue px-4 py-2 text-xs font-semibold text-white hover:bg-navy cursor-pointer"
        @click="adminStore.persist()"
      >
        <Save class="h-3.5 w-3.5" />
        <span>Simpan Pengaturan</span>
      </button>
    </div>

    <div class="rounded-lg border border-border bg-white p-6 space-y-5">
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Brand Name</span>
          <input v-model="settings.brandName" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Tagline</span>
          <input v-model="settings.tagline" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>

      <label class="block">
        <span class="text-xs font-semibold text-ink">Positioning</span>
        <input v-model="settings.positioning" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>

      <label class="block">
        <span class="text-xs font-semibold text-ink">Footer Description</span>
        <textarea v-model="settings.description" rows="3" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm"></textarea>
      </label>

      <div class="grid gap-4 sm:grid-cols-3">
        <label class="block">
          <span class="text-xs font-semibold text-ink">Email</span>
          <input v-model="settings.contact.email" type="email" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Phone / WhatsApp</span>
          <input v-model="settings.contact.phone" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
        <label class="block">
          <span class="text-xs font-semibold text-ink">Location</span>
          <input v-model="settings.contact.location" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
        </label>
      </div>

      <label class="block">
        <span class="text-xs font-semibold text-ink">Copyright</span>
        <input v-model="settings.copyright" type="text" class="mt-1 w-full rounded-md border border-border px-3 py-2 text-sm" />
      </label>
    </div>
  </div>
</template>

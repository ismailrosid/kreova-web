<script setup>
import { computed } from 'vue'
import { storeToRefs } from 'pinia'
import { Plus, Trash2, Save } from 'lucide-vue-next'
import { useAdminStore } from '@/stores/adminStore'
import { useLanguageStore } from '@/stores/languageStore'

const adminStore = useAdminStore()
const languageStore = useLanguageStore()
const { currentLang } = storeToRefs(languageStore)

const nav = computed(() => adminStore.db.navigation[currentLang.value])

function addChildItem(parent) {
  if (!parent.children) parent.children = []
  parent.children.push({ label: 'Sub-menu Baru', link: '/services' })
  adminStore.persist()
}

function removeChildItem(parent, idx) {
  parent.children.splice(idx, 1)
  adminStore.persist()
}

function addSubChildItem(child) {
  if (!child.children) child.children = []
  child.children.push({ label: 'Sub-layanan Baru', link: '/services' })
  adminStore.persist()
}

function removeSubChildItem(child, idx) {
  child.children.splice(idx, 1)
  adminStore.persist()
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-white p-4 sm:flex-row sm:items-center">
      <div>
        <h2 class="font-heading text-base font-bold text-navy">
          Manajemen Navigasi &amp; Sub-Menu Dropdown
        </h2>
        <p class="text-xs text-muted">
          Tabel terkait: <span class="font-mono">navigation_items</span> (self-referencing <span class="font-mono">parent_id</span>)
        </p>
      </div>
      <button
        type="button"
        class="inline-flex items-center gap-1.5 rounded-md bg-blue px-4 py-2 text-xs font-semibold text-white hover:bg-navy cursor-pointer"
        @click="adminStore.persist()"
      >
        <Save class="h-3.5 w-3.5" />
        <span>Simpan Navigasi</span>
      </button>
    </div>

    <div class="space-y-4">
      <div
        v-for="(item, idx) in nav.items"
        :key="idx"
        class="rounded-lg border border-border bg-white p-5 space-y-4"
      >
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-3 flex-1">
            <input v-model="item.label" type="text" class="w-44 rounded border border-border px-2.5 py-1.5 text-sm font-bold text-navy" />
            <input v-model="item.link" type="text" class="w-44 rounded border border-border px-2.5 py-1.5 text-xs font-mono text-muted" />
          </div>
          <button
            type="button"
            class="inline-flex items-center gap-1 rounded border border-border px-2.5 py-1.5 text-xs font-semibold text-navy hover:border-blue cursor-pointer"
            @click="addChildItem(item)"
          >
            <Plus class="h-3.5 w-3.5" />
            <span>Tambah Dropdown</span>
          </button>
        </div>

        <!-- Level 1 Dropdown Items -->
        <div v-if="item.children?.length" class="ml-4 space-y-3 border-l-2 border-border pl-4">
          <div
            v-for="(child, cIdx) in item.children"
            :key="cIdx"
            class="rounded-md border border-border bg-surface-alt/50 p-3 space-y-2.5"
          >
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <input v-model="child.label" type="text" class="w-48 rounded border border-border bg-white px-2.5 py-1 text-xs font-semibold" />
                <input v-model="child.link" type="text" class="w-56 rounded border border-border bg-white px-2.5 py-1 text-[11px] font-mono text-muted" />
              </div>
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  class="inline-flex items-center gap-1 rounded border border-border bg-white px-2 py-1 text-[11px] font-semibold text-blue hover:border-blue cursor-pointer"
                  @click="addSubChildItem(child)"
                >
                  <Plus class="h-3 w-3" />
                  <span>Sub-Flyout</span>
                </button>
                <button
                  type="button"
                  class="text-red-600 hover:text-red-700 cursor-pointer"
                  @click="removeChildItem(item, cIdx)"
                >
                  <Trash2 class="h-3.5 w-3.5" />
                </button>
              </div>
            </div>

            <!-- Level 2 Flyout Sub-items -->
            <div v-if="child.children?.length" class="ml-4 space-y-1.5 border-l border-border pl-3">
              <div
                v-for="(sub, sIdx) in child.children"
                :key="sIdx"
                class="flex flex-wrap items-center gap-2"
              >
                <input v-model="sub.label" type="text" class="w-52 rounded border border-border bg-white px-2 py-1 text-xs" />
                <input v-model="sub.link" type="text" class="w-64 rounded border border-border bg-white px-2 py-1 text-[11px] font-mono text-muted" />
                <button
                  type="button"
                  class="text-muted hover:text-red-600 cursor-pointer"
                  @click="removeSubChildItem(child, sIdx)"
                >
                  <Trash2 class="h-3.5 w-3.5" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

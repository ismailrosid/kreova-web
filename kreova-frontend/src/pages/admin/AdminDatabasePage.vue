<script setup>
import { ref } from 'vue'
import { Database, Copy, Check, Table2, Code2 } from 'lucide-vue-next'
import { databaseTables } from '@/services/admin/schemaMetadata'
import schemaSql from '../../../../database/schema.sql?raw'

const viewMode = ref('tables')
const copied = ref(false)

async function copySql() {
  try {
    await navigator.clipboard.writeText(schemaSql)
    copied.value = true
    setTimeout(() => {
      copied.value = false
    }, 2000)
  } catch {
    copied.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-white p-5 sm:flex-row sm:items-center">
      <div>
        <div class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider text-blue uppercase">
          <Database class="h-3.5 w-3.5" />
          <span>MySQL 8+ / MariaDB / Laravel Migration Ready</span>
        </div>
        <h2 class="mt-1 font-heading text-lg font-bold text-navy">
          Rancangan Database KREOVA ({{ databaseTables.length }} Tabel)
        </h2>
        <p class="text-xs text-muted">
          Dirancang langsung dari struktur halaman depan, dropdown multi-level, portofolio, layanan, dan dukungan bilingual (ID/EN).
        </p>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 rounded-md px-3 py-2 text-xs font-semibold transition-colors cursor-pointer"
          :class="viewMode === 'tables' ? 'bg-navy text-white' : 'border border-border text-ink'"
          @click="viewMode = 'tables'"
        >
          <Table2 class="h-3.5 w-3.5" />
          <span>Daftar Tabel</span>
        </button>
        <button
          type="button"
          class="inline-flex items-center gap-1.5 rounded-md px-3 py-2 text-xs font-semibold transition-colors cursor-pointer"
          :class="viewMode === 'sql' ? 'bg-navy text-white' : 'border border-border text-ink'"
          @click="viewMode = 'sql'"
        >
          <Code2 class="h-3.5 w-3.5" />
          <span>SQL Schema</span>
        </button>
      </div>
    </div>

    <!-- Tables Grid View -->
    <div v-if="viewMode === 'tables'" class="grid gap-5 lg:grid-cols-2">
      <div
        v-for="table in databaseTables"
        :key="table.name"
        class="rounded-lg border border-border bg-white overflow-hidden shadow-2xs"
      >
        <div class="flex items-center justify-between border-b border-border bg-surface-alt px-4 py-3">
          <div>
            <h3 class="font-mono text-sm font-bold text-navy">{{ table.name }}</h3>
            <p class="text-[11px] text-muted">{{ table.description }}</p>
          </div>
          <span class="rounded bg-blue/10 px-2 py-0.5 text-[10px] font-semibold text-blue shrink-0">
            {{ table.section }}
          </span>
        </div>

        <table class="w-full text-left text-xs">
          <thead class="border-b border-border bg-white text-[11px] text-muted uppercase">
            <tr>
              <th class="px-4 py-2">Kolom</th>
              <th class="px-4 py-2">Tipe</th>
              <th class="px-4 py-2">Key</th>
              <th class="px-4 py-2">Catatan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border/70">
            <tr v-for="col in table.columns" :key="col.name">
              <td class="px-4 py-2 font-mono font-semibold text-ink">{{ col.name }}</td>
              <td class="px-4 py-2 font-mono text-[11px] text-muted">{{ col.type }}</td>
              <td class="px-4 py-2">
                <span
                  v-if="col.key"
                  class="rounded px-1.5 py-0.5 text-[10px] font-bold"
                  :class="
                    col.key === 'PK'
                      ? 'bg-navy text-white'
                      : col.key === 'FK'
                        ? 'bg-cyan/20 text-navy'
                        : 'bg-orange/20 text-navy'
                  "
                >
                  {{ col.key }}
                </span>
              </td>
              <td class="px-4 py-2 text-muted">{{ col.note }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Raw SQL View -->
    <div v-else class="rounded-lg border border-border bg-navy text-slate-100 overflow-hidden">
      <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
        <span class="font-mono text-xs text-cyan">database/schema.sql</span>
        <button
          type="button"
          class="inline-flex items-center gap-1.5 rounded bg-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/20 cursor-pointer"
          @click="copySql"
        >
          <Check v-if="copied" class="h-3.5 w-3.5 text-cyan" />
          <Copy v-else class="h-3.5 w-3.5" />
          <span>{{ copied ? 'Tersalin!' : 'Salin SQL' }}</span>
        </button>
      </div>
      <pre class="overflow-x-auto p-5 font-mono text-xs leading-relaxed text-slate-200">{{ schemaSql }}</pre>
    </div>
  </div>
</template>

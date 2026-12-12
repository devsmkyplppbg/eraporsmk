<script setup>
import OnlineUsersCard from './OnlineUsersCard.vue'

const dashboard = shallowRef(null)
const failed = ref(false)
const numbers = new Intl.NumberFormat('id-ID')
const metricMarks = {
  PTK: { icon: 'tabler-school', group: 'people' },
  'Peserta Didik': { icon: 'tabler-users', group: 'people' },
  CP: { icon: 'tabler-book-2', group: 'learning' },
  TP: { icon: 'tabler-target', group: 'learning' },
  'Nilai Akhir': { icon: 'tabler-report-analytics', group: 'assessment' },
  'Nilai Projek': { icon: 'tabler-clipboard-list', group: 'assessment' },
}
const school = computed(() => dashboard.value?.sekolah)
const address = computed(() => {
  const s = school.value
  return s ? [s.desa_kelurahan, s.kecamatan, s.kabupaten, s.provinsi, s.kode_pos].filter(Boolean).join(', ') : ''
})

async function fetchData() {
  failed.value = false
  try {
    dashboard.value = await $api('/dashboard', {
      method: 'POST',
      body: { periode_aktif: $semester.nama, sekolah_id: $user.sekolah_id, semester_id: $semester.semester_id },
    })
  } catch {
    failed.value = true
  }
}
onMounted(fetchData)
</script>

<template>
  <div class="school-dashboard">
    <VCard tag="section" flat class="dashboard-overview" aria-label="Ringkasan sekolah" :aria-busy="!dashboard && !failed">
      <header class="dashboard-heading">
        <h1 class="text-h4">Beranda</h1>
        <span v-if="$semester.nama" class="dashboard-period">
          <VIcon icon="tabler-calendar" size="18" aria-hidden="true" />{{ $semester.nama }}
        </span>
      </header>
      <div v-if="failed" class="dashboard-notice" role="status">
        Rekap dan data sekolah belum dapat dimuat.
        <VBtn variant="text" @click="fetchData">Coba lagi</VBtn>
      </div>
      <dl v-else-if="dashboard" class="school-summary">
        <div v-for="stat in dashboard.rekap" :key="stat.data" class="summary-metric" :class="metricMarks[stat.data]?.group">
          <dt>
            <VIcon :icon="metricMarks[stat.data]?.icon || 'tabler-clipboard-list'" size="18" aria-hidden="true" />
            {{ stat.data }}
          </dt>
          <dd>{{ numbers.format(stat.jml) }}</dd>
        </div>
      </dl>
      <div v-else class="school-summary" aria-label="Memuat ringkasan sekolah">
        <VSkeletonLoader v-for="n in 6" :key="n" type="list-item-two-line" />
      </div>
    </VCard>

    <div class="dashboard-panels">
      <OnlineUsersCard />
      <VCard v-if="!failed" tag="section" flat aria-label="Data Sekolah" class="school-panel" :aria-busy="!dashboard">
        <header class="school-identity">
          <span class="school-emblem" aria-hidden="true"><VIcon icon="tabler-school" size="24" /></span>
          <div>
            <h2 class="text-h5">Data Sekolah</h2>
            <p v-if="school" class="school-name">{{ school.nama }}</p>
          </div>
        </header>
        <dl v-if="school" class="school-details">
          <div><dt>NPSN</dt><dd>{{ school.npsn || 'Tidak tercantum' }}</dd></div>
          <div><dt>Kepala sekolah</dt><dd>{{ school.kepala_sekolah?.nama_lengkap || 'Tidak tercantum' }}</dd></div>
          <div class="school-address"><dt>Alamat</dt><dd>{{ school.alamat || 'Tidak tercantum' }}<span v-if="address">{{ address }}</span></dd></div>
          <div><dt>Email</dt><dd>{{ school.email || 'Tidak tercantum' }}</dd></div>
          <div><dt>Website</dt><dd>{{ school.website || 'Tidak tercantum' }}</dd></div>
        </dl>
        <VSkeletonLoader v-else-if="!dashboard" type="paragraph" />
        <p v-else class="ma-0 pa-4">Data sekolah belum tersedia.</p>
      </VCard>
    </div>
  </div>
</template>

<style scoped>
.school-dashboard {
  display: grid;
  --home-inset: 1rem;
  --home-line: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  gap: 1rem;
  margin-block-end: 1.5rem;
  color: rgb(var(--v-theme-on-surface));
}
.dashboard-overview, .school-panel { border: var(--home-line); }
.dashboard-heading, .dashboard-notice {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 0.25rem 1rem;
}
.dashboard-heading, .dashboard-notice { padding: var(--home-inset); }
.dashboard-heading { border-block-end: var(--home-line); }
.dashboard-period { display: inline-flex; align-items: center; gap: 0.5rem; }
.dashboard-period .v-icon { color: rgb(var(--v-action-primary)); }
.dashboard-period, .school-dashboard dt, .school-address span {
  color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity));
  font-size: 0.8125rem;
  line-height: 1.45;
}
.school-summary {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  margin: 0;
}
.summary-metric {
  --metric-tint: var(--v-theme-primary);
  --metric-ink: var(--v-action-primary);
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  padding: 0.875rem var(--home-inset);
  background: rgba(var(--metric-tint), 0.075);
}
.summary-metric.people { --metric-tint: var(--v-theme-info); --metric-ink: var(--v-action-info); }
.summary-metric.assessment { --metric-tint: var(--v-theme-warning); --metric-ink: var(--v-action-warning); }
.summary-metric dt { display: flex; align-items: center; gap: 0.375rem; }
.summary-metric .v-icon { flex: none; color: rgb(var(--metric-ink)); }
.school-summary dd {
  order: -1;
  margin: 0;
  color: rgb(var(--metric-ink));
  font-size: 1.75rem;
  font-weight: 600;
  line-height: 1.15;
  font-variant-numeric: tabular-nums;
  overflow-wrap: anywhere;
}
.dashboard-panels { display: grid; grid-template-columns: minmax(0, 1fr); align-items: start; gap: inherit; }
.school-identity {
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  align-items: center;
  gap: 0.875rem;
  padding: var(--home-inset);
  border-block-end: var(--home-line);
  background: rgba(var(--v-theme-primary), 0.055);
}
.school-emblem {
  display: grid;
  place-items: center;
  inline-size: 2.75rem;
  block-size: 2.75rem;
  border-radius: var(--v-border-radius, 6px);
  color: rgb(var(--v-action-primary));
  background: rgba(var(--v-theme-primary), 0.12);
}
.school-name { margin: 0.25rem 0 0; font-weight: 500; overflow-wrap: anywhere; }
.school-details { display: grid; gap: 0.875rem 1.5rem; margin: 0; padding: var(--home-inset); }
.school-details dd { margin: 0.25rem 0 0; font-weight: 500; overflow-wrap: anywhere; }
.school-address { grid-column: 1 / -1; padding-block: 0.875rem; border-block: var(--home-line); }
.school-address span { display: block; margin-block-start: 0.25rem; }
@media (min-width: 600px) {
  .school-dashboard { --home-inset: 1.25rem; gap: 1.25rem; }
  .school-summary { grid-auto-flow: column; grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: repeat(2, auto); }
  .school-details { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 960px) {
  .school-summary { grid-auto-flow: row; grid-template-columns: repeat(6, minmax(0, 1fr)); grid-template-rows: auto; }
  .dashboard-panels { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }
}
</style>

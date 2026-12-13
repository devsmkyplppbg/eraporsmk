<script setup>
import OnlineUsersCard from './OnlineUsersCard.vue'

const dashboard = shallowRef(null)
const failed = ref(false)
const numbers = new Intl.NumberFormat('id-ID')
const sections = {
  people: { title: 'Warga sekolah', icon: 'tabler-users' },
  learning: { title: 'Pembelajaran', icon: 'tabler-book-2' },
  assessment: { title: 'Penilaian', icon: 'tabler-report-analytics' },
  other: { title: 'Rekap lainnya', icon: 'tabler-list' },
}
const groupsByMetric = { PTK: 'people', 'Peserta Didik': 'people', CP: 'learning', TP: 'learning', 'Nilai Akhir': 'assessment', 'Nilai Projek': 'assessment' }
const metricGroups = computed(() => {
  const grouped = new Map()
  for (const metric of dashboard.value?.rekap ?? []) {
    const key = groupsByMetric[metric.data] ?? 'other'
    if (!grouped.has(key)) grouped.set(key, [])
    grouped.get(key).push(metric)
  }
  return grouped
})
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
        <h2 class="text-h6">Rekap semester</h2>
      </header>
      <div v-if="failed" class="dashboard-notice" role="status">
        Rekap dan data sekolah belum dapat dimuat.
        <VBtn variant="text" @click="fetchData">Coba lagi</VBtn>
      </div>
      <div v-else-if="metricGroups.size" class="school-summary">
        <section v-for="[key, metrics] in metricGroups" :key="key" class="summary-group" :class="key">
          <h3 class="summary-label"><VIcon :icon="sections[key].icon" size="18" aria-hidden="true" />{{ sections[key].title }}</h3>
          <dl class="summary-values">
            <div v-for="stat in metrics" :key="stat.data" class="summary-metric">
              <dt>{{ stat.data }}</dt>
              <dd>{{ numbers.format(stat.jml) }}</dd>
            </div>
          </dl>
        </section>
      </div>
      <p v-else-if="dashboard" class="ma-0 pa-4">Belum ada data rekap.</p>
      <div v-else class="school-summary" aria-label="Memuat ringkasan sekolah">
        <VSkeletonLoader v-for="n in 3" :key="n" type="list-item-two-line" />
      </div>
    </VCard>

    <OnlineUsersCard />
    <VCard v-if="!failed" tag="section" flat aria-label="Data Sekolah" class="school-panel" :aria-busy="!dashboard">
        <header class="school-identity">
          <span class="school-emblem" aria-hidden="true"><VIcon icon="tabler-school" size="24" /></span>
          <div>
            <h2 class="text-h6">Data Sekolah</h2>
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
</template>

<style scoped>
.school-dashboard {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  align-items: start;
  --home-inset: 1rem;
  --home-line: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  gap: 1rem;
  margin-block-end: 1.5rem;
  color: rgb(var(--v-theme-on-surface));
}
.dashboard-overview, .school-panel { border: var(--home-line); }
.dashboard-heading { padding: var(--home-inset) var(--home-inset) 0.875rem; }
.dashboard-notice { display: flex; align-items: center; flex-wrap: wrap; gap: 0.5rem; padding: var(--home-inset); }
.school-dashboard dt, .school-address span {
  color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity));
  font-size: 0.8125rem;
  line-height: 1.45;
}
.school-summary { display: grid; gap: 0.625rem; padding: 0 var(--home-inset) var(--home-inset); }
.summary-group {
  --tone: var(--v-theme-primary);
  --ink: var(--v-action-primary);
  padding: 0.75rem 0.875rem;
  background: rgba(var(--tone), 0.07);
  border-radius: var(--v-border-radius, 6px);
}
.summary-group.people { --tone: var(--v-theme-info); --ink: var(--v-action-info); }
.summary-group.assessment { --tone: var(--v-theme-warning); --ink: var(--v-action-warning); }
.summary-label { display: flex; align-items: center; gap: 0.5rem; margin: 0 0 0.625rem; color: rgb(var(--ink)); font-size: 0.875rem; font-weight: 600; }
.summary-values { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); margin: 0; gap: 0.5rem 1rem; }
.summary-metric { min-inline-size: 0; }
.summary-metric dt { color: rgb(var(--v-theme-on-surface)); }
.summary-metric dd { margin: 0.125rem 0 0; font-size: 1rem; font-weight: 650; line-height: 1.35; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.school-identity {
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  align-items: center;
  gap: 0.875rem;
  padding: var(--home-inset);
  border-block-end: var(--home-line);
  background: linear-gradient(105deg, rgba(var(--v-theme-primary), 0.13), rgba(var(--v-theme-primary), 0.035));
}
.school-emblem {
  display: grid;
  place-items: center;
  inline-size: 2.25rem;
  block-size: 2.25rem;
  border-radius: var(--v-border-radius, 6px);
  color: rgb(var(--v-action-primary));
  background: rgb(var(--v-theme-surface));
  border: thin solid rgba(var(--v-theme-primary), 0.2);
}
.school-name { margin: 0.25rem 0 0; font-weight: 500; overflow-wrap: anywhere; }
.school-details { display: grid; gap: 0.875rem 1.5rem; margin: 0; padding: var(--home-inset); }
.school-details dd { margin: 0.25rem 0 0; font-weight: 500; overflow-wrap: anywhere; }
.school-address { grid-column: 1 / -1; padding-block: 0.875rem; border-block: var(--home-line); }
.school-address span { display: block; margin-block-start: 0.25rem; }
@media (min-width: 600px) {
  .school-dashboard { --home-inset: 1.25rem; gap: 1.25rem; }
  .summary-group { display: grid; grid-template-columns: minmax(8.5rem, 0.8fr) minmax(0, 2fr); align-items: center; gap: 1rem; padding: 0.875rem 1rem; }
  .summary-label { margin: 0; }
  .school-details { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 960px) {
  .school-dashboard { grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); }
  .school-panel { grid-column: 1 / -1; }
  .school-details { grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr) minmax(0, 1.6fr); }
  .school-address { grid-column: auto; grid-row: span 2; border: 0; padding: 0; }
}
</style>

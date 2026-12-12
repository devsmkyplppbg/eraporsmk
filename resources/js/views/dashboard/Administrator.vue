<script setup>
import OnlineUsersCard from './OnlineUsersCard.vue'

const dashboard = shallowRef(null)
const failed = ref(false)
const numbers = new Intl.NumberFormat('id-ID')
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
    <header class="dashboard-heading">
      <h1 class="text-h4">Beranda</h1>
      <span class="dashboard-period">{{ $semester.nama }}</span>
    </header>
    <VCard v-if="failed" class="dashboard-notice" role="status">
      Rekap dan data sekolah belum dapat dimuat.
      <VBtn variant="text" @click="fetchData">Coba lagi</VBtn>
    </VCard>
    <VCard v-else tag="section" aria-label="Ringkasan sekolah" :aria-busy="!dashboard">
      <dl v-if="dashboard" class="school-summary">
        <div v-for="stat in dashboard.rekap" :key="stat.data">
          <dt>{{ stat.data }}</dt>
          <dd>{{ numbers.format(stat.jml) }}</dd>
        </div>
      </dl>
      <div v-else class="school-summary" aria-label="Memuat ringkasan sekolah">
        <VSkeletonLoader v-for="n in 6" :key="n" type="list-item-two-line" />
      </div>
    </VCard>

    <div class="dashboard-panels">
      <OnlineUsersCard />
      <VCard v-if="!failed" tag="section" aria-label="Data Sekolah" class="school-panel" :aria-busy="!dashboard">
        <header>
          <h2 class="text-h5">Data Sekolah</h2>
          <p v-if="school" class="school-name">{{ school.nama }}</p>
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
  gap: 1.25rem;
  margin-block-end: 1.5rem;
  color: rgb(var(--v-theme-on-surface));
}
.dashboard-heading, .dashboard-notice {
  display: flex;
  align-items: baseline;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 0.25rem 1rem;
}
.dashboard-notice { padding: 1rem 1.25rem; }
.dashboard-period, .school-dashboard dt, .school-address span {
  color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity));
  font-size: 0.8125rem;
  line-height: 1.45;
}
.school-summary {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1px;
  margin: 0;
  background: rgba(var(--v-border-color), var(--v-border-opacity));
}
.school-summary > div { padding: 0.875rem 1rem; background: rgb(var(--v-theme-surface)); }
.school-summary dd {
  margin: 0.25rem 0 0;
  font-size: 1.5rem;
  font-weight: 600;
  line-height: 1.15;
  font-variant-numeric: tabular-nums;
  overflow-wrap: anywhere;
}
.dashboard-panels { display: grid; grid-template-columns: minmax(0, 1fr); align-items: start; gap: 1.25rem; }
.school-panel header { padding: 1.25rem; border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }
.school-name { margin: 0.375rem 0 0; font-weight: 500; overflow-wrap: anywhere; }
.school-details { display: grid; gap: 1rem 1.5rem; margin: 0; padding: 1.25rem; }
.school-details dd { margin: 0.25rem 0 0; overflow-wrap: anywhere; }
.school-address { grid-column: 1 / -1; }
.school-address span { display: block; margin-block-start: 0.25rem; }
@media (min-width: 600px) {
  .school-summary { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .school-details { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 960px) {
  .school-summary { grid-template-columns: repeat(6, minmax(0, 1fr)); }
  .dashboard-panels { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }
}
</style>

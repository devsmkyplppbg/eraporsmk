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
    <VCard
      tag="section"
      flat
      class="dashboard-overview"
      aria-label="Ringkasan sekolah"
      :aria-busy="!dashboard && !failed"
    >
      <header class="dashboard-heading">
        <div>
          <h2 class="overview-title">
            Rekap semester
          </h2>
          <p
            v-if="school?.nama"
            class="overview-school"
          >
            {{ school.nama }}
          </p>
        </div>
        <p
          v-if="$semester.nama"
          class="overview-period"
        >
          <VIcon
            icon="tabler-calendar"
            size="20"
            aria-hidden="true"
          />
          <span><small>Semester aktif</small>{{ $semester.nama }}</span>
        </p>
      </header>
      <div
        v-if="failed"
        class="dashboard-notice"
        role="status"
      >
        Rekap dan data sekolah belum dapat dimuat.
        <VBtn
          variant="text"
          @click="fetchData"
        >
          Coba lagi
        </VBtn>
      </div>
      <div
        v-else-if="metricGroups.size"
        class="school-summary"
      >
        <section
          v-for="[key, metrics] in metricGroups"
          :key="key"
          class="summary-group"
          :class="key"
        >
          <h3 class="summary-label">
            <VIcon
              :icon="sections[key].icon"
              size="18"
              aria-hidden="true"
            />{{ sections[key].title }}
          </h3>
          <dl class="summary-values">
            <div
              v-for="stat in metrics"
              :key="stat.data"
              class="summary-metric"
            >
              <dt>{{ stat.data }}</dt>
              <dd>{{ numbers.format(stat.jml) }}</dd>
            </div>
          </dl>
        </section>
      </div>
      <p
        v-else-if="dashboard"
        class="ma-0 pa-4"
      >
        Belum ada data rekap.
      </p>
      <div
        v-else
        class="school-summary"
        aria-label="Memuat ringkasan sekolah"
      >
        <VSkeletonLoader
          v-for="n in 3"
          :key="n"
          type="list-item-two-line"
        />
      </div>
    </VCard>

    <OnlineUsersCard />
    <VCard
      v-if="!failed"
      tag="section"
      flat
      aria-label="Data Sekolah"
      class="school-panel"
      :aria-busy="!dashboard"
    >
      <header class="school-identity">
        <VIcon
          class="school-emblem"
          icon="tabler-school"
          size="24"
          aria-hidden="true"
        />
        <h2 class="text-h5 mb-0">
          Data Sekolah
        </h2>
      </header>
      <dl
        v-if="school"
        class="school-details"
      >
        <div><dt>NPSN</dt><dd>{{ school.npsn || 'Tidak tercantum' }}</dd></div>
        <div><dt>Kepala sekolah</dt><dd>{{ school.kepala_sekolah?.nama_lengkap || 'Tidak tercantum' }}</dd></div>
        <div class="school-address">
          <dt>Alamat</dt><dd>{{ school.alamat || 'Tidak tercantum' }}<span v-if="address">{{ address }}</span></dd>
        </div>
        <div><dt>Email</dt><dd>{{ school.email || 'Tidak tercantum' }}</dd></div>
        <div><dt>Website</dt><dd>{{ school.website || 'Tidak tercantum' }}</dd></div>
      </dl>
      <VSkeletonLoader
        v-else-if="!dashboard"
        type="paragraph"
      />
      <p
        v-else
        class="ma-0 pa-4"
      >
        Data sekolah belum tersedia.
      </p>
    </VCard>
  </div>
</template>

<style scoped>
.school-dashboard {
  --home-inset: clamp(1rem, 2vw, 1.75rem);
  --home-line: thin solid rgba(var(--v-border-color), var(--v-border-opacity));

  display: grid;
  align-items: start;
  gap: 1rem;
  grid-template-columns: minmax(0, 1fr);
  margin-block-end: 1.5rem;
}

.dashboard-overview,
.school-panel {
  border: var(--home-line);
  color: rgb(var(--v-theme-on-surface));
  container-type: inline-size;
}

.dashboard-overview { grid-column: 1 / -1; }
.dashboard-heading {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  padding: var(--home-inset);
  border-block-end: var(--home-line);
  background-color: rgba(var(--v-theme-primary), 0.055);
  gap: 1rem 2rem;
  overflow-wrap: anywhere;
}
.overview-title {
  margin: 0;
  font-size: clamp(1.5rem, 1.15rem + 1vw, 2rem);
  font-weight: 650;
  letter-spacing: -0.02em;
  line-height: 1.2;
}
.overview-school { margin: 0.375rem 0 0; }
.overview-period { display: flex; align-items: center; margin: 0; font-weight: 600; gap: 0.625rem; }
.overview-period .v-icon { color: rgb(var(--v-action-primary)); }
.overview-period small { display: block; font-weight: 400; }
.dashboard-notice { display: flex; flex-wrap: wrap; align-items: center; padding: var(--home-inset); gap: 0.5rem; }

.school-dashboard dt,
.overview-period small,
.school-address span {
  color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity));
  font-size: 0.8125rem;
  line-height: 1.45;
}
.school-summary { display: grid; padding: var(--home-inset); gap: 1.25rem var(--home-inset); }
.summary-group { min-inline-size: 0; }
.summary-group.people { --metric-ink: var(--v-action-info); }
.summary-group.assessment { --metric-ink: var(--v-action-warning); }
.summary-label {
  display: flex;
  align-items: center;
  padding-block-end: 0.625rem;
  border-block-end: var(--home-line);
  color: rgb(var(--metric-ink, var(--v-action-primary)));
  font-size: 0.9375rem;
  font-weight: 600;
  gap: 0.5rem;
  margin-block: 0 0.75rem;
}
.summary-values { display: grid; margin: 0; gap: 0.75rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
.summary-metric { min-inline-size: 0; overflow-wrap: anywhere; }
.summary-metric dd {
  margin: 0.125rem 0 0;
  font-size: clamp(1.375rem, 1.05rem + 1vw, 1.875rem);
  font-variant-numeric: tabular-nums;
  font-weight: 650;
  letter-spacing: -0.02em;
  line-height: 1.2;
}

.school-identity { display: flex; align-items: center; padding: var(--home-inset); border-block-end: var(--home-line); gap: 0.75rem; }
.school-emblem { color: rgb(var(--v-action-primary)); }
.school-details { display: grid; padding: var(--home-inset); margin: 0; gap: 1rem 1.5rem; }
.school-details dd { margin: 0.25rem 0 0; font-weight: 500; overflow-wrap: anywhere; }
.school-address { border-block: var(--home-line); grid-column: 1 / -1; padding-block: 1rem; }
.school-address span { display: block; margin-block-start: 0.25rem; }

@container (min-width: 30rem) {
  .school-details { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@container (min-width: 30rem) and (max-width: 49.99rem) {
  .summary-group { display: grid; align-items: center; gap: 1rem; grid-template-columns: minmax(9rem, 1fr) minmax(0, 2fr); }
  .summary-label { padding: 0; border: 0; margin: 0; }
}
@container (min-width: 50rem) {
  .school-summary { grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); }
}
@media (min-width: 960px) {
  .school-dashboard { gap: 1.25rem; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); }
}
</style>

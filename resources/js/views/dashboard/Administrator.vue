<script setup>
const iconTabler = {
  'user-graduate': 'tabler-school',
  'children': 'tabler-users',
  'list-check': 'tabler-list-check',
  'spell-check': 'tabler-text-spellcheck',
}
const rekap = ref([])
const sekolah = ref({})
const loadingBody = ref(true)
const onlineUsers = ref([])
const onlineTotal = ref(0)
const loadingOnline = ref(true)
const onlineError = ref(false)
const visibleOnlineUsers = computed(() => onlineUsers.value.slice(0, 12))

const initials = (name) => {
  const parts = String(name ?? '').trim().split(/\s+/).filter(Boolean)
  return parts.length ? parts.slice(0, 2).map(part => part[0]).join('').toUpperCase() : '?'
}
let onlineTimer
let onlineFetching = false

const fetchData = async () => {
  try {
    await $api('/dashboard', {
      method: 'POST',
      body: {
        periode_aktif: $semester.nama,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
      },
      onResponse({ request, response, options }) {
        let getData = response._data
        if(getData){
          rekap.value = getData.rekap
          sekolah.value = getData.sekolah
        }
      },
    })
  } catch (error) {
    console.error('fetchData', error);
  } finally {
    loadingBody.value = false;
  }
}

const fetchOnline = async () => {
  if (onlineFetching) return
  onlineFetching = true
  try {
    const data = await $api('/presence', {
      query: {
        periode_aktif: $semester.nama,
        detail: 1,
      },
    })
    onlineTotal.value = data?.total ?? 0
    onlineUsers.value = data?.users ?? []
    onlineError.value = false
  } catch (error) {
    onlineError.value = true
    console.error('fetchOnline', error)
  } finally {
    onlineFetching = false
    loadingOnline.value = false
  }
}

onMounted(() => {
  fetchData()
  fetchOnline()
  onlineTimer = setInterval(fetchOnline, 10000)
})

onBeforeUnmount(() => clearInterval(onlineTimer))
</script>
<template>
  <VRow>
    <VCol cols="12">
      <VRow class="match-height">
        <template v-if="loadingBody">
          <VCol v-for="index in 6" :key="index" cols="6" sm="4" lg="2">
            <VCard class="text-center">
              <VProgressCircular :size="60" indeterminate color="error" class="my-10" />
            </VCard>
          </VCol>
        </template>
        <template v-else>
          <VCol v-for="(data, index) in rekap" :key="index" cols="6" sm="4" lg="2">
            <VCard class="logistics-card-statistics"
              :style="{ borderBlockEndColor: `rgba(var(--v-theme-${data.variant}), 0.38)` }">
              <VCardText class="pa-4">
                <div class="d-flex align-center flex-wrap gap-2 mb-2">
                  <VAvatar variant="tonal" :color="data.variant" rounded>
                    <VIcon :icon="iconTabler[data.icon] || 'tabler-circle'" :size="24" />
                  </VAvatar>
                  <h4 class="text-h4">{{ data.jml }}</h4>
                </div>
                <div class="text-body-1">{{ data.data }}</div>
              </VCardText>
            </VCard>
          </VCol>
        </template>
      </VRow>
    </VCol>
    <VCol cols="12">
      <VCard>
        <VCardItem>
          <template #title>
            <div class="d-flex align-center gap-2">
              <span class="online-indicator" :class="{ 'is-error': onlineError }" />
              Pengguna Online
            </div>
          </template>
          <template #subtitle>
            <span v-if="onlineError" class="text-warning">Gagal memperbarui data</span>
            <span v-else>Diperbarui otomatis setiap 10 detik</span>
          </template>
          <template #append>
            <span class="online-total text-body-2 text-medium-emphasis">{{ onlineTotal }} pengguna</span>
          </template>
        </VCardItem>
        <VDivider />
        <VCardText>
          <div v-if="loadingOnline" class="online-grid">
            <VSkeletonLoader v-for="index in 3" :key="index" type="list-item-avatar-two-line" class="online-skeleton" />
          </div>
          <template v-else-if="onlineUsers.length">
            <div class="online-grid">
              <div v-for="pengguna in visibleOnlineUsers" :key="pengguna.user_id" class="online-person">
                <VAvatar size="32" variant="tonal" color="primary" class="online-person__avatar">
                  {{ initials(pengguna.name) }}
                </VAvatar>
                <div class="online-person__meta">
                  <div class="online-person__name text-body-2 font-weight-medium">
                    {{ pengguna.name }}
                  </div>
                  <div class="online-person__role text-caption text-medium-emphasis">
                    {{ pengguna.role || 'Pengguna' }}
                  </div>
                </div>
              </div>
            </div>
            <div v-if="onlineTotal > visibleOnlineUsers.length" class="online-more text-caption text-medium-emphasis">
              +{{ onlineTotal - visibleOnlineUsers.length }} lainnya
            </div>
          </template>
          <div v-else-if="onlineError" class="online-state">
            <div class="text-body-2 font-weight-medium text-warning">Daftar pengguna belum tersedia</div>
            <div class="text-caption text-medium-emphasis">Mencoba lagi otomatis setiap 10 detik.</div>
          </div>
          <div v-else class="online-state">
            <div class="text-body-2 font-weight-medium text-medium-emphasis">Belum ada pengguna online</div>
          </div>
        </VCardText>
      </VCard>
    </VCol>
    <VCol cols="12">
      <VRow>
        <VCol cols="12">
          <VCard title="Data Sekolah" v-if="loadingBody">
            <VCardText class="text-center">
              <VProgressCircular :size="60" indeterminate color="error" class="my-10" />
            </VCardText>
          </VCard>
          <VCard title="Data Sekolah" class="mb-10" v-else>
            <VDivider />
            <VTable class="school-details">
              <tbody>
                <tr>
                  <td>Nama Sekolah</td>
                  <td>{{ sekolah.nama }}</td>
                </tr>
                <tr>
                  <td>NPSN</td>
                  <td>{{ sekolah.npsn }}</td>
                </tr>
                <tr>
                  <td>Alamat</td>
                  <td>{{ sekolah.alamat }}</td>
                </tr>
                <tr>
                  <td>Kodepos</td>
                  <td>{{ sekolah.kode_pos }}</td>
                </tr>
                <tr>
                  <td>Desa/Kelurahan</td>
                  <td>{{ sekolah.desa_kelurahan }}</td>
                </tr>
                <tr>
                  <td>Kecamatan</td>
                  <td>{{ sekolah.kecamatan }}</td>
                </tr>
                <tr>
                  <td>Kabupaten/Kota</td>
                  <td>{{ sekolah.kabupaten }}</td>
                </tr>
                <tr>
                  <td>Provinsi</td>
                  <td>{{ sekolah.provinsi }}</td>
                </tr>
                <tr>
                  <td>Email</td>
                  <td>{{ sekolah.email }}</td>
                </tr>
                <tr>
                  <td>Website</td>
                  <td>{{ sekolah.website }}</td>
                </tr>
                <tr>
                  <td>Kepala Sekolah</td>
                  <td>{{ sekolah.kepala_sekolah?.nama_lengkap }}</td>
                </tr>
              </tbody>
            </VTable>
          </VCard>
        </VCol>
      </VRow>
    </VCol>
  </VRow>
</template>
<style lang="scss" scoped>
.logistics-card-statistics {
  border-block-end: 2px solid;
  font-variant-numeric: tabular-nums;
}

.online-indicator {
  position: relative;
  display: inline-block;
  flex: 0 0 auto;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: rgb(var(--v-theme-success));
  box-shadow: 0 0 0 3px rgba(var(--v-theme-success), 0.16);
}

.online-indicator::after {
  position: absolute;
  inset: -4px;
  border: 2px solid rgba(var(--v-theme-success), 0.35);
  border-radius: inherit;
  content: '';
  animation: online-pulse 2s ease-out infinite;
}

.online-indicator.is-error {
  background: rgb(var(--v-theme-warning));
  box-shadow: 0 0 0 3px rgba(var(--v-theme-warning), 0.16);
}

.online-indicator.is-error::after {
  border-color: rgba(var(--v-theme-warning), 0.35);
  animation: none;
}

.online-total {
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}

.online-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 0.75rem 1rem;
}

.online-person {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  min-inline-size: 0;
}

.online-person__meta {
  min-inline-size: 0;
}

.online-person__name,
.online-person__role {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.online-more {
  margin-block-start: 0.75rem;
}

.online-state {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  padding-block: 1rem;
  text-align: center;
}

.online-skeleton {
  border-radius: 0.5rem;
}

@keyframes online-pulse {
  0% {
    opacity: 0.8;
    transform: scale(0.6);
  }

  70%,
  100% {
    opacity: 0;
    transform: scale(1.6);
  }
}

@media (prefers-reduced-motion: reduce) {
  .online-indicator::after {
    animation: none;
  }
}

.school-details td:first-child {
  white-space: nowrap;
}

.school-details td:last-child {
  overflow-wrap: anywhere;
}
</style>

<script setup>
onMounted(async () => {
  await fetchData();
});
const iconTabler = {
  'user-graduate': 'tabler-school',
  'children': 'tabler-users',
  'list-check': 'tabler-list-check',
  'spell-check': 'tabler-text-spellcheck',
}
const rekap = ref([])
const sekolah = ref({})
const loadingBody = ref(true)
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

.school-details td:first-child {
  white-space: nowrap;
}

.school-details td:last-child {
  overflow-wrap: anywhere;
}
</style>

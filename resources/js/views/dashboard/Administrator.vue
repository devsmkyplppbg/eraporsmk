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
        <VCol v-for="index in 6" :key="index" cols="6" sm="2" v-if="loadingBody">
          <div>
            <VCard class="text-center">
              <VProgressCircular :size="60" indeterminate color="error" class="my-10" />
            </VCard>
          </div>
        </VCol>
        <template v-else>
          <VCol v-for="(data, index) in rekap" :key="index" cols="6" sm="2">
            <div>
              <VCard class="logistics-card-statistics cursor-pointer"
                :style="data.isHover ? `border-block-end-color: rgb(var(--v-theme-${data.color}))` : `border-block-end-color: rgba(var(--v-theme-${data.variant}),0.38)`"
                @mouseenter="data.isHover = true" @mouseleave="data.isHover = false">
                <VCardText>
                  <div class="d-flex align-center gap-x-4 mb-1">
                    <VAvatar variant="tonal" :color="data.variant" rounded>
                      <VIcon :icon="iconTabler[data.icon] || 'tabler-circle'" :size="24" />
                    </VAvatar>
                    <h4 class="text-h4">
                      {{ data.jml }}
                    </h4>
                  </div>
                  <div class="text-body-1 mb-1">
                    {{ data.data }}
                  </div>
                </VCardText>
              </VCard>
            </div>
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
            <VTable class="text-no-wrap">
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
@use "@core-scss/base/mixins" as mixins;

.logistics-card-statistics {
  border-block-end-style: solid;
  border-block-end-width: 2px;

  &:hover {
    border-block-end-width: 3px;
    margin-block-end: -1px;

    @include mixins.elevation(8);

    transition: all 0.1s ease-out;
  }
}

.skin--bordered {
  .logistics-card-statistics {
    border-block-end-width: 2px;

    &:hover {
      border-block-end-width: 3px;
      margin-block-end: -2px;
      transition: all 0.1s ease-out;
    }
  }
}

.v-expansion-panel-text__wrapper {
  padding: 0 20px 20px 124px;
}
</style>

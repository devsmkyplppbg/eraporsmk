<script setup>
import { fileUrl } from '@/utils/fileUrl'

definePage({
  meta: {
    action: 'read',
    subject: 'Guru',
    title: 'Ref. Tujuan Pembelajaran',
  },
})

const linkTemplateTp = ref()
const showUpload = ref(false)
const showCp = ref(false)
const showKd = ref(false)

const options = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  mata_pelajaran_id: null,
  page: 1,
  itemsPerPage: 10,
  searchQuery: '',
  sortby: 'updated_at',
  sortbydesc: 'DESC',
})

const headers = [
  {
    key: 'mata_pelajaran_id',
    title: 'Mata Pelajaran',
  },
  {
    key: 'rombel',
    title: 'rombel',
    align: 'center',
    sortable: false,
  },
  {
    key: 'kd_cp',
    title: 'CP/KD',
    sortable: false,
  },
  {
    key: 'kelas',
    title: 'Fase/Tingkat',
    sortable: false,
    align: 'center',
  },
  {
    key: 'deskripsi',
    title: 'Deskripsi',
  },
  {
    key: 'actions',
    title: 'Aksi',
    align: 'center',
    sortable: false,
    nowrap: true,
  },
]

const items = ref([])
const total = ref(0)
const data_rombel = ref([])
const data_mapel = ref([])
const loadingTable = ref(false)

onMounted(async () => {
  await fetchData()
})
watch(options, async () => {
  await fetchData()
}, { deep: true })
watch(
  () => options.value.searchQuery,
  () => {
    options.value.page = 1
  },
)

const updateSortBy = val => {
  options.value.sortby = val[0]?.key
  options.value.sortbydesc = val[0]?.order
}

const fetchData = async () => {
  loadingTable.value = true
  try {
    const response = await useApi(createUrl('/referensi/tujuan-pembelajaran', {
      query: {
        user_id: $user.user_id,
        guru_id: $user.guru_id,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
        periode_aktif: $semester.nama,
        tingkat: options.value.tingkat,
        rombongan_belajar_id: options.value.rombongan_belajar_id,
        mata_pelajaran_id: options.value.mata_pelajaran_id,
        q: options.value.searchQuery,
        page: options.value.page,
        per_page: options.value.itemsPerPage,
        sortby: options.value.sortby,
        sortbydesc: options.value.sortbydesc,
      },
    }))

    let getData = response.data
    items.value = getData.value.data.data
    total.value = getData.value.data.total
  } catch (error) {
    console.error(error)
  } finally {
    loadingTable.value = false
  }
}

const isConfirmDialogVisible = ref(false)

const notif = ref({
  color: null,
  title: null,
  text: null,
})

const filter = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  mata_pelajaran_id: null,
})

const isNotifVisible = ref(false)
const loadingRombel = ref(false)
const loadingMapel = ref(false)
const loadingCp = ref(false)
const loadingKd = ref(false)

const changeTingkat = async val => {
  loadingRombel.value = true
  data_rombel.value = []
  data_mapel.value = []
  filter.value.rombongan_belajar_id = null
  filter.value.mata_pelajaran_id = null
  options.value.tingkat = val
  if (val) {
    await $api('/referensi/get-data', {
      method: 'POST',
      body: {
        data: 'rombel',
        tingkat: val,
        user_id: $user.user_id,
        guru_id: $user.guru_id,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
        periode_aktif: $semester.nama,
      },
      onResponse({ response }) {
        let getData = response._data
        loadingRombel.value = false
        data_rombel.value = getData
      },
    })
  } else {
    loadingRombel.value = false
  }
}

const changeRombel = async val => {
  data_mapel.value = []
  loadingMapel.value = true
  filter.value.mata_pelajaran_id = null
  options.value.rombongan_belajar_id = val
  if (val) {
    await $api('/referensi/get-data', {
      method: 'POST',
      body: {
        data: 'mapel',
        rombongan_belajar_id: val,
        user_id: $user.user_id,
        guru_id: $user.guru_id,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
        periode_aktif: $semester.nama,
      },
      onResponse({ response }) {
        let getData = response._data
        loadingMapel.value = false

        // Satu mapel bisa punya beberapa baris pembelajaran (PKL: induk + satu per guru pembimbing).
        // Filter hanya butuh mata_pelajaran_id, tampilkan tiap mapel sekali.
        data_mapel.value = getData.mapel.filter((item, i, arr) => arr.findIndex(x => x.mata_pelajaran_id === item.mata_pelajaran_id) === i)
      },
    })
  } else {
    loadingMapel.value = false
  }
}

const changeMapel = async val => {
  options.value.mata_pelajaran_id = val
}

const isDialogVisible = ref(false)
const dialogTitle = ref('')

const defaultForm = {
  semester_id: $semester.semester_id,
  user_id: $user.user_id,
  guru_id: $user.guru_id,
  sekolah_id: $user.sekolah_id,
}

const form = ref({
  tp_id: null,
  tingkat: null,
  rombongan_belajar_id: [],
  mata_pelajaran_id: null,
  cp_id: null,
  kompetensi_dasar_id: null,
  template_excel: null,
  deskripsi: null,
  merdeka: false,
})

const errors = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  mata_pelajaran_id: null,
  cp_id: null,
  kompetensi_dasar_id: null,
  template_excel: null,
  deskripsi: null,
})

const getAksi = ref()
const confirmationText = ref()
const isCekTpDialogVisible = ref(false)
const nilaiTp = ref(0)
const tpNilai = ref(0)
const tpMapel = ref(0)
const tpPkl = ref(0)

const aksi = async (aksi, item) => {
  form.value.tp_id = item.tp_id
  getAksi.value = aksi
  if (aksi == 'mapping') {
    isDialogVisible.value = true
    dialogTitle.value = 'Petakan TP ke Rombongan Belajar'

    // isi tingkat + rombel dari pemetaan TP ini supaya daftar rombel tidak "No data"
    form.value.tingkat = item.cp ? (item.cp.fase === 'E' ? 10 : 11) : (item.kd ? (item.kd.kelas_10 ? 10 : 11) : null)
    form.value.rombongan_belajar_id = (item.tp_mapel ?? []).map(x => x.rombongan_belajar?.rombongan_belajar_id ?? x.rombongan_belajar_id).filter(Boolean)
    form.value.mata_pelajaran_id = item.cp ? item.cp.mata_pelajaran_id : (item.kd ? item.kd.mata_pelajaran_id : null)
    if (form.value.tingkat) await changeFormTingkat(form.value.tingkat)
  } else if (aksi == 'edit') {
    isDialogVisible.value = true
    form.value.deskripsi = item.deskripsi
    form.value.cp_id = item.cp ? item.cp.cp_id : null
    form.value.kompetensi_dasar_id = item.kd ? item.kd.kompetensi_dasar_id : null

    // opsi CP/KD dari rombel-mapel TP ini; opsi saat ini tetap ada walau tak lolos filter
    dataCp.value = item.cp ? [item.cp] : []
    dataKd.value = item.kd ? [item.kd] : []
    form.value.mata_pelajaran_id = item.cp ? item.cp.mata_pelajaran_id : (item.kd ? item.kd.mata_pelajaran_id : null)
    form.value.tingkat = item.cp ? (item.cp.fase === 'E' ? 10 : 11) : (item.kd ? (item.kd.kelas_10 ? 10 : 11) : null)

    // daftar CP/KD dari mapel rombel TP ini (pembelajaran pertama hasil pemetaan); opsi terpakai tetap ada walau tak lolos filter fase
    pembelajaranId.value = item.tp_mapel?.[0]?.pembelajaran_id ?? null
    await $api('/referensi/get-data', {
      method: 'POST',
      body: { ...defaultForm, ...form.value, pembelajaran_id: pembelajaranId.value, data: 'cp_kd', merdeka: item.kd ? 0 : 1 },
      onResponse({ response }) {
        const getData = response._data

        dataCp.value = getData.cp ?? []
        dataKd.value = getData.kd ?? []
        form.value.merdeka = getData.merdeka ?? false

        // opsi terpakai masuk list sesuai jenisnya (CP ke CP, KD ke KD) walau tak lolos filter
        const currentId = item.cp ? item.cp.cp_id : item.kd?.kompetensi_dasar_id
        const list = item.cp ? dataCp.value : dataKd.value
        if (currentId && !list.some(x => (item.cp ? x.cp_id : x.kompetensi_dasar_id) === currentId)) {
          list.push(item.cp || item.kd)
        }
      },
    })
    dialogTitle.value = 'Ubah Data Tujuan Pembelajaran'
  } else {
    isConfirmDialogVisible.value = true
    confirmationText.value = 'Tindakan ini tidak dapat dikembalikan!'
  }
}

const dataRombel = ref([])
const dataMapel = ref([])
const dataCp = ref([])
const dataKd = ref([])

const addNewData = () => {
  getAksi.value = 'add'
  isDialogVisible.value = true
  dialogTitle.value = 'Tambah Data Tujuan Pembelajaran'
}

const confirmTpDialog = async () => {
  await $api('/referensi/tujuan-pembelajaran/delete', {
    method: 'POST',
    body: form.value,
    onResponse({ response }) {
      let getData = response._data
      isDialogVisible.value = false
      isNotifVisible.value = true
      notif.value = getData
    },
  })
}

const confirmDelete = async val => {
  if (val) {
    await $api('/referensi/tujuan-pembelajaran/cek-tp', {
      method: 'POST',
      body: {
        tp_id: form.value.tp_id,
      },
      onResponse({ response }) {
        let getData = response._data
        isCekTpDialogVisible.value = true
        tpNilai.value = getData.nilai_tp
        nilaiTp.value = getData.tp_nilai
        tpMapel.value = getData.tp_mapel
        tpPkl.value = getData.tp_pkl
      },
    })
  }
}

const closeLoading = ref(false)

const confirmClose = async () => {
  closeLoading.value = true
  await fetchData()
}

const pembelajaranId = ref()

const postData = async () => {
  const aksiForm = { aksi: getAksi.value }
  const mergedForm = { ...aksiForm, ...defaultForm, ...form.value }
  const dataForm = new FormData()

  dataForm.append('aksi', mergedForm.aksi)
  dataForm.append('guru_id', mergedForm.guru_id)
  dataForm.append('sekolah_id', mergedForm.sekolah_id)
  dataForm.append('semester_id', mergedForm.semester_id)
  dataForm.append('user_id', mergedForm.user_id)
  dataForm.append('cp_id', (mergedForm.cp_id) ? mergedForm.cp_id : '')
  dataForm.append('kompetensi_dasar_id', (mergedForm.kompetensi_dasar_id) ? mergedForm.kompetensi_dasar_id : '')
  dataForm.append('deskripsi', (mergedForm.deskripsi) ? mergedForm.deskripsi : '')
  dataForm.append('mata_pelajaran_id', (mergedForm.mata_pelajaran_id) ? mergedForm.mata_pelajaran_id : '')
  dataForm.append('pembelajaran_id', pembelajaranId.value)

  //dataForm.append('rombongan_belajar_id', mergedForm.rombongan_belajar_id);
  for (var i = 0; i < mergedForm.rombongan_belajar_id.length; i++) {
    dataForm.append('rombongan_belajar_id[]', mergedForm.rombongan_belajar_id[i])
  }
  dataForm.append('template_excel', (mergedForm.template_excel) ? mergedForm.template_excel : '')
  dataForm.append('tingkat', (mergedForm.tingkat) ? mergedForm.tingkat : '')
  dataForm.append('tp_id', (mergedForm.tp_id) ? mergedForm.tp_id : '')
  await $api('/referensi/tujuan-pembelajaran/save', {
    method: 'POST',
    body: dataForm,
    onResponse({ response }) {
      let getData = response._data
      if (getData?.errors) {
        // gagal validasi: pesan di bawah kolom + modal berisi penyebabnya
        errors.value = getData.errors
        notif.value = {
          color: 'error',
          title: 'Gagal!',
          text: Object.values(getData.errors).flat().filter(Boolean).join(' '),
        }
        isNotifVisible.value = true
      } else if (!response.ok) {
        // error server: jangan tampilkan modal kosong
        notif.value = {
          color: 'error',
          title: getData?.title ?? 'Gagal!',
          text: getData?.text ?? `Terjadi kesalahan di server (kode ${response.status}). ${getData?.message ?? ''} Silakan coba lagi atau hubungi admin.`,
        }
        errors.value = { server: notif.value.text }
        isNotifVisible.value = true
      } else {
        getData = { ...getData, color: getData.color ?? (getData.icon === 'success' ? 'success' : getData.icon) }
        pembelajaranId.value = null
        showUpload.value = false
        showCp.value = false
        showKd.value = false
        isDialogVisible.value = false
        isNotifVisible.value = true
        notif.value = getData
        form.value = {
          tp_id: null,
          tingkat: null,
          rombongan_belajar_id: [],
          mata_pelajaran_id: null,
          cp_id: null,
          kompetensi_dasar_id: null,
          template_excel: null,
          deskripsi: null,
          merdeka: false,
        }
        errors.value = {
          tingkat: null,
          rombongan_belajar_id: null,
          mata_pelajaran_id: null,
          cp_id: null,
          kompetensi_dasar_id: null,
          template_excel: null,
          deskripsi: null,
        }
      }
    },
  }).catch(() => {}) // respons gagal sudah ditampilkan di onResponse; cegah unhandled rejection
}

const saveData = async val => {
  if (val) {
    await postData()
  } else {
    form.value = {
      tp_id: null,
      tingkat: null,
      rombongan_belajar_id: [],
      mata_pelajaran_id: null,
      pembelajaran_id: null,
      cp_id: null,
      kompetensi_dasar_id: null,
      template_excel: null,
      deskripsi: null,
      merdeka: false,
    }
    errors.value = {
      tingkat: null,
      rombongan_belajar_id: null,
      mata_pelajaran_id: null,
      pembelajaran_id: null,
      cp_id: null,
      kompetensi_dasar_id: null,
      template_excel: null,
      deskripsi: null,
    }
  }
}

const changeFormTingkat = async val => {
  showUpload.value = false
  dataRombel.value = []
  form.value.rombongan_belajar_id = undefined
  showCp.value = false
  showKd.value = false
  dataCp.value = []
  dataKd.value = []
  form.value.cp_id = undefined
  form.value.kompetensi_dasar_id = undefined
  form.value.mata_pelajaran_id = undefined
  form.value.pembelajaran_id = undefined
  dataMapel.value = []
  if (val) {
    loadingRombel.value = true

    const newForm = { data: 'rombel', mapping: 1 }
    const mergedForm = { ...newForm, ...defaultForm, ...form.value }

    await $api('/referensi/get-data', {
      method: 'POST',
      body: mergedForm,
      onResponse({ response }) {
        let getData = response._data
        dataRombel.value = getData
        loadingRombel.value = false
      },
    })
  }
}

const changeFormRombel = async val => {
  showUpload.value = false
  showCp.value = false
  showKd.value = false
  dataCp.value = []
  dataKd.value = []
  form.value.cp_id = undefined
  form.value.kompetensi_dasar_id = undefined
  form.value.mata_pelajaran_id = undefined
  form.value.pembelajaran_id = undefined
  dataMapel.value = []
  if (val) {
    loadingMapel.value = true

    const newForm = { data: 'mapel' }
    const mergedForm = { ...newForm, ...defaultForm, ...form.value }

    await $api('/referensi/get-data', {
      method: 'POST',
      body: mergedForm,
      onResponse({ response }) {
        let getData = response._data
        dataMapel.value = getData.mapel
        form.value.merdeka = getData.merdeka
        loadingMapel.value = false
      },
    })
  }
}

const changeFormMapel = async val => {
  showUpload.value = false
  showCp.value = false
  showKd.value = false
  dataCp.value = []
  dataKd.value = []
  form.value.cp_id = undefined
  form.value.kompetensi_dasar_id = undefined
  if (val) {
    loadingCp.value = true
    loadingKd.value = true

    const newForm = { data: 'cp_kd' }
    const mergedForm = { ...newForm, ...defaultForm, ...form.value }

    await $api('/referensi/get-data', {
      method: 'POST',
      body: mergedForm,
      onResponse({ response }) {
        let getData = response._data
        dataCp.value = getData.cp
        dataKd.value = getData.kd
        pembelajaranId.value = getData.pembelajaran_id
        form.value.mata_pelajaran_id = getData.mata_pelajaran_id
        if(form.value.merdeka){
          showCp.value = true
        } else {
          showKd.value = true
        }
        loadingKd.value = false
        loadingCp.value = false
      },
    })
  }
}

const changeCp = () => {
  showUpload.value = true
  linkTemplateTp.value = fileUrl('/downloads/template-tp/' + form.value.cp_id + '/' + form.value.rombongan_belajar_id + '/' + pembelajaranId.value)
}

const changeKd = () => {
  showUpload.value = true
  linkTemplateTp.value = fileUrl('/downloads/template-tp/' + form.value.kompetensi_dasar_id + '/' + form.value.rombongan_belajar_id + '/' + pembelajaranId.value)
}

const getRombel = tp_mapel => {
  let rombel = tp_mapel.map(x => x.rombongan_belajar.nama)//.join(", ");
  let uniqueChars = [...new Set(rombel)]
  
  return uniqueChars.join(", ")
}
</script>

<template>
  <section>
    <VCard class="mb-6">
      <VCardItem class="pb-4">
        <VCardTitle>Referensi Tujuan Pembelajaran</VCardTitle>
      </VCardItem>
      <VDivider />
      <VCardText>
        <VRow>
          <VCol
            cols="12"
            sm="4"
          >
            <AppSelect
              v-model="filter.tingkat"
              placeholder="== Filter Tingkat =="
              :items="tingkatKelas"
              clearable
              clear-icon="tabler-x"
              @update:model-value="changeTingkat"
            />
          </VCol>
          <VCol
            cols="12"
            sm="4"
          >
            <AppSelect
              v-model="filter.rombongan_belajar_id"
              placeholder="== Filter Rombel == "
              :items="data_rombel"
              clearable
              clear-icon="tabler-x"
              item-value="rombongan_belajar_id"
              item-title="nama"
              :loading="loadingRombel"
              :disabled="loadingRombel"
              @update:model-value="changeRombel"
            />
          </VCol>
          <VCol
            cols="12"
            sm="4"
          >
            <AppSelect
              v-model="filter.mata_pelajaran_id"
              placeholder="== Filter Mapel =="
              :items="data_mapel"
              clearable
              clear-icon="tabler-x"
              item-value="mata_pelajaran_id"
              item-title="nama_mata_pelajaran"
              :loading="loadingMapel"
              :disabled="loadingMapel"
              @update:model-value="changeMapel"
            />
          </VCol>
        </VRow>
      </VCardText>
      <TableFilterBar
        v-model:items-per-page="options.itemsPerPage"
        v-model:search-query="options.searchQuery"
      >
        <VBtn
          prepend-icon="tabler-plus"
          @click="addNewData"
        >
          Tambah Data
        </VBtn>
      </TableFilterBar>

      <VDivider />

      <VDataTableServer
        :items="items"
        :server-items-length="total"
        :headers="headers"
        :options="options"
        :loading="loadingTable"
        @update:sort-by="updateSortBy"
      >
        <template #item.mata_pelajaran_id="{ item }">
          <template v-if="item.cp">
            {{ item.cp.mata_pelajaran.nama }}
          </template>
          <template v-else>
            {{ item.kd.mata_pelajaran.nama }}
          </template>
        </template>
        <template #item.rombel="{ item }">
          {{ getRombel(item.tp_mapel) }}
        </template>
        <template #item.kd_cp="{ item }">
          <template v-if="item.cp">
            {{ item.cp.elemen }}
          </template>
          <template v-else>
            {{ item.kd.kompetensi_dasar }}
          </template>
        </template>
        <template #item.kelas="{ item }">
          <template v-if="item.cp">
            {{ item.cp.fase }}
          </template>
          <template v-else>
            <span v-if="item.kelas_10">10</span>
            <span v-if="item.kelas_11">&nbsp;11</span>
            <span v-if="item.kelas_12">&nbsp;12</span>
            <span v-if="item.kelas_13">&nbsp;13</span>
          </template>
        </template>
        <template #item.status="{ item }">
          <VChip
            v-if="item.aktif"
            size="x-small"
            color="success"
            variant="elevated"
          >
            Aktif
          </VChip>
          <VChip
            v-else
            size="x-small"
            color="error"
            variant="elevated"
          >
            Non Aktif
          </VChip>
        </template>
        <template #item.actions="{ item }">
          <IconBtn
            aria-label="Petakan rombongan belajar"
            @click="aksi('mapping', item)"
          >
            <VTooltip
              activator="parent"
              location="top"
            >
              Mapping Rombel
            </VTooltip>
            <VIcon icon="tabler-copy" />
          </IconBtn>
          <VBtn
            icon
            variant="text"
            color="on-surface"
            aria-label="Aksi tujuan pembelajaran lainnya"
          >
            <VIcon icon="tabler-dots-vertical" />
            <VMenu activator="parent">
              <VList>
                <VListItem @click="aksi('edit', item)">
                  <template #prepend>
                    <VIcon icon="tabler-pencil" />
                  </template>
                  <VListItemTitle>Ubah Data</VListItemTitle>
                </VListItem>
                <VListItem @click="aksi('hapus', item)">
                  <template #prepend>
                    <VIcon icon="tabler-trash" />
                  </template>
                  <VListItemTitle>Hapus Data</VListItemTitle>
                </VListItem>
              </VList>
            </VMenu>
          </VBtn>
        </template>
        <template #bottom>
          <TablePagination
            v-model:page="options.page"
            :items-per-page="options.itemsPerPage"
            :total-items="total"
          />
        </template>
      </VDataTableServer>
    </VCard>
    <DefaultDialog
      v-model:is-dialog-visible="isDialogVisible"
      :dialog-title="dialogTitle"
      :on-decision="saveData"
    >
      <template #content>
        <VRow>
          <template v-if="getAksi == 'edit'">
            <VCol
              v-if="form.cp_id || dataCp.length"
              cols="12"
            >
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label
                    class="v-label text-body-2 text-high-emphasis"
                    for="cp_id"
                  >Capaian Pembelajaran (CP)</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <AppSelect
                    v-model="form.cp_id"
                    placeholder="== Pilih Capaian Pembelajaran (CP) =="
                    :items="dataCp"
                    clearable
                    clear-icon="tabler-x"
                    item-value="cp_id"
                    item-title="deskripsi"
                    :error-messages="errors.cp_id"
                  />
                </VCol>
              </VRow>
            </VCol>
            <VCol
              v-if="form.kompetensi_dasar_id || dataKd.length"
              cols="12"
            >
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label
                    class="v-label text-body-2 text-high-emphasis"
                    for="kompetensi_dasar_id"
                  >Kompetensi Dasar (KD)</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <AppSelect
                    v-model="form.kompetensi_dasar_id"
                    placeholder="== Pilih Kompetensi Dasar (KD) =="
                    :items="dataKd"
                    clearable
                    clear-icon="tabler-x"
                    item-value="kompetensi_dasar_id"
                    item-title="kompetensi_dasar"
                    :error-messages="errors.kompetensi_dasar_id"
                  />
                </VCol>
              </VRow>
            </VCol>
            <VCol cols="12">
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label
                    class="v-label text-body-2 text-high-emphasis"
                    for="deskripsi"
                  >Deskripsi</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <AppTextarea
                    v-model="form.deskripsi"
                    placeholder="Deskripsi Tujuan Pembelajaran"
                    auto-grow
                    :error-messages="errors.deskripsi"
                  />
                </VCol>
              </VRow>
            </VCol>
          </template>
          <template v-else>
            <VCol cols="12">
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label
                    class="v-label text-body-2 text-high-emphasis"
                    for="tingkat"
                  >Tingkat Kelas</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <AppSelect
                    v-model="form.tingkat"
                    placeholder="== Pilih Tingkat kelas =="
                    :items="tingkatKelas"
                    clearable
                    clear-icon="tabler-x"
                    :error-messages="errors.tingkat"
                    @update:model-value="changeFormTingkat"
                  />
                </VCol>
              </VRow>
            </VCol>
            <template v-if="getAksi == 'add'">
              <VCol cols="12">
                <VRow no-gutters>
                  <VCol
                    cols="12"
                    md="3"
                    class="d-flex align-items-center"
                  >
                    <label
                      class="v-label text-body-2 text-high-emphasis"
                      for="rombongan_belajar_id"
                    >Rombongan
                      Belajar</label>
                  </VCol>
                  <VCol
                    cols="12"
                    md="9"
                  >
                    <AppSelect
                      v-model="form.rombongan_belajar_id"
                      placeholder="== Pilih Rombongan Belajar == "
                      :items="dataRombel"
                      clearable
                      clear-icon="tabler-x"
                      item-value="rombongan_belajar_id"
                      item-title="nama"
                      :loading="loadingRombel"
                      :disabled="loadingRombel"
                      :error-messages="errors.rombongan_belajar_id"
                      @update:model-value="changeFormRombel"
                    />
                  </VCol>
                </VRow>
              </VCol>
              <VCol cols="12">
                <VRow no-gutters>
                  <VCol
                    cols="12"
                    md="3"
                    class="d-flex align-items-center"
                  >
                    <label
                      class="v-label text-body-2 text-high-emphasis"
                      for="mata_pelajaran_id"
                    >Mata Pelajaran</label>
                  </VCol>
                  <VCol
                    cols="12"
                    md="9"
                  >
                    <AppSelect
                      v-model="form.pembelajaran_id"
                      placeholder="== Pilih Mata Pelajaran =="
                      :items="dataMapel"
                      clearable
                      clear-icon="tabler-x"
                      item-value="pembelajaran_id"
                      item-title="nama_mata_pelajaran"
                      :loading="loadingMapel"
                      :disabled="loadingMapel"
                      :error-messages="errors.pembelajaran_id"
                      @update:model-value="changeFormMapel"
                    />
                  </VCol>
                </VRow>
              </VCol>
              <VCol
                v-if="showCp && dataCp.length"
                cols="12"
              >
                <VRow no-gutters>
                  <VCol
                    cols="12"
                    md="3"
                    class="d-flex align-items-center"
                  >
                    <label
                      class="v-label text-body-2 text-high-emphasis"
                      for="cp_id"
                    >Capaian Pembelajaran (CP)</label>
                  </VCol>
                  <VCol
                    cols="12"
                    md="9"
                  >
                    <AppSelect
                      v-model="form.cp_id"
                      placeholder="== Pilih Capaian Pembelajaran (CP) =="
                      :items="dataCp"
                      clearable
                      clear-icon="tabler-x"
                      item-value="cp_id"
                      item-title="deskripsi"
                      :loading="loadingCp"
                      :disabled="loadingCp"
                      :error-messages="errors.cp_id"
                      @update:model-value="changeCp"
                    />
                  </VCol>
                </VRow>
              </VCol>
              <VCol
                v-if="showKd && dataKd.length"
                cols="12"
              >
                <VRow no-gutters>
                  <VCol
                    cols="12"
                    md="3"
                    class="d-flex align-items-center"
                  >
                    <label
                      class="v-label text-body-2 text-high-emphasis"
                      for="kompetensi_dasar_id"
                    >Kompetensi Dasar
                      (KD)</label>
                  </VCol>
                  <VCol
                    cols="12"
                    md="9"
                  >
                    <AppSelect
                      v-model="form.kompetensi_dasar_id"
                      placeholder="== Pilih Kompetensi Dasar (KD) =="
                      :items="dataKd"
                      clearable
                      clear-icon="tabler-x"
                      item-value="kompetensi_dasar_id"
                      item-title="kompetensi_dasar"
                      :loading="loadingKd"
                      :disabled="loadingKd"
                      :error-messages="errors.kompetensi_dasar_id"
                      @update:model-value="changeKd"
                    />
                  </VCol>
                </VRow>
              </VCol>
              <VCol
                v-if="showUpload"
                cols="12"
              >
                <VRow no-gutters>
                  <VCol
                    cols="12"
                    md="3"
                    class="d-flex align-items-center"
                  >
                    <label
                      class="v-label text-body-2 text-high-emphasis"
                      for="template_excel"
                    >Template Excel</label>
                  </VCol>
                  <VCol
                    cols="12"
                    md="9"
                  >
                    <VRow no-gutters>
                      <VCol
                        cols="12"
                        md="6"
                      >
                        <VFileInput
                          id="template_excel"
                          v-model="form.template_excel"
                          :error-messages="errors.template_excel"
                          accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                          label="Unggah Template Excel"
                        />
                      </VCol>
                      <VCol
                        cols="12"
                        md="6"
                        class="pt-2 pt-md-0 ps-md-3"
                      >
                        <VBtn
                          prepend-icon="tabler-download"
                          variant="outlined"
                          color="on-surface"
                          :href="linkTemplateTp"
                          target="_blank"
                          rel="noopener noreferrer"
                        >
                          Unduh Template TP
                        </VBtn>
                      </VCol>
                    </VRow>
                  </VCol>
                </VRow>
              </VCol>
            </template>
            <template v-else>
              <VCol cols="12">
                <VRow no-gutters>
                  <VCol
                    cols="12"
                    md="3"
                    class="d-flex align-items-center"
                  >
                    <label
                      class="v-label text-body-2 text-high-emphasis"
                      for="rombongan_belajar_id"
                    >Rombongan
                      Belajar</label>
                  </VCol>
                  <VCol
                    cols="12"
                    md="9"
                  >
                    <AppSelect
                      v-model="form.rombongan_belajar_id"
                      placeholder="== Pilih Rombongan Belajar == "
                      :items="dataRombel"
                      chips
                      multiple
                      closable-chips
                      item-value="rombongan_belajar_id"
                      item-title="nama"
                      :loading="loadingRombel"
                      :disabled="loadingRombel"
                      :error-messages="errors.rombongan_belajar_id"
                    />
                  </VCol>
                </VRow>
              </VCol>
            </template>
          </template>
          <VCol
            v-if="showCp && !dataCp.length"
            cols="12"
          >
            <VAlert
              type="error"
              title="Capaian Pembelajaran belum tersedia!"
              variant="tonal"
              class="mb-6"
            >
              <template #text>
                Silahkan tambah Referensi Capaian Pembelajaran terlebih dahulu <RouterLink :to="{ name: 'referensi-capaian-pembelajaran' }">
                  disini
                </RouterLink>
              </template>
            </VAlert>
          </VCol>
          <VCol
            v-if="showKd && !dataKd.length"
            cols="12"
          >
            <VAlert
              type="error"
              title="Kompetensi Dasar belum tersedia!"
              variant="tonal"
              class="mb-6"
            >
              <template #text>
                Silahkan tambah Referensi Kompetensi Dasar terlebih dahulu <RouterLink :to="{ name: 'referensi-capaian-pembelajaran' }">
                  disini
                </RouterLink>
              </template>
            </VAlert>
          </VCol>
        </VRow>
      </template>
    </DefaultDialog>
    <ConfirmDialog
      v-model:is-dialog-visible="isConfirmDialogVisible"
      v-model:is-notif-visible="isNotifVisible"
      v-model:close-loading="closeLoading"
      confirmation-question="Apakah Anda yakin?"
      :confirmation-text="confirmationText"
      :confirm-color="notif.color"
      :confirm-title="notif.title"
      :confirm-msg="notif.text"
      @confirm="confirmDelete"
      @close="confirmClose"
    />
    <CekTpDialog
      v-model:is-dialog-visible="isCekTpDialogVisible"
      v-model:nilai-tp="nilaiTp"
      v-model:tp-nilai="tpNilai"
      v-model:tp-mapel="tpMapel"
      v-model:tp-pkl="tpPkl"
      @delete="confirmTpDialog"
      @close="confirmClose"
    />
  </section>
</template>

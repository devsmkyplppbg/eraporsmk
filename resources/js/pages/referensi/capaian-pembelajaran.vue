<script setup>
import { unikMapel } from '@/utils/mapel'

definePage({
  meta: {
    action: 'read',
    subject: 'Guru',
    title: 'Ref. Capaian Pembelajaran',
  },
})

const options = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  pembelajaran_id: null,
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
    key: 'fase',
    title: 'fase',
    align: 'center',
  },
  {
    key: 'elemen',
    title: 'elemen',
    align: 'center',
    sortable: false,
  },
  {
    key: 'deskripsi',
    title: 'Deskripsi',
  },
  {
    key: 'tp_count',
    title: 'jml tp',
    align: 'center',
    sortable: false,
  },
  {
    key: 'status',
    title: 'Status',
    sortable: false,
    align: 'center',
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
    const response = await useApi(createUrl('/referensi/capaian-pembelajaran', {
      query: {
        user_id: $user.user_id,
        guru_id: $user.guru_id,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
        periode_aktif: $semester.nama,
        tingkat: options.value.tingkat,
        rombongan_belajar_id: options.value.rombongan_belajar_id,
        pembelajaran_id: options.value.pembelajaran_id,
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

const filter = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  pembelajaran_id: null,
})

const loadingRombel = ref(false)
const loadingMapel = ref(false)

const changeTingkat = async val => {
  loadingRombel.value = true
  data_rombel.value = []
  data_mapel.value = []
  filter.value.rombongan_belajar_id = null
  filter.value.pembelajaran_id = null
  options.value.tingkat = val
  if (val) {
    await $api('/referensi/get-data', {
      method: 'POST',
      body: {
        data: 'rombel',
        add_cp: 1,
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
  filter.value.pembelajaran_id = null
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
        data_mapel.value = unikMapel(getData.mapel)
      },
    })
  } else {
    loadingMapel.value = false
  }
}

const changeMapel = async val => {
  options.value.pembelajaran_id = val
}

const defaultForm = {
  semester_id: $semester.semester_id,
  user_id: $user.user_id,
  guru_id: $user.guru_id,
  sekolah_id: $user.sekolah_id,
}

const form = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  mata_pelajaran_id: null,
  elemen: null,
  capaian_pembelajaran: null,
  items: [{ elemen: null, capaian_pembelajaran: null }],
})

const errors = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  mata_pelajaran_id: null,
  elemen: null,
  capaian_pembelajaran: null,
})

const dataRombel = ref([])
const dataMapel = ref([])
const isDialogVisible = ref(false)
const dialogTitle = ref('Tambah Data Capaian Pembelajaran')
const isEdit = ref(false)

const resetErrors = () => {
  errors.value = {
    tingkat: null,
    rombongan_belajar_id: null,
    mata_pelajaran_id: null,
    elemen: null,
    capaian_pembelajaran: null,
  }
}

const resetItems = () => {
  form.value.items = [{ elemen: null, capaian_pembelajaran: null }]
}

const addItem = () => {
  // baris baru mewarisi elemen baris terakhir, kasus paling sering: satu elemen banyak CP
  const last = form.value.items[form.value.items.length - 1]

  form.value.items.push({ elemen: last?.elemen ?? null, capaian_pembelajaran: null })
}

const removeItem = index => {
  if (form.value.items.length > 1) form.value.items.splice(index, 1)
}

const addNewData = () => {
  isEdit.value = false
  dialogTitle.value = 'Tambah Data Capaian Pembelajaran'
  resetItems()
  resetErrors()
  isDialogVisible.value = true
}

const editData = async item => {
  isEdit.value = true
  dialogTitle.value = 'Ubah Data Capaian Pembelajaran'

  const preRombel = item.pembelajaran?.rombongan_belajar_id ?? null

  form.value = {
    tingkat: item.fase === 'E' ? 10 : 11,
    rombongan_belajar_id: null,
    mata_pelajaran_id: item.mata_pelajaran_id,
    elemen: item.elemen,
    capaian_pembelajaran: item.deskripsi,
    items: form.value.items,
  }
  getItem.value = { cp_id: item.cp_id }
  isDialogVisible.value = true

  // isi dropdown rombel & mapel agar nilai terpilih tampil nama, bukan kode.
  // rombel dikosongkan dulu agar fetch daftar tidak difilter ke rombel preselect yang belum pasti valid
  if (form.value.tingkat) {
    await changeFormTingkat(form.value.tingkat)

    // preselect rombel hanya bila masih ada di daftar
    if (preRombel && dataRombel.value.some(x => x.rombongan_belajar_id === preRombel)) {
      form.value.rombongan_belajar_id = preRombel
      await changeFormRombel(preRombel)
    }

    // sama untuk mapel
    if (form.value.mata_pelajaran_id && !dataMapel.value.some(x => x.mata_pelajaran_id === form.value.mata_pelajaran_id)) {
      form.value.mata_pelajaran_id = null
    }
  }
}

const isConfirmDialogVisible = ref(false)
const isNotifVisible = ref(false)

const notif = ref({
  color: null,
  title: null,
  text: null,
})

const confirmationText = ref()
const getItem = ref({})

const changeStatus = async (cp_id, aktif) => {
  getItem.value = { cp_id: cp_id, aktif: aktif }
  isConfirmDialogVisible.value = true
  confirmationText.value = (aktif) ? 'Tindakan ini akan menonaktifkan data Capaian Pembelajaran!' : 'Tindakan ini akan mengaktifkan data Capaian Pembelajaran!'
}

const confirmDelete = async val => {
  if (val) {
    await $api('/referensi/capaian-pembelajaran/update', {
      method: 'POST',
      body: getItem.value,
      onResponse({ response }) {
        let getData = response._data
        getItem.value = null
        isDialogVisible.value = false
        isNotifVisible.value = true
        notif.value = getData
      },
    })
  }
}

const confirmClose = async () => {
  await fetchData()
}

const postData = async () => {
  const mergedForm = { ...defaultForm, ...form.value }

  if (isEdit.value) {
    await $api('/referensi/capaian-pembelajaran/update', {
      method: 'POST',
      body: { ...getItem.value, ...mergedForm },
      onResponse({ response }) {
        const getData = response._data
        if (getData.errors) {
          errors.value = getData.errors
        } else {
          isDialogVisible.value = false
          isNotifVisible.value = true
          notif.value = getData
        }
      },
    })
    
    return
  }

  // buang baris yang kosong sepenuhnya supaya baris kosong di bawah tidak menahan submit
  const items = form.value.items.filter(x => x.elemen || x.capaian_pembelajaran)

  await $api('/referensi/capaian-pembelajaran/save', {
    method: 'POST',
    body: { ...mergedForm, items: items },
    onResponse({ response }) {
      let getData = response._data
      if (getData.errors) {
        errors.value = getData.errors
      } else {
        isDialogVisible.value = false
        isNotifVisible.value = true
        notif.value = getData
        form.value = {
          tingkat: null,
          rombongan_belajar_id: null,
          mata_pelajaran_id: null,
          elemen: null,
          capaian_pembelajaran: null,
          items: [{ elemen: null, capaian_pembelajaran: null }],
        }
        resetErrors()
      }
    },
  })
}

const saveData = async val => {
  if (val) {
    await postData()
  }
}

const changeFormTingkat = async val => {
  if (val) {
    loadingRombel.value = true

    // tingkat ganti: pilihan rombel/mapel lama tidak berlagu, jangan ikut menyaring daftar baru
    form.value.rombongan_belajar_id = null
    dataMapel.value = []

    const newForm = { data: 'rombel', add_cp: 1 }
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
  if (val) {
    loadingMapel.value = true

    const newForm = { data: 'mapel', rombongan_belajar_id: val }
    const mergedForm = { ...newForm, ...defaultForm, ...form.value }

    await $api('/referensi/get-data', {
      method: 'POST',
      body: mergedForm,
      onResponse({ response }) {
        let getData = response._data
        dataMapel.value = unikMapel(getData.mapel)

        loadingMapel.value = false
      },
    })
  }
}
</script>

<template>
  <div>
    <VCard class="mb-6">
      <VCardItem class="pb-4">
        <VCardTitle>Referensi Capaian Pembelajaran</VCardTitle>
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
              v-model="filter.pembelajaran_id"
              placeholder="== Filter Mapel =="
              :items="data_mapel"
              clearable
              clear-icon="tabler-x"
              item-value="pembelajaran_id"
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
          {{ item.mata_pelajaran.nama }}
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
          <VBtn
            icon
            variant="text"
            color="on-surface"
            aria-label="Ubah data capaian pembelajaran"
            @click="editData(item)"
          >
            <VIcon icon="tabler-pencil" />
            <VTooltip
              location="top"
              activator="parent"
              transition="scale-transition"
            >
              <span>Ubah Data</span>
            </VTooltip>
          </VBtn>
          <VBtn
            icon
            variant="text"
            :color="item.aktif ? 'error' : 'on-surface'"
            :aria-label="item.aktif ? 'Nonaktifkan capaian pembelajaran' : 'Aktifkan capaian pembelajaran'"
            @click="changeStatus(item.cp_id, item.aktif)"
          >
            <VIcon :icon="item.aktif ? 'tabler-x' : 'tabler-check'" />
            <VTooltip
              location="top"
              activator="parent"
              transition="scale-transition"
            >
              <span v-if="item.aktif">Non Aktifkan</span>
              <span v-else>Aktifkan</span>
            </VTooltip>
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
          <VCol cols="12">
            <VRow no-gutters>
              <VCol
                cols="12"
                md="3"
                class="d-flex align-items-center"
              >
                <label
                  class="v-label text-body-2 text-high-emphasis"
                  for="semester_id"
                >Tahun Pelajaran</label>
              </VCol>
              <VCol
                cols="12"
                md="9"
              >
                <AppTextField
                  id="semester_id"
                  :value="$semester.nama"
                  disabled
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
                  v-model="form.mata_pelajaran_id"
                  placeholder="== Pilih Mata Pelajaran =="
                  :items="dataMapel"
                  clearable
                  clear-icon="tabler-x"
                  item-value="mata_pelajaran_id"
                  item-title="nama_mata_pelajaran"
                  :loading="loadingMapel"
                  :disabled="loadingMapel"
                  :error-messages="errors.mata_pelajaran_id"
                />
              </VCol>
            </VRow>
          </VCol>
          <template v-if="isEdit">
            <VCol cols="12">
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label
                    class="v-label text-body-2 text-high-emphasis"
                    for="elemen"
                  >Elemen</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <AppTextField
                    id="elemen"
                    v-model="form.elemen"
                    placeholder="Elemen"
                    persistent-placeholder
                    :error-messages="errors.elemen"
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
                    for="capaian_pembelajaran"
                  >Deskripsi Capaian
                    Pembelajaran</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <AppTextarea
                    v-model="form.capaian_pembelajaran"
                    placeholder="Deskripsi Capaian Pembelajaran"
                    auto-grow
                    :error-messages="errors.capaian_pembelajaran"
                  />
                </VCol>
              </VRow>
            </VCol>
          </template>
          <template v-else>
            <VCol
              v-if="errors.elemen || errors.capaian_pembelajaran"
              cols="12"
            >
              <VAlert
                type="error"
                variant="tonal"
                density="comfortable"
              >
                <div
                  v-for="(pesan, i) in [].concat(errors.elemen || [], errors.capaian_pembelajaran || [])"
                  :key="i"
                >
                  {{ pesan }}
                </div>
              </VAlert>
            </VCol>
            <VCol
              v-for="(item, index) in form.items"
              :key="index"
              cols="12"
            >
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label class="v-label text-body-2 text-high-emphasis">
                    CP {{ index + 1 }}
                  </label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <VRow>
                    <VCol
                      cols="12"
                      sm="4"
                    >
                      <AppTextField
                        v-model="item.elemen"
                        placeholder="Elemen"
                        persistent-placeholder
                      />
                    </VCol>
                    <VCol
                      cols="12"
                      sm="7"
                    >
                      <AppTextarea
                        v-model="item.capaian_pembelajaran"
                        placeholder="Deskripsi Capaian Pembelajaran"
                        auto-grow
                        rows="1"
                      />
                    </VCol>
                    <VCol
                      cols="12"
                      sm="1"
                      class="d-flex align-items-center"
                    >
                      <VBtn
                        icon="tabler-trash"
                        variant="text"
                        color="error"
                        density="comfortable"
                        :disabled="form.items.length === 1"
                        aria-label="Hapus baris capaian pembelajaran"
                        @click="removeItem(index)"
                      />
                    </VCol>
                  </VRow>
                </VCol>
              </VRow>
            </VCol>
            <VCol
              cols="12"
              class="pt-0"
            >
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                />
                <VCol
                  cols="12"
                  md="9"
                >
                  <VBtn
                    prepend-icon="tabler-plus"
                    variant="tonal"
                    size="small"
                    @click="addItem"
                  >
                    Tambah CP
                  </VBtn>
                </VCol>
              </VRow>
            </VCol>
          </template>
        </VRow>
      </template>
    </DefaultDialog>
    <ConfirmDialog
      v-model:is-dialog-visible="isConfirmDialogVisible"
      v-model:is-notif-visible="isNotifVisible"
      confirmation-question="Apakah Anda yakin?"
      :confirmation-text="confirmationText"
      :confirm-color="notif.color"
      :confirm-title="notif.title"
      :confirm-msg="notif.text"
      @confirm="confirmDelete"
      @close="confirmClose"
    />
  </div>
</template>

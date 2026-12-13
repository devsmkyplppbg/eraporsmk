<script setup>
const props = defineProps({
  isTabActive: {
    type: String,
    required: true,
  },
})

const headers = [
  {
    title: 'Mata Pelajaran',
    key: 'nm_mata_evaluasi',
    sortable: true,
  },
  {
    title: 'Guru Mapel',
    key: 'guru',
    sortable: false,
  },
  {
    title: 'Nomor Urut',
    key: 'no_urut',
    align: 'center',
    sortable: false,
  },
  {
    title: 'status',
    key: 'status',
    align: 'center',
    sortable: false,
  },
]

const options = ref({
  page: 1,
  itemsPerPage: 10,
  searchQuery: '',
  selectedRole: null,
  sortby: 'mata_pelajaran_id',
  sortbydesc: 'ASC',
})

const loadingTable = ref(false)
const items = ref([])
const total = ref(0)

const updateSortBy = val => {
  options.value.sortby = val[0]?.key
  options.value.sortbydesc = val[0]?.order
}

const fetchData = async () => {
  loadingTable.value = true
  try {
    const response = await useApi(createUrl('/sinkronisasi/get-matev-rapor', {
      query: {
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
        q: options.value.searchQuery,
        page: options.value.page,
        per_page: options.value.itemsPerPage,
        sortby: options.value.sortby,
        sortbydesc: options.value.sortbydesc,
      },
    }))

    let getData = response.data.value
    items.value = getData.data.data
    total.value = getData.data.total
  } catch (error) {
    console.error(error)
  } finally {
    loadingTable.value = false
  }
}

onMounted(async () => {
  if (props.isTabActive == 'Mata Evaluasi Rapor') {
    await fetchData()
  }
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
watch(props, async () => {
  if (props.isTabActive == 'Mata Evaluasi Rapor') {
    await fetchData()
  }
})
</script>

<template>
  <div>
    <VCard>
      <TableFilterBar
        v-model:items-per-page="options.itemsPerPage"
        v-model:search-query="options.searchQuery"
      />
      <VDivider />
      <VDataTableServer
        v-model:page="options.page"
        :items-per-page="options.itemsPerPage"
        :items-per-page-options="[
          { value: 10, title: '10' },
          { value: 20, title: '20' },
          { value: 50, title: '50' },
          { value: 100, title: '100' },
        ]"
        :items="items"
        :server-items-length="total"
        :items-length="total"
        :headers="headers"
        items-per-page-text="Item"
        class="text-no-wrap"
        :options="options"
        :loading="loadingTable"
        @update:sort-by="updateSortBy"
      >
        <template #item.guru="{ item }">
          {{ item.pembelajaran.guru.nama_lengkap }}
        </template>
        <template #item.status="{ item }">
          <VChip
            v-if="item.status"
            size="small"
            color="success"
          >
            Terkirim
          </VChip>
          <VChip
            v-else
            size="small"
            color="error"
          >
            Belum Terkirim
          </VChip>
        </template>
      </VDataTableServer>
    </VCard>
  </div>
</template>

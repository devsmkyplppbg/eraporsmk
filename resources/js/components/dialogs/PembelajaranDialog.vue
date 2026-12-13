<script setup>
import { notifyUser } from '@/utils/notifyUser'

const props = defineProps({
  isDialogVisible: {
    type: Boolean,
    required: true,
  },
  isLoading: {
    type: Boolean,
    required: true,
  },
  dialogTitle: {
    type: String,
    required: true,
  },
  form: {
    type: Object,
    required: true,
  },
  listData: {
    type: Array,
    required: true,
  },
  listGuru: {
    type: Array,
    required: true,
  },
  listKelompok: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits([
  'update:isDialogVisible',
  'save',
  'refresh',
])

const updateModelValue = val => {
  emit('update:isDialogVisible', val)
}

const onSubmit = async () => {
  emit('save')
}

const loadings = ref([])

const hapus = async pembelajaran_id => {
  loadings.value[pembelajaran_id] = true
  await $api('/referensi/rombongan-belajar/hapus-pembelajaran', {
    method: 'POST',
    body: {
      pembelajaran_id: pembelajaran_id,
    },
    onResponse({ response }) {
      if (response.ok) emit('refresh')
    },
  }).catch(() => {
    notifyUser('error', 'Pembelajaran belum dihapus', 'Periksa koneksi Anda, lalu coba lagi.')
  }).finally(() => { loadings.value[pembelajaran_id] = false })
}
</script>

<template>
  <VDialog
    :model-value="props.isDialogVisible"
    fullscreen
    :scrim="false"
    transition="dialog-bottom-transition"
    @update:model-value="updateModelValue"
  >
    <VCard>
      <VToolbar
        color="surface"
        class="sticky-header"
      >
        <DialogCloseBtn @click="updateModelValue(false)" />
        <VToolbarTitle :title="dialogTitle">
          {{ dialogTitle }}
        </VToolbarTitle>
        <template #append>
          <VBtn
            type="button"
            color="primary"
            variant="flat"
            prepend-icon="tabler-device-floppy"
            :disabled="isLoading || !listData.length"
            @click="onSubmit"
          >
            Simpan
          </VBtn>
        </template>
      </VToolbar>
      <VTable class="permission-table mb-6">
        <thead>
          <tr>
            <th class="text-center">
              No
            </th>
            <th class="text-center">
              Mata Pelajaran
            </th>
            <th class="text-center">
              ID Mapel
            </th>
            <th class="text-center">
              Guru Mapel (Dapodik)
            </th>
            <th class="text-center">
              Guru Pengajar
            </th>
            <th class="text-center">
              Kelompok
            </th>
            <th class="text-center">
              Nomor Urut
            </th>
            <th class="text-center">
              Reset
            </th>
          </tr>
        </thead>
        <tbody>
          <template v-if="isLoading">
            <tr>
              <td
                class="text-center"
                colspan="8"
              >
                <VProgressCircular
                  :size="60"
                  indeterminate
                  color="error"
                  class="my-10"
                />
              </td>
            </tr>
          </template>
          <template v-else-if="listData.length">
            <tr
              v-for="(item, index) in listData"
              :key="item.pembelajaran_id"
              :class="{ 'bg-light-warning': item.induk_pembelajaran_id }"
            >
              <td class="text-center">
                {{ index + 1 }}
              </td>
              <td>
                <AppTextField
                  v-model="form.nama[item.pembelajaran_id]"
                  style="inline-size: 15.5rem;"
                />
              </td>
              <td>
                <AppTextField
                  v-model="item.mata_pelajaran_id"
                  style="inline-size: 7rem;"
                  disabled
                />
              </td>
              <td>{{ item.guru?.nama_lengkap || 'Tidak tercantum' }}</td>
              <td>
                <AppAutocomplete
                  v-model="form.guru_pengajar_id[item.pembelajaran_id]"
                  style="inline-size: 15.5rem;"
                  :items="listGuru"
                  placeholder="== Pilih Guru Pengajar =="
                  item-title="nama_lengkap"
                  item-value="guru_id"
                  clearable
                />
              </td>
              <td>
                <AppAutocomplete
                  v-model="form.kelompok_id[item.pembelajaran_id]"
                  :items="listKelompok"
                  placeholder="== Pilih Kelompok =="
                  item-title="nama_kelompok"
                  item-value="kelompok_id"
                  clearable
                />
              </td>
              <td class="text-center">
                <AppTextField
                  v-model="form.no_urut[item.pembelajaran_id]"
                  style="inline-size: 4rem;"
                />
              </td>
              <td class="text-center">
                <VBtn
                  v-if="item.kelompok_id && item.no_urut"
                  :loading="loadings[item.pembelajaran_id]"
                  :disabled="loadings[item.pembelajaran_id]"
                  color="error"
                  variant="text"
                  icon="tabler-trash"
                  aria-label="Hapus pembelajaran"
                  @click="hapus(item.pembelajaran_id)"
                />
              </td>
            </tr>
          </template>
          <template v-else>
            <tr>
              <td
                class="text-center"
                colspan="8"
              >
                Tidak ada untuk ditampilkan
              </td>
            </tr>
          </template>
        </tbody>
      </VTable>
    </VCard>
  </VDialog>
</template>

<style lang="scss">
.permission-table {
  td {
    border-block-end: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));
    padding-block: 0.5rem;

    &:not(:first-child) {
      padding-inline: 0.5rem;
    }

    .v-label {
      white-space: nowrap;
    }
  }
}
</style>

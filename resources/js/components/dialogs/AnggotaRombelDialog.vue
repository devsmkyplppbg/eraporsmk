<script setup>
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
  listData: {
    type: Array,
    required: true,
  },
  jenisRombel: {
    type: Number,
    default: 1,
  },

  // Anggota lintas kelas (Ekstrakurikuler, Prakerin) → kolom Rombel Asal walau jenisRombel tidak dikirim.
  rombelAsal: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits([
  'update:isDialogVisible',
  'refresh',
  'close',
])

const updateModelValue = val => {
  emit('update:isDialogVisible', val)
  emit('close')
}


// Kolom Rombel = rombel reguler siswa (TTL tidak ditampilkan). Non-reguler (Matpel Pilihan, Ekskul, Prakerin) berjudul "Rombel Asal".
const isReguler = computed(() => !props.rombelAsal && props.jenisRombel === 1)
const isConfirmDialogVisible = ref(false)
const isNotifVisible = ref(false)

const notif = ref({
  color: '',
  title: '',
  text: '',
})

const loadings = ref([])
const anggotaRombelId = ref()
const deleteData = ref()
const terpilih = ref([])
const idRombel = item => item.anggota_akt_pd ? null : item.anggota_rombel?.anggota_rombel_id
const idKeluar = item => item.anggota_akt_pd?.anggota_akt_pd_id ?? idRombel(item)
const bisaDicentang = computed(() => props.listData.map(idRombel).filter(Boolean))
const semuaTerpilih = computed(() => bisaDicentang.value.length > 0 && terpilih.value.length === bisaDicentang.value.length)
const sebagianTerpilih = computed(() => terpilih.value.length > 0 && !semuaTerpilih.value)

const pilihSemua = val => {
  terpilih.value = val ? [...bisaDicentang.value] : []
}

watch(() => props.listData, () => {
  terpilih.value = []
})

const pertanyaan = computed(() => Array.isArray(anggotaRombelId.value)
  ? `Keluarkan ${anggotaRombelId.value.length} siswa terpilih dari rombel ini?`
  : 'Apakah Anda yakin?')

const penjelasanKeluar = computed(() => deleteData.value === 'prakerin'
  ? 'Siswa dikeluarkan dari aktivitas prakerin ini saja (rombel reguler-nya tetap).'
  : 'Siswa hanya dikeluarkan dari rombel ini (rombel reguler-nya tetap). Nilai di rombel ini ikut tidak tampil.')

const hapus = async (anggota_rombel_id, data) => {
  anggotaRombelId.value = anggota_rombel_id
  deleteData.value = data
  isConfirmDialogVisible.value = true
}

const hapusAnggota = item => hapus(idKeluar(item), item.anggota_akt_pd ? 'prakerin' : 'rombel')

const hapusTerpilih = () => {
  if (!terpilih.value.length)
    return
  hapus([...terpilih.value], 'rombel')
}

const confirmDialog = async () => {
  const ids = Array.isArray(anggotaRombelId.value) ? anggotaRombelId.value : [anggotaRombelId.value]

  ids.forEach(id => loadings.value[id] = true)
  try {
    await $api('/referensi/rombongan-belajar/hapus-anggota-rombel', {
      method: 'POST',
      body: {
        anggota_rombel_id: anggotaRombelId.value,
        data: deleteData.value,
        semester_id: $semester.semester_id,
      },
      onResponse({ response }) {
        notif.value = response._data?.color ? response._data : {
          color: 'error',
          title: 'Gagal!',
          text: 'Anggota Rombel gagal dikeluarkan (kode ' + response.status + ').',
        }
        isNotifVisible.value = true
      },
    })
  } catch (error) {
    console.error(error)
  } finally {
    ids.forEach(id => loadings.value[id] = false)
  }
}

const confirmClose = async () => {
  isNotifVisible.value = false
  setTimeout(() => {
    notif.value = {
      color: '',
      title: '',
      text: '',
    }
  }, 300)
  terpilih.value = []
  emit('refresh')
}
</script>

<template>
  <VDialog
    :model-value="props.isDialogVisible"
    fullscreen
    :scrim="false"
    transition="dialog-bottom-transition"
    aria-labelledby="judul-anggota-rombel"
    @update:model-value="updateModelValue"
  >
    <VCard class="member-roster">
      <header class="member-roster__header">
        <DialogCloseBtn @click="updateModelValue(false)" />
        <h2
          id="judul-anggota-rombel"
          class="text-h6"
        >
          {{ isLoading ? 'Anggota Rombel' : dialogTitle }}
        </h2>
        <div
          v-if="!isLoading && (terpilih.length || ($vuetify.display.smAndDown && bisaDicentang.length))"
          class="member-roster__actions"
        >
          <VCheckbox
            v-if="$vuetify.display.smAndDown"
            label="Pilih semua"
            hide-details
            density="compact"
            :model-value="semuaTerpilih"
            :indeterminate="sebagianTerpilih"
            @update:model-value="pilihSemua"
          />
          <VBtn
            v-if="terpilih.length"
            type="button"
            prepend-icon="tabler-user-minus"
            color="error"
            variant="flat"
            @click="hapusTerpilih"
          >
            Keluarkan ({{ terpilih.length }})
          </VBtn>
        </div>
      </header>
      <div
        v-if="isLoading"
        class="pa-6 text-center"
        role="status"
      >
        <VProgressCircular
          indeterminate
          size="24"
          aria-hidden="true"
          class="me-2"
        /> Memuat anggota rombel…
      </div>
      <p
        v-else-if="!listData.length"
        class="pa-6 text-center"
      >
        Belum ada anggota rombel.
      </p>
      <ol
        v-else-if="$vuetify.display.smAndDown"
        class="member-roster__list"
        role="list"
        aria-label="Daftar anggota rombel"
      >
        <li
          v-for="(item, index) in listData"
          :key="item.peserta_didik_id"
        >
          <div class="member-roster__name">
            <VCheckbox
              v-if="idRombel(item)"
              v-model="terpilih"
              :value="idRombel(item)"
              hide-details
              density="compact"
              :label="`${index + 1}. ${item.nama}`"
            />
            <span v-else>{{ index + 1 }}. {{ item.nama }}</span>
            <VBtn
              v-if="idKeluar(item)"
              type="button"
              variant="text"
              color="error"
              icon="tabler-trash"
              size="44"
              :aria-label="`Keluarkan ${item.nama} dari ${item.anggota_akt_pd ? 'prakerin' : 'rombel'}`"
              :loading="loadings[idKeluar(item)]"
              :disabled="loadings[idKeluar(item)]"
              @click="hapusAnggota(item)"
            />
          </div>
          <dl>
            <div><dt>NISN</dt><dd>{{ item.nisn || '-' }}</dd></div>
            <div><dt>Jenis kelamin</dt><dd>{{ item.jenis_kelamin || '-' }}</dd></div>
            <div><dt>{{ isReguler ? 'Rombel' : 'Rombel Asal' }}</dt><dd>{{ item.kelas?.nama || '-' }}</dd></div>
            <div><dt>Agama</dt><dd>{{ item.agama?.nama || '-' }}</dd></div>
          </dl>
        </li>
      </ol>
      <VTable
        v-else
        class="permission-table mb-6"
      >
        <thead>
          <tr>
            <th
              class="text-center"
              style="inline-size: 3rem;"
            >
              <VCheckbox
                :model-value="semuaTerpilih"
                :indeterminate="sebagianTerpilih"
                :disabled="isLoading || !bisaDicentang.length"
                hide-details
                density="compact"
                aria-label="Pilih semua"
                title="Pilih semua"
                @update:model-value="pilihSemua"
              />
            </th>
            <th class="text-center">
              No
            </th>
            <th>Nama</th>
            <th class="text-center">
              NISN
            </th>
            <th class="text-center">
              L/P
            </th>
            <th>{{ isReguler ? 'Rombel' : 'Rombel Asal' }}</th>
            <th>Agama</th>
            <th class="text-center">
              Keluarkan
            </th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="(item, index) in listData"
            :key="item.peserta_didik_id"
          >
            <td class="text-center">
              <VCheckbox
                v-if="idRombel(item)"
                v-model="terpilih"
                :value="idRombel(item)"
                hide-details
                density="compact"
                :aria-label="`Pilih ${item.nama}`"
              />
            </td>
            <td class="text-center">
              {{ index + 1 }}
            </td>
            <td>{{ item.nama }}</td>
            <td class="text-center">
              {{ item.nisn }}
            </td>
            <td class="text-center">
              {{ item.jenis_kelamin }}
            </td>
            <td>{{ item.kelas?.nama ?? '-' }}</td>
            <td>{{ item.agama?.nama }}</td>
            <td class="text-center">
              <VBtn
                v-if="idKeluar(item)"
                type="button"
                variant="text"
                color="error"
                icon="tabler-trash"
                :aria-label="`Keluarkan ${item.nama} dari ${item.anggota_akt_pd ? 'prakerin' : 'rombel'}`"
                :loading="loadings[idKeluar(item)]"
                :disabled="loadings[idKeluar(item)]"
                @click="hapusAnggota(item)"
              />
            </td>
          </tr>
        </tbody>
      </VTable>
    </VCard>
  </VDialog>
  <ConfirmDialog
    v-model:is-dialog-visible="isConfirmDialogVisible"
    v-model:is-notif-visible="isNotifVisible"
    :confirmation-question="pertanyaan"
    :confirmation-text="penjelasanKeluar"
    :confirm-color="notif.color"
    :confirm-title="notif.title"
    :confirm-msg="notif.text"
    @confirm="confirmDialog"
    @close="confirmClose"
  />
</template>

<style scoped>
.member-roster { display: flex; flex-direction: column; block-size: 100%; min-block-size: 0; }

.member-roster__header {
  display: grid;
  flex: none;
  align-items: center;
  background: rgb(var(--v-theme-surface));
  border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  gap: 0.5rem 0.75rem;
  grid-template-columns: auto minmax(0, 1fr) auto;
  padding-block: 0.5rem;
  padding-inline: 1rem;
}
.member-roster__header h2 { overflow-wrap: anywhere; }

.member-roster__actions,
 .member-roster__name { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }

.member-roster__list {
  overflow: auto;
  flex: 1 1 auto;
  margin: 0;
  list-style: none;
  min-block-size: 0;
  overscroll-behavior: contain;
  padding-block: 0 env(safe-area-inset-bottom);
  padding-inline: 0;
}
.member-roster__list li { border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); padding-block: 0.625rem 1rem; padding-inline: 1rem; }
.member-roster__name { font-weight: 600; overflow-wrap: anywhere; }
.member-roster__name .v-input { min-inline-size: 0; }
.member-roster__name :deep(.v-label) { color: inherit; font-weight: 600; opacity: 1; white-space: normal; }
.member-roster__list dl { display: grid; gap: 0.5rem 1rem; grid-template-columns: repeat(2, minmax(0, 1fr)); margin-block-start: 0.375rem; }
.member-roster__list dt { color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity)); font-size: 0.8125rem; }
.member-roster__list dd { margin: 0; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }

@media (max-width: 959.98px) {
  .member-roster__header { grid-template-columns: auto minmax(0, 1fr); }
  .member-roster__actions { flex-wrap: wrap; grid-column: 1 / -1; }

  .member-roster__actions .v-btn,
 .member-roster :deep(.v-selection-control) { min-block-size: 44px; }
}
</style>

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

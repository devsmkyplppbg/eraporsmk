<script setup>
const props = defineProps({
  cardTitle: {
    type: String,
    required: false,
  },
  cardSubTitle: {
    type: Boolean,
    default: false,
  },
  cardUrl: {
    type: String,
    required: true,
  },
})

const isPkl = item => String(item.mata_pelajaran_id) === '800001000'
const studentCount = item => isPkl(item) ? item.pd_pkl_count : item.pd
const assessedCount = item => isPkl(item) ? item.pd_pkl_dinilai : item.pd_dinilai
const pendingCount = item => studentCount(item) != null && assessedCount(item) != null ? studentCount(item) - assessedCount(item) : 0
const expandedLessonId = ref(null)

onMounted(async () => {
  await fetchData()
})

const loadingBody = ref(true)
const loadFailed = ref(false)
const isDialogVisible = ref(false)
const titleDetilNilai = ref('')
const rombel = ref()
const status_penilaian = ref(false)
const pembelajaran = ref([])
const textDialog = ref('')
const isConfirmDialogVisible = ref(false)
const isNotifVisible = ref(false)
const loadingBtn = ref([])

const notif = ref({
  color: '',
  title: '',
  text: '',
})

const fetchData = async () => {
  if (loadFailed.value) loadingBody.value = true
  loadFailed.value = false
  try {
    const data = await $api(props.cardUrl, {
      method: 'POST',
      body: {
        guru_id: $user.guru_id,
        periode_aktif: $semester.nama,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
      },
    })

    rombel.value = props.cardSubTitle ? data?.rombel : null
    status_penilaian.value = !rombel.value?.kunci_nilai
    pembelajaran.value = data?.pembelajaran ?? []
  } catch {
    loadFailed.value = true
  } finally {
    loadingBody.value = false
  }
}

const induk = ref()
const sub_mapel = ref()
const data_siswa = ref([])
const merdeka = ref(false)
const is_ppa = ref(false)
const itemData = ref({})

const detilPenilaian = async params => {
  loadingBtn.value[params.pembelajaran_id] = true
  await $api('/dashboard/detil-penilaian', {
    method: 'POST',
    body: {
      pembelajaran_id: params.pembelajaran_id,
      rombongan_belajar_id: params.rombongan_belajar_id,
    },
    onResponse({ request, response, options }) {
      let getData = response._data
      loadingBtn.value[params.pembelajaran_id] = false
      isDialogVisible.value = true
      itemData.value = getData.pembelajaran
      titleDetilNilai.value = `Detil Penilaian Mata Pelajaran ${getData.pembelajaran.nama_mata_pelajaran}`
      induk.value = getData.pembelajaran.induk
      if (getData.pembelajaran.mata_pelajaran_id == 800001000) {
        sub_mapel.value = 1
      } else {
        sub_mapel.value = getData.pembelajaran.tema_count
      }
      data_siswa.value = getData.data_siswa
      merdeka.value = getData.merdeka
      is_ppa.value = getData.is_ppa
    },
  })
}

const pembelajaranId = ref()
const rombonganBelajarId = ref()

const detil = async item => {
  pembelajaranId.value = item.pembelajaran_id
  rombonganBelajarId.value = item.rombongan_belajar_id
  detilPenilaian({
    pembelajaran_id: item.pembelajaran_id,
    rombongan_belajar_id: item.rombongan_belajar_id,
  })
}

const changeStatus = val => {
  if (val) {
    textDialog.value = 'Penilaian akan di aktifkan'
  } else {
    textDialog.value = 'Penilaian akan di nonaktifkan'
  }
  isConfirmDialogVisible.value = true
}

const confirmDialog = async val => {
  if (!val) {
    status_penilaian.value = !status_penilaian.value
  }
  await $api('/dashboard/status-penilaian', {
    method: 'POST',
    body: {
      status: status_penilaian.value,
      rombongan_belajar_id: rombel.value.rombongan_belajar_id,
    },
    onResponse({ request, response, options }) {
      let getData = response._data
      isNotifVisible.value = true
      notif.value = getData
    },
  })
}

const confirmClose = () => {
  isNotifVisible.value = false
  setTimeout(() => {
    notif.value = {
      color: '',
      title: '',
      text: '',
    }
  }, 300)
  fetchData()
}

const refreshNilai = () => {
  console.log('refreshNilai')
  detilPenilaian({
    pembelajaran_id: pembelajaranId.value,
    rombongan_belajar_id: rombonganBelajarId.value,
  })
}
</script>

<template>
  <div>
    <VRow>
      <VCol cols="12">
        <VCard
          v-if="loadingBody"
          class="text-center"
        >
          <VProgressCircular
            :size="36"
            indeterminate
            color="primary"
            class="my-6"
            aria-label="Memuat data pembelajaran"
          />
        </VCard>
        <VCard
          v-else
          flat
          class="lesson-panel"
          :class="{ 'lesson-panel--wali': cardSubTitle }"
        >
          <header class="lesson-heading">
            <h2 class="text-h5">
              <VIcon
                :icon="cardSubTitle ? 'tabler-school' : 'tabler-book-2'"
                size="18"
                aria-hidden="true"
              />
              <span>{{ cardTitle }}<template v-if="rombel?.nama?.trim()">: {{ rombel.nama.trim() }}</template></span>
            </h2>
            <div
              v-if="!loadFailed && rombel?.rombongan_belajar_id"
              class="lesson-status text-body-2"
            >
              Status penilaian:
              <VSwitch
                v-model="status_penilaian"
                :label="status_penilaian ? 'Aktif' : 'Nonaktif'"
                @update:model-value="changeStatus"
              />
            </div>
          </header>
          <VDivider />
          <VCardText
            v-if="loadFailed"
            role="alert"
          >
            <p>Data pembelajaran belum dapat dimuat.</p>
            <VBtn
              variant="text"
              @click="fetchData"
            >
              Coba lagi
            </VBtn>
          </VCardText>
          <VCardText
            v-else-if="!pembelajaran.length"
            role="status"
          >
            Belum ada pembelajaran untuk penugasan ini pada semester yang dipilih.
          </VCardText>
          <VTable
            v-else
            class="lesson-table grade-table"
          >
            <thead>
              <tr>
                <th scope="col">
                  Mata pelajaran
                </th>
                <th scope="col">
                  {{ cardSubTitle ? 'Guru mata pelajaran' : 'Rombel dan wali kelas' }}
                </th>
                <th scope="col">
                  Siswa dinilai
                </th>
                <th
                  scope="col"
                  class="text-end"
                >
                  Rincian
                </th>
              </tr>
            </thead>
            <tbody>
              <template
                v-for="item in pembelajaran"
                :key="item.pembelajaran_id"
              >
                <tr
                  class="lesson-row"
                  :class="{ 'bg-light-warning': item.induk_pembelajaran_id }"
                >
                  <th
                    scope="row"
                    class="lesson-name"
                  >
                    {{ item.nama_mata_pelajaran }}
                  </th>
                  <td class="lesson-class">
                    <template v-if="cardSubTitle">
                      {{ item.guru }}
                    </template>
                    <template v-else>
                      {{ item.rombel }}<span v-if="item.wali_kelas">Wali kelas: {{ item.wali_kelas }}</span>
                    </template>
                  </td>
                  <td class="lesson-assessment">
                    <span class="lesson-mobile-label">Siswa dinilai: </span>{{ assessedCount(item) ?? '–' }} dari {{ studentCount(item) ?? '–' }}
                    <progress
                      v-if="studentCount(item) > 0 && assessedCount(item) != null"
                      :value="assessedCount(item)"
                      :max="studentCount(item)"
                      aria-hidden="true"
                    />
                    <button
                      v-if="!cardSubTitle && (pendingCount(item) > 0 || expandedLessonId === item.pembelajaran_id)"
                      type="button"
                      class="lesson-pending"
                      :aria-expanded="expandedLessonId === item.pembelajaran_id"
                      :aria-controls="expandedLessonId === item.pembelajaran_id ? `belum-${item.pembelajaran_id}` : undefined"
                      @click="expandedLessonId = expandedLessonId === item.pembelajaran_id ? null : item.pembelajaran_id"
                    >
                      {{ expandedLessonId === item.pembelajaran_id ? 'Tutup daftar' : `Lihat ${pendingCount(item)} siswa yang belum dinilai` }}
                      <VIcon
                        :icon="expandedLessonId === item.pembelajaran_id ? 'tabler-chevron-up' : 'tabler-chevron-down'"
                        size="16"
                        aria-hidden="true"
                      />
                    </button>
                  </td>
                  <td class="lesson-detail">
                    <VBtn
                      prepend-icon="tabler-eye"
                      size="small"
                      variant="text"
                      color="on-surface"
                      :aria-label="`Detail penilaian ${item.nama_mata_pelajaran}`"
                      :loading="loadingBtn[item.pembelajaran_id]"
                      :disabled="loadingBtn[item.pembelajaran_id]"
                      @click="detil(item)"
                    >
                      Detail
                    </VBtn>
                  </td>
                </tr>
                <tr
                  v-if="expandedLessonId === item.pembelajaran_id"
                  class="lesson-expanded"
                >
                  <td colspan="4">
                    <PendingStudents
                      :id="`belum-${item.pembelajaran_id}`"
                      :lesson="item"
                      :semester="$semester"
                      @count="n => { if (n !== pendingCount(item)) fetchData() }"
                    />
                  </td>
                </tr>
              </template>
            </tbody>
          </VTable>
        </VCard>
      </VCol>
      <DetilNilaiDialog
        v-model:is-dialog-visible="isDialogVisible"
        :item-data="itemData"
        :title-detil-nilai="titleDetilNilai"
        :merdeka="merdeka"
        :is-ppa="is_ppa"
        :data-siswa="data_siswa"
        :sub-mapel="sub_mapel"
        @refresh="refreshNilai"
      />
      <ConfirmDialog
        v-model:is-dialog-visible="isConfirmDialogVisible"
        v-model:is-notif-visible="isNotifVisible"
        confirmation-question="Apakah Anda yakin?"
        :confirmation-text="textDialog"
        :confirm-color="notif.color"
        :confirm-title="notif.title"
        :confirm-msg="notif.text"
        @confirm="confirmDialog"
        @close="confirmClose"
      />
    </VRow>
  </div>
</template>

<style scoped>
.lesson-panel {
  --lesson-tone: var(--v-theme-primary);
  --lesson-ink: var(--v-action-primary);

  border: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
}
.lesson-panel--wali { --lesson-tone: var(--v-theme-info); --lesson-ink: var(--v-action-info); }

.lesson-heading {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  padding-block: 1rem;
  padding-inline: var(--home-inset);
  background-color: rgba(var(--lesson-tone), 0.16);
  gap: 0.5rem 1rem;
}
.lesson-heading h2 { display: flex; align-items: center; margin: 0; color: rgb(var(--lesson-ink)); gap: 0.5rem; overflow-wrap: anywhere; }
.lesson-heading h2 .v-icon { flex: none; color: rgb(var(--lesson-ink)); }

.lesson-class span,
 .lesson-assessment progress { display: block; }
.lesson-class span { color: rgb(var(--v-action-muted)); font-size: 0.8125rem; }
.lesson-assessment { font-variant-numeric: tabular-nums; }
.lesson-assessment progress { accent-color: rgb(var(--lesson-ink)); block-size: 0.375rem; inline-size: min(100%, 7rem); margin-block-start: 0.25rem; }
.lesson-pending { display: inline-flex; align-items: center; color: rgb(var(--v-action-primary)); font-size: 0.8125rem; gap: 0.25rem; max-inline-size: 100%; min-block-size: 2.75rem; text-align: start; }
.lesson-pending:is(:hover, :focus-visible) { text-decoration: underline; }
.lesson-pending:focus-visible { outline: 2px solid currentcolor; outline-offset: 2px; }
.lesson-pending .v-icon { flex: none; }
.lesson-table :deep(.lesson-expanded > td) { padding: 0; white-space: normal; }
.lesson-detail { text-align: end; }
.lesson-mobile-label { display: none; }
.lesson-table .lesson-name { font-weight: 550; text-align: start; }

@media (max-width: 599.98px) {
  .lesson-table :deep(thead) { position: absolute; overflow: hidden; block-size: 1px; clip-path: inset(50%); inline-size: 1px; }
  .lesson-row { display: grid; align-items: center; border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); gap: 0.375rem 0.75rem; grid-template-columns: minmax(0, 1fr) auto; padding-block: 0.75rem; padding-inline: 1rem; }
  .lesson-table :deep(tbody > .lesson-row > :is(th, td)) { padding: 0; border: 0; block-size: auto; overflow-wrap: anywhere; }

  .lesson-name,
 .lesson-class { grid-column: 1 / -1; }

  .lesson-class,
 .lesson-assessment { font-size: 0.8125rem; }
  .lesson-mobile-label { display: inline; }
  .lesson-assessment progress { inline-size: 7rem; max-inline-size: 100%; }
}

.lesson-status {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  color: rgb(var(--v-theme-on-surface));
  gap: 0.5rem;
}
</style>

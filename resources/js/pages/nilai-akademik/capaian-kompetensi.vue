<script setup>
import { labelRombel } from '@/utils/rombel'

definePage({
  meta: {
    action: 'read',
    subject: 'Guru',
    title: 'Capaian Kompetensi',
  },
})

const loadingBody = ref(true)
const statusPenilaian = ref(true)

const fetchData = async () => {
  try {
    const response = await $api('/setting/status-penilaian', {
      method: 'POST',
      body: {
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
      },
    })

    statusPenilaian.value = response
  } catch (error) {
    console.error(error)
  } finally {
    loadingBody.value = false
  }
}

onMounted(async () => {
  await fetchData()
})

const form = ref({
  tingkat: undefined,
  rombongan_belajar_ids: [],
  pembelajaran_id: undefined,
  mata_pelajaran_id: undefined,
})

const errors = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  pembelajaran_id: null,
})

const arrayData = ref({
  rombel: [],
  mapel: [],
  siswa: [],
})

const loading = ref({
  body: false,
  rombel: false,
  mapel: false,
})

const showBtn = ref(false)
const showReset = ref(0)

const defaultForm = {
  opsi: 'capaian-kompetensi',
  semester_id: $semester.semester_id,
  user_id: $user.user_id,
  guru_id: $user.guru_id,
  sekolah_id: $user.sekolah_id,
  merdeka: false,
}

const nilai = ref({
  angka: {},
  kompeten: {},
  inkompeten: {},
})

// Baris tabel: satu siswa per rombel. Kunci unik karena satu mapel bisa diajar di beberapa rombel.
const rows = ref([])

// mata_pelajaran_id -> [{ rombongan_belajar_id, pembelajaran_id, nama_rombel }]
const pembelajaranMap = ref({})

const isKunciWalas = ref(false)

const selectedRombel = computed(() => form.value.rombongan_belajar_ids ?? [])

const showRombelColumn = computed(() => selectedRombel.value.length > 1)

const resetNilai = () => {
  rows.value = []
  nilai.value = { angka: {}, kompeten: {}, inkompeten: {} }
}

// Judul kolom grup: nama rombel hanya relevan saat lebih dari satu kelas dipilih.
const rowKey = (pembelajaran_id, anggota_rombel_id) => `${pembelajaran_id}|${anggota_rombel_id}`

const getData = async postData => {
  const mergedForm = { ...postData, ...defaultForm }

  await $api("/referensi/get-data", {
    method: "POST",
    body: mergedForm,
    onResponse({ response }) {
      arrayData.value.siswa = []
      showBtn.value = false
      let getData = response._data
      if (postData.data == "rombel") {
        arrayData.value.rombel = getData
      }
      if (postData.data == "mapel") {
        defaultForm.merdeka = getData.merdeka
        if (getData.rombel?.kunci_nilai) isKunciWalas.value = true
      }
    },
  })
}

const changeTingkat = async val => {
  form.value.rombongan_belajar_ids = []
  arrayData.value.mapel = []
  isKunciWalas.value = false
  resetNilai()
  showBtn.value = false
  if (val) {
    loading.value.rombel = true
    await getData({
      data: "rombel",
      nilai: 1,
      tingkat: val,
    }).then(() => {
      loading.value.rombel = false
    })
  }
}

// Dipanggil setelah rombel dipilih. Pembelajaran diambil per rombel, lalu digabung
// berdasarkan mata_pelajaran_id supaya guru memilih mapel sekali untuk semua kelas.
const changeRombel = async val => {
  arrayData.value.mapel = []
  pembelajaranMap.value = {}
  isKunciWalas.value = false
  resetNilai()
  showBtn.value = false

  const rombelIds = Array.isArray(val) ? val : []
  if (!rombelIds.length) return

  loading.value.mapel = true

  const perRombel = await Promise.all(rombelIds.map(rombongan_belajar_id => $api("/referensi/get-data", {
    method: "POST",
    body: { ...defaultForm, data: "mapel", nilai: 1, rombongan_belajar_id },
  })))

  rombelIds.forEach((rombongan_belajar_id, index) => {
    const getData = perRombel[index]
    const rombel = arrayData.value.rombel.find(r => r.rombongan_belajar_id === rombongan_belajar_id)
    if (getData.merdeka) defaultForm.merdeka = getData.merdeka
    if (getData.rombel?.kunci_nilai) isKunciWalas.value = true
    ;(getData.mapel ?? []).forEach(mapel => {
      const daftar = pembelajaranMap.value[mapel.mata_pelajaran_id] ?? []

      daftar.push({
        rombongan_belajar_id,
        pembelajaran_id: mapel.pembelajaran_id,
        nama_rombel: rombel ? labelRombel(rombel) : "",
      })
      pembelajaranMap.value[mapel.mata_pelajaran_id] = daftar
      if (!arrayData.value.mapel.some(m => m.mata_pelajaran_id === mapel.mata_pelajaran_id)) {
        arrayData.value.mapel.push(mapel)
      }
    })
  })

  loading.value.mapel = false
}

const lcfirst = string => {
  return string.charAt(0).toLowerCase() + string.slice(1)
}

const convertUTF7toUTF8 = string => {
  var b64Token = /\+([a-z\d/+]*-?)/gi,
    hex, len, replace, i

  return string.replace(b64Token, function (match, grp) {
    hex = Buffer(grp, 'base64')
    len = hex.length >> 1 << 1
    replace = ''
    i = 1

    for (i; i < len; i = i + 2) {
      replace += String.fromCharCode(hex.readUInt16BE(i - 1))
    }
    
    return replace
  })
}

// Mengambil siswa untuk setiap pembelajaran (satu per rombel terpilih) lalu
// menggabungkannya menjadi satu daftar baris.
const changeMapel = async val => {
  resetNilai()
  showBtn.value = false
  if (!val) return

  const daftar = pembelajaranMap.value[val.mata_pelajaran_id] ?? []
  if (!daftar.length) return

  loading.value.body = true

  const hasil = await Promise.all(daftar.map(item => $api("/penilaian/get-capaian-kompetensi", {
    method: "POST",
    body: { ...defaultForm, ...form.value, rombongan_belajar_id: item.rombongan_belajar_id, pembelajaran_id: item.pembelajaran_id },
  })))

  const baris = []
  let adaReset = 0

  hasil.forEach((getData, index) => {
    const item = daftar[index]
    if (getData.show_reset) adaReset = 1
    ;(getData.data_siswa ?? []).forEach(siswa => {
      const anggota_rombel_id = siswa.anggota_rombel.anggota_rombel_id
      const key = rowKey(item.pembelajaran_id, anggota_rombel_id)

      baris.push({
        key,
        siswa,
        pembelajaran_id: item.pembelajaran_id,
        nama_rombel: item.nama_rombel,
      })
      nilai.value.angka[key] = siswa.anggota_rombel.nilai_akhir_mapel ? siswa.anggota_rombel.nilai_akhir_mapel.nilai : ''

      const deskripsi = siswa.anggota_rombel.deskripsi_mata_pelajaran ?? siswa.anggota_rombel.single_deskripsi_mata_pelajaran
      if (deskripsi) {
        nilai.value.kompeten[key] = deskripsi.deskripsi_pengetahuan
        nilai.value.inkompeten[key] = deskripsi.deskripsi_keterampilan
        
        return
      }

      const tpKompeten = (siswa.anggota_rombel.tp_kompeten ?? []).map(tp => convertUTF7toUTF8(lcfirst(tp.tp.deskripsi)))
      const tpInkompeten = (siswa.anggota_rombel.tp_inkompeten ?? []).map(tp => convertUTF7toUTF8(lcfirst(tp.tp.deskripsi)))

      nilai.value.kompeten[key] = tpKompeten.length ? `Menunjukkan penguasaan yang baik dalam ${tpKompeten.join(', ')}` : null
      nilai.value.inkompeten[key] = tpInkompeten.length ? `Perlu ditingkatkan dalam ${tpInkompeten.join(', ')}` : null
    })
  })

  rows.value = baris
  showReset.value = adaReset
  showBtn.value = baris.length > 0
  loading.value.body = false
}

const confirmed = ref(false)
const isNotifVisible = ref(false)
const isConfirmDialogVisible = ref(false)
const confirmationText = ref('')

const notif = ref({
  color: "",
  title: "",
  text: "",
})

const onSubmit = async () => {
  confirmed.value = true

  // Satu baris per siswa per pembelajaran, jadi satu Simpan menutup semua rombel terpilih.
  const items = rows.value.map(item => ({
    anggota_rombel_id: item.siswa.anggota_rombel.anggota_rombel_id,
    pembelajaran_id: item.pembelajaran_id,
    kompeten: nilai.value.kompeten[item.key] ?? null,
    inkompeten: nilai.value.inkompeten[item.key] ?? null,
  }))

  const mergedForm = { ...defaultForm, ...form.value, items }

  await $api("/penilaian/simpan", {
    method: "POST",
    body: mergedForm,
    onResponse({ response }) {
      let getData = response._data
      confirmed.value = false
      if (getData.errors) {
        errors.value = getData.errors
      } else {
        isNotifVisible.value = true
        notif.value = getData
      }
    },
  })
}

const resetForm = ref(false)

const formReset = () => {
  resetForm.value = true
  form.value = {
    tingkat: null,
    rombongan_belajar_ids: [],
    pembelajaran_id: null,
    mata_pelajaran_id: null,
  }
  errors.value = {
    tingkat: null,
    rombongan_belajar_id: null,
    pembelajaran_id: null,
  }
  arrayData.value = {
    rombel: [],
    mapel: [],
    siswa: [],
  }
  showBtn.value = false
  showReset.value = 0
  resetNilai()
}

const confirmClose = () => {
  formReset()
}

const resetData = () => {
  isConfirmDialogVisible.value = true
  confirmationText.value = 'Tindakan ini tidak dapat dikembalikan!'
  notif.value = {
    color: 'warning',
    title: 'a',
    text: 'b',
  }
}

const confirmDialog = async () => {
  defaultForm.opsi = 'reset-kompetensi'

  const mergedForm = {
    ...defaultForm,
    ...form.value,
    pembelajaran_ids: selectedRombel.value.flatMap(rombongan_belajar_id => Object.values(pembelajaranMap.value).flat().filter(item => item.rombongan_belajar_id === rombongan_belajar_id).map(item => item.pembelajaran_id)),
  }

  await $api('/penilaian/simpan', {
    method: 'POST',
    body: mergedForm,
    onResponse({ response }) {
      let getData = response._data
      defaultForm.opsi = 'capaian-kompetensi'
      notif.value = getData
      isNotifVisible.value = true
      formReset()
    },
  })
}
</script>

<template>
  <VCard class="mb-6">
    <VCardItem class="pb-4">
      <VCardTitle>Capaian Kompetensi</VCardTitle>
    </VCardItem>
    <VDivider />
    <template v-if="loadingBody">
      <VCardText class="text-center">
        <VProgressCircular
          :size="60"
          indeterminate
          color="error"
          class="my-10"
        />
      </VCardText>
    </template>
    <template v-else-if="statusPenilaian">
      <VForm @submit.prevent="onSubmit">
        <VCardText>
          <VRow>
            <DefaultForm
              v-model:form="form"
              v-model:errors="errors"
              v-model:array-data="arrayData"
              v-model:loading="loading"
              v-model:reset-form="resetForm"
              v-model:is-kunci="isKunciWalas"
              multiple-rombel
              @tingkat="changeTingkat"
              @rombongan_belajar_id="changeRombel"
              @pembelajaran_id="changeMapel"
            />
            <VCol
              v-if="showReset"
              cols="12"
            >
              <VRow no-gutters>
                <VCol
                  cols="12"
                  md="3"
                  class="d-flex align-items-center"
                >
                  <label class="v-label text-body-2 text-high-emphasis">Reset Capaian Kompetensi</label>
                </VCol>
                <VCol
                  cols="12"
                  md="9"
                >
                  <VBtn
                    prepend-icon="tabler-restore"
                    variant="flat"
                    color="error"
                    @click="resetData"
                  >
                    Reset Capaian Kompetensi
                  </VBtn>
                </VCol>
              </VRow>
            </VCol>
          </VRow>
          <div
            v-if="loading.body"
            class="text-center"
          >
            <VProgressCircular
              :size="60"
              indeterminate
              color="error"
              class="my-10"
            />
          </div>
          <VAlert
            v-if="isKunciWalas"
            color="error"
            class="text-center my-4"
            variant="tonal"
          >
            <h2 class="mt-4 mb-4">
              Penilaian tidak aktif. Silahkan hubungi Wali Kelas!
            </h2>
          </VAlert>
        </VCardText>
        <template v-if="rows.length">
          <VTable class="grade-table">
            <thead>
              <tr>
                <th
                  class="text-center"
                  rowspan="2"
                  style="vertical-align: middle;"
                >
                  No
                </th>
                <th
                  class="text-center"
                  rowspan="2"
                  style="vertical-align: middle;"
                >
                  Nama Peserta Didik
                </th>
                <th
                  v-if="showRombelColumn"
                  class="text-center"
                  rowspan="2"
                  style="vertical-align: middle;"
                >
                  Rombongan Belajar
                </th>
                <th
                  class="text-center"
                  rowspan="2"
                  style="vertical-align: middle;"
                >
                  Nilai Akhir
                </th>
                <th
                  class="text-center"
                  colspan="2"
                >
                  Capaian Kompetensi
                </th>
              </tr>
              <tr>
                <th class="text-center">
                  Kompetensi yang telah dicapai
                </th>
                <th class="text-center">
                  Kompetensi yang perlu ditingkatkan
                </th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(item, index) in rows"
                :key="item.key"
              >
                <td class="text-center">
                  {{ index + 1 }}
                </td>
                <td>
                  <ProfileSiswa :item="item.siswa" />
                </td>
                <td
                  v-if="showRombelColumn"
                  class="text-center"
                >
                  {{ item.nama_rombel }}
                </td>
                <td class="text-center">
                  {{ nilai.angka[item.key] }}
                </td>
                <td>
                  <AppTextarea
                    v-model="nilai.kompeten[item.key]"
                    placeholder="Kompetensi yang telah dicapai"
                    class="py-2 px-2"
                  />
                </td>
                <td>
                  <AppTextarea
                    v-model="nilai.inkompeten[item.key]"
                    placeholder="Kompetensi yang perlu ditingkatkan"
                  />
                </td>
              </tr>
            </tbody>
          </VTable>
        </template>
        <VDivider />
        <VCardText
          v-if="showBtn"
          class="d-flex justify-end flex-wrap gap-3 pt-5 overflow-visible"
        >
          <VBtn
            prepend-icon="tabler-device-floppy"
            variant="elevated"
            type="submit"
            :loading="confirmed"
            :disabled="confirmed"
          >
            Simpan
          </VBtn>
        </VCardText>
      </VForm>
    </template>
    <template v-else>
      <VCardText>
        <VAlert
          color="error"
          class="text-center my-4"
          variant="tonal"
        >
          <h2 class="mt-4 mb-4">
            Penilaian tidak aktif. Silahkan hubungi administrator!
          </h2>
        </VAlert>
      </VCardText>
    </template>
    <ConfirmDialog
      v-model:is-dialog-visible="isConfirmDialogVisible"
      v-model:is-notif-visible="isNotifVisible"
      confirmation-question="Apakah Anda yakin?"
      :confirmation-text="confirmationText"
      :confirm-color="notif.color"
      :confirm-title="notif.title"
      :confirm-msg="notif.text"
      @confirm="confirmDialog"
      @close="confirmClose"
    />
  </VCard>
</template>

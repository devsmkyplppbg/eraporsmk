<script setup>
import { Indonesian } from 'flatpickr/dist/l10n/id.js'
import { notifyUser } from '@/utils/notifyUser'

const props = defineProps({
  isDialogVisible: {
    type: Boolean,
    required: true,
  },
  cardTitle: {
    type: String,
    required: true,
  },
  jenisGtk: {
    type: String,
    required: true,
  },
})

const emit = defineEmits([
  'update:isDialogVisible',
  'close',
])

const updateModelValue = val => {
  emit('update:isDialogVisible', val)
}

const isDialogPtk = ref(false)
const manualEntry = ref(false)
const birthDateConfig = { locale: Indonesian, dateFormat: 'Y-m-d', maxDate: 'today' }
const genderOptions = [{ title: 'Laki-laki', value: 'L' }, { title: 'Perempuan', value: 'P' }]
const uploading = ref(false)
const template_excel = ref(null)
const errors = ref({})
const importedData = ref([])

const onFileChange = async val => {
  if (!val || uploading.value) return
  uploading.value = true
  errors.value = {}

  const data = new FormData()

  data.append('template_excel', val)
  try {
    const result = await $api('/referensi/ptk/upload', { method: 'POST', body: data })
    if (result.imported_data?.length) {
      manualEntry.value = false
      importedData.value = result.imported_data
      isDialogPtk.value = true
      updateModelValue(false)
    } else {
      errors.value = result.errors || { template_excel: 'Tidak ada data dalam berkas ini.' }
    }
  } catch (error) {
    errors.value = error.data?.errors || { template_excel: 'Berkas belum dapat dibaca. Periksa berkas dan coba lagi.' }
  } finally {
    template_excel.value = null
    uploading.value = false
  }
}

const emptyTeacher = {
  nama: '', nuptk: '', nip: '', nik: '', jenis_kelamin: '', tempat_lahir: '', tanggal_lahir: '',
  agama: '', alamat_jalan: '', rt: '', rw: '', desa_kelurahan: '', kecamatan: '', kodepos: '', telp_hp: '', email: '',
}

const isiManual = () => {
  errors.value = {}
  manualEntry.value = true
  importedData.value = [{ no: 1, ...emptyTeacher }]
  isDialogPtk.value = true
  updateModelValue(false)
}

const saving = ref(false)
const isNotifVisible = ref(false)

const notif = ref({
  color: null,
  title: null,
  text: null,
})

const onSubmit = async () => {
  if (saving.value) return
  saving.value = true
  errors.value = {}

  const payload = { jenis_gtk: props.jenisGtk, sekolah_id: $user.sekolah_id }
  for (const field of Object.keys(emptyTeacher)) {
    payload[field] = {}
    for (const row of importedData.value) payload[field][row.no] = row[field]
  }
  try {
    const result = await $api('/referensi/ptk/simpan', { method: 'POST', body: payload })
    if (result.errors) {
      errors.value = result.errors
      
      return
    }
    isDialogPtk.value = false
    notif.value = result
    isNotifVisible.value = true
  } catch (error) {
    if (error.data?.errors) errors.value = error.data.errors
    else notifyUser('error', 'Data belum tersimpan', 'Periksa koneksi dan coba lagi.')
  } finally {
    saving.value = false
  }
}

const onConfirmation = () => {
  emit('close')
  isNotifVisible.value = false
}
</script>

<template>
  <VDialog
    :model-value="props.isDialogVisible"
    max-width="500"
    :persistent="uploading"
    @update:model-value="updateModelValue"
  >
    <DialogCloseBtn
      :disabled="uploading"
      @click="updateModelValue(false)"
    />
    <VCard>
      <VCardItem class="pb-5">
        <VCardTitle>{{ cardTitle }}</VCardTitle>
      </VCardItem>
      <VDivider />
      <VCardText class="entry-options">
        <VBtn
          prepend-icon="tabler-user-plus"
          block
          color="primary"
          variant="flat"
          @click="isiManual"
        >
          Isi Data Manual
        </VBtn>
        <VDivider />
        <VFileInput
          v-model="template_excel"
          :error-messages="errors.template_excel"
          accept=".xlsx,.xls"
          label="Unggah template Excel"
          @update:model-value="onFileChange"
        />
        <VBtn
          prepend-icon="tabler-download"
          variant="outlined"
          color="on-surface"
          :href="`/excel/format_excel_${props.jenisGtk}.xlsx`"
          target="_blank"
          rel="noopener noreferrer"
        >
          Unduh Template
        </VBtn>
      </VCardText>
      <VOverlay
        v-model="uploading"
        contained
        persistent
        scroll-strategy="none"
        class="align-center justify-center"
      >
        <VProgressCircular indeterminate />
      </VOverlay>
    </VCard>
  </VDialog>
  <VDialog
    v-model="isDialogPtk"
    :fullscreen="!manualEntry || $vuetify.display.xs"
    :max-width="manualEntry ? 760 : undefined"
    :scrim="manualEntry"
    :persistent="saving"
    aria-labelledby="ptk-entry-title"
    transition="dialog-bottom-transition"
  >
    <VCard class="ptk-entry">
      <header class="ptk-entry__header">
        <h2
          id="ptk-entry-title"
          class="text-h6"
        >
          {{ cardTitle }}{{ manualEntry ? ' Manual' : '' }}
        </h2>
        <DialogCloseBtn
          :disabled="saving"
          @click="isDialogPtk = false"
        />
      </header>
      <VTable
        v-if="!manualEntry && $vuetify.display.smAndUp"
        class="permission-table ptk-preview"
      >
        <thead>
          <tr>
            <th class="text-center">
              No
            </th>
            <th class="text-center">
              Nama
            </th>
            <th class="text-center">
              NUPTK
            </th>
            <th class="text-center">
              NIP
            </th>
            <th class="text-center">
              NIK
            </th>
            <th class="text-center">
              L/P
            </th>
            <th class="text-center">
              Tempat Lahir
            </th>
            <th class="text-center">
              Tanggal Lahir
            </th>
            <th class="text-center">
              Agama
            </th>
            <th class="text-center">
              Alamat Jalan
            </th>
            <th class="text-center">
              RT
            </th>
            <th class="text-center">
              RW
            </th>
            <th class="text-center">
              Desa/Kelurahan
            </th>
            <th class="text-center">
              Kecamatan
            </th>
            <th class="text-center">
              Kodepos
            </th>
            <th class="text-center">
              Telp/HP
            </th>
            <th class="text-center">
              Email
            </th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="item in importedData"
            :key="item.no"
          >
            <td class="text-center">
              {{ item.no }}
            </td>
            <td>
              <AppTextField
                v-model="item.nama"
                placeholder="nama"
                style="inline-size: 15.625rem;"
                :error-messages="errors[`nama.${item.no}`]"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.nuptk"
                placeholder="nuptk"
                style="inline-size: 11rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.nip"
                placeholder="nip"
                style="inline-size: 11rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.nik"
                placeholder="nik"
                style="inline-size: 11rem;"
                :error-messages="errors[`nik.${item.no}`]"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.jenis_kelamin"
                placeholder="L/P"
                style="inline-size: 3rem;"
                :error-messages="errors[`jenis_kelamin.${item.no}`]"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.tempat_lahir"
                placeholder="tempat_lahir"
                style="inline-size: 9rem;"
                :error-messages="errors[`tempat_lahir.${item.no}`]"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.tanggal_lahir"
                type="date"
                aria-label="Tanggal lahir"
                style="inline-size: 10rem;"
                :error-messages="errors[`tanggal_lahir.${item.no}`]"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.agama"
                placeholder="agama"
                style="inline-size: 5rem;"
                :error-messages="errors[`agama.${item.no}`]"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.alamat_jalan"
                placeholder="alamat_jalan"
                style="inline-size: 10rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.rt"
                placeholder="RT"
                style="inline-size: 3rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.rw"
                placeholder="RW"
                style="inline-size: 3rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.desa_kelurahan"
                placeholder="desa_kelurahan"
                style="inline-size: 10rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.kecamatan"
                placeholder="kecamatan"
                style="inline-size: 10rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.kodepos"
                placeholder="kodepos"
                style="inline-size: 5rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.telp_hp"
                placeholder="telp_hp"
                style="inline-size: 10rem;"
              />
            </td>
            <td>
              <AppTextField
                v-model="item.email"
                placeholder="email"
                style="inline-size: 15rem;"
                :error-messages="errors[`email.${item.no}`]"
              />
            </td>
          </tr>
        </tbody>
      </VTable>
      <div
        v-else
        class="ptk-entry__body"
      >
        <div
          v-for="item in importedData"
          :key="item.no"
          class="ptk-entry__record"
        >
          <h3
            v-if="!manualEntry"
            class="text-h6 mb-3"
          >
            Data {{ item.no }}
          </h3>
          <fieldset>
            <legend>Identitas</legend>
            <div class="ptk-fields">
              <AppTextField
                v-model="item.nama"
                label="Nama lengkap"
                class="ptk-wide"
                :error-messages="errors[`nama.${item.no}`]"
              />
              <AppTextField
                v-model="item.nuptk"
                label="NUPTK"
                inputmode="numeric"
              />
              <AppTextField
                v-model="item.nip"
                label="NIP"
                inputmode="numeric"
              />
              <AppTextField
                v-model="item.nik"
                label="NIK (opsional)"
                inputmode="numeric"
                maxlength="16"
                :error-messages="errors[`nik.${item.no}`]"
              />
              <AppSelect
                v-model="item.jenis_kelamin"
                label="Jenis kelamin"
                :items="genderOptions"
                :error-messages="errors[`jenis_kelamin.${item.no}`]"
              />
              <AppTextField
                v-model="item.tempat_lahir"
                label="Tempat lahir"
                :error-messages="errors[`tempat_lahir.${item.no}`]"
              />
              <AppDateTimePicker
                v-if="manualEntry"
                v-model="item.tanggal_lahir"
                label="Tanggal lahir"
                aria-label="Tanggal lahir"
                placeholder="Pilih tanggal"
                :config="birthDateConfig"
                :error-messages="errors[`tanggal_lahir.${item.no}`]"
              />
              <AppTextField
                v-else
                v-model="item.tanggal_lahir"
                type="date"
                label="Tanggal lahir"
                :error-messages="errors[`tanggal_lahir.${item.no}`]"
              />
              <AppTextField
                v-model="item.agama"
                label="Agama"
                :error-messages="errors[`agama.${item.no}`]"
              />
            </div>
          </fieldset>
          <fieldset>
            <legend>Alamat dan kontak</legend>
            <div class="ptk-fields">
              <AppTextField
                v-model="item.alamat_jalan"
                class="ptk-wide"
                label="Alamat jalan"
              />
              <div class="ptk-locality ptk-wide">
                <AppTextField
                  v-model="item.rt"
                  label="RT"
                  inputmode="numeric"
                />
                <AppTextField
                  v-model="item.rw"
                  label="RW"
                  inputmode="numeric"
                />
                <AppTextField
                  v-model="item.kodepos"
                  label="Kode pos"
                  inputmode="numeric"
                />
              </div>
              <AppTextField
                v-model="item.desa_kelurahan"
                label="Desa/Kelurahan"
              />
              <AppTextField
                v-model="item.kecamatan"
                label="Kecamatan"
              />
              <AppTextField
                v-model="item.telp_hp"
                label="Nomor telepon"
                type="tel"
              />
              <AppTextField
                v-model="item.email"
                label="Email (opsional)"
                type="email"
                :error-messages="errors[`email.${item.no}`]"
              />
            </div>
          </fieldset>
        </div>
      </div>
      <VCardActions class="ptk-entry__footer">
        <VBtn
          variant="text"
          :disabled="saving"
          @click="isDialogPtk = false"
        >
          Batal
        </VBtn>
        <VBtn
          type="button"
          color="primary"
          variant="flat"
          prepend-icon="tabler-device-floppy"
          :loading="saving"
          :disabled="saving"
          @click="onSubmit"
        >
          Simpan
        </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>
  <VDialog
    :model-value="isNotifVisible"
    max-width="500"
    @update:model-value="onConfirmation"
  >
    <DialogCloseBtn @click="onConfirmation" />
    <VCard>
      <VCardText class="text-center px-5 px-sm-10 py-6">
        <VAvatar
          variant="outlined"
          :color="notif.color"
          class="my-4"
          size="88"
          aria-hidden="true"
        >
          <VIcon
            :icon="(notif.color == 'success') ? 'tabler-checks' : 'tabler-alert-circle'"
            size="38"
          />
        </VAvatar>
        <h1 class="text-h4 mb-4">
          {{ notif.title }}
        </h1>
        <p>{{ notif.text }}</p>
        <VBtn
          prepend-icon="tabler-check"
          color="success"
          @click="onConfirmation"
        >
          Ok
        </VBtn>
      </VCardText>
    </VCard>
  </VDialog>
</template>

<style scoped>
.entry-options,
 .ptk-entry__record,
 .ptk-fields,
 .ptk-locality { display: grid; gap: 1rem; }
.entry-options .v-btn { justify-self: start; }
.ptk-entry { display: flex; flex-direction: column; min-block-size: 0; }

.ptk-entry__header,
 .ptk-entry__footer { display: flex; flex: none; align-items: center; gap: 0.75rem; padding-block: 0.625rem; padding-inline: clamp(1rem, 4vw, 1.5rem); }
.ptk-entry__header { justify-content: space-between; border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }
.ptk-entry__footer { justify-content: flex-end; border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); padding-block-end: max(0.625rem, env(safe-area-inset-bottom)); }

.ptk-entry__body,
 .ptk-preview { flex: 1 1 auto; min-block-size: 0; }
.ptk-entry__body { overflow: auto; overscroll-behavior: contain; padding-block: 1.25rem; padding-inline: clamp(1rem, 4vw, 1.5rem); }
.ptk-entry__record + .ptk-entry__record { margin-block-start: 2rem; }
.ptk-entry fieldset { padding: 0; border: 0; min-inline-size: 0; }
.ptk-entry legend { color: rgb(var(--v-theme-on-surface)); font-weight: 600; margin-block-end: 0.75rem; }

.ptk-fields > *,
 .ptk-locality > * { min-inline-size: 0; }
.ptk-locality { grid-template-columns: 1fr 1fr 2fr; }

@media (min-width: 600px) {
  .ptk-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .ptk-wide { grid-column: 1 / -1; }
}

@media (max-width: 599.98px) {
  .ptk-entry__footer .v-btn { min-block-size: 44px; }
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

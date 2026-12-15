<script setup>
import { labelRombel } from '@/utils/rombel'
import { unikMapel } from '@/utils/mapel'

const props = defineProps({
  resetForm: {
    type: Boolean,
    required: true,
  },
  arrayData: {
    type: Object,
    required: true,
  },
  loading: {
    type: Object,
    required: true,
  },
  form: {
    type: Object,
    required: true,
  },
  errors: {
    type: Object,
    required: true,
  },
  showMapel: {
    type: Boolean,
    default: true,
  },
  showPd: {
    type: Boolean,
    default: false,
  },
  isKunci: {
    type: Boolean,
    default: false,
  },

  // Rombongan belajar boleh dipilih lebih dari satu (guru mengajar beberapa kelas).
  multipleRombel: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits([
  'update:form',
  'tingkat',
  'rombongan_belajar_id',
  'pembelajaran_id',
  'peserta_didik_id',
])

const formId = useId()

const changeFormTingkat = val => {
  emit('update:form', {
    tingkat: val,
    rombongan_belajar_id: props.form.rombongan_belajar_id,
    pembelajaran_id: props.form.pembelajaran_id,
    mata_pelajaran_id: props.form.mata_pelajaran_id,
    peserta_didik_id: props.form.peserta_didik_id,
    anggota_rombel_id: props.form.anggota_rombel_id,
  })
  emit('tingkat', val)
}

const changeFormRombel = val => {
  emit('update:form', {
    tingkat: props.form.tingkat,
    rombongan_belajar_id: props.multipleRombel ? null : val,
    rombongan_belajar_ids: props.multipleRombel ? val : null,
    pembelajaran_id: null,
    mata_pelajaran_id: props.form.mata_pelajaran_id,
    peserta_didik_id: props.form.peserta_didik_id,
    anggota_rombel_id: props.form.anggota_rombel_id,
  })
  emit('rombongan_belajar_id', val)
}

const changeMapel = val => {
  emit('update:form', {
    tingkat: props.form.tingkat,
    rombongan_belajar_id: props.form.rombongan_belajar_id,
    pembelajaran_id: val?.pembelajaran_id,
    mata_pelajaran_id: val?.mata_pelajaran_id,
    peserta_didik_id: props.form.peserta_didik_id,
    anggota_rombel_id: props.form.anggota_rombel_id,
  })
  emit('pembelajaran_id', val)
}

const changePd = val => {
  emit('update:form', {
    tingkat: props.form.tingkat,
    rombongan_belajar_id: props.form.rombongan_belajar_id,
    pembelajaran_id: props.form.pembelajaran_id,
    mata_pelajaran_id: props.form.mata_pelajaran_id,
    peserta_didik_id: val.peserta_didik_id,
    anggota_rombel_id: val.anggota_rombel?.anggota_rombel_id,
  })
  emit('peserta_didik_id', val)
}

const defaultValue = ref({
  tingkat: null,
  rombongan_belajar_id: null,
  pembelajaran_id: null,
  mata_pelajaran_id: null,
  peserta_didik_id: null,
})

// VSelect multiple butuh array; nilai null dari state awal akan membuat chip rusak.
const rombelValue = computed({
  get: () => defaultValue.value.rombongan_belajar_id ?? (props.multipleRombel ? [] : null),
  set: val => { defaultValue.value.rombongan_belajar_id = val },
})

const rombelItems = computed(() => (props.arrayData.rombel ?? []).map(item => ({
  ...item,
  title: labelRombel(item),
})))

// Satu mapel bisa punya beberapa baris pembelajaran dalam satu rombel (PKL: induk + satu per guru
// pembimbing). Dropdown hanya butuh satu entri per mapel.
const mapelItems = computed(() => unikMapel(props.arrayData.mapel ?? []))

watch(() => props.resetForm, (newValue, oldValue) => {
  console.log(newValue, oldValue)
  if (newValue) {
    defaultValue.value = {
      tingkat: null,
      rombongan_belajar_id: null,
      pembelajaran_id: null,
      mata_pelajaran_id: null,
      peserta_didik_id: null,
    }
  }
})
watch(() => props.form.rombongan_belajar_id, (newValue, oldValue) => {
  if (!newValue && oldValue) {
    defaultValue.value.rombongan_belajar_id = null
  }
})

// Mode multiple: induk mengosongkan daftar lewat rombongan_belajar_ids, bukan id tunggal.
watch(() => props.form.rombongan_belajar_ids, newValue => {
  if (Array.isArray(newValue) && !newValue.length) {
    defaultValue.value.rombongan_belajar_id = []
  }
})
watch(() => props.form.pembelajaran_id, (newValue, oldValue) => {
  if (!newValue && oldValue) {
    defaultValue.value.pembelajaran_id = null
  }
})
</script>

<template>
  <VCol cols="12">
    <VRow no-gutters>
      <VCol
        cols="12"
        md="3"
        class="d-flex align-items-center"
      >
        <label
          class="v-label text-body-2 text-high-emphasis"
          :for="`app-text-field-${formId}-semester`"
        >Tahun Pelajaran</label>
      </VCol>
      <VCol
        cols="12"
        md="9"
      >
        <AppTextField
          :id="`${formId}-semester`"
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
          :for="`app-select-${formId}-tingkat`"
        >Tingkat Kelas</label>
      </VCol>
      <VCol
        cols="12"
        md="9"
      >
        <AppSelect
          :id="`${formId}-tingkat`"
          v-model="defaultValue.tingkat"
          placeholder="== Pilih Tingkat kelas =="
          :items="tingkatKelas"
          clearable
          clear-icon="tabler-x"
          :error-messages="props.errors.tingkat"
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
          :for="`app-select-${formId}-rombel`"
        >Rombongan Belajar</label>
      </VCol>
      <VCol
        cols="12"
        md="9"
      >
        <AppSelect
          :id="`${formId}-rombel`"
          v-model="rombelValue"
          :placeholder="props.multipleRombel ? '== Pilih satu atau beberapa Rombongan Belajar ==' : '== Pilih Rombongan Belajar == '"
          :items="rombelItems"
          :multiple="props.multipleRombel"
          :chips="props.multipleRombel"
          clearable
          clear-icon="tabler-x"
          item-value="rombongan_belajar_id"
          item-title="title"
          :loading="props.loading.rombel"
          :disabled="props.loading.rombel"
          :error-messages="props.errors.rombongan_belajar_id"
          @update:model-value="changeFormRombel"
        />
      </VCol>
    </VRow>
  </VCol>
  <VCol
    v-if="props.showMapel"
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
          :for="`app-select-${formId}-mapel`"
        >Mata Pelajaran</label>
      </VCol>
      <VCol
        cols="12"
        md="9"
      >
        <AppSelect
          :id="`${formId}-mapel`"
          v-model="defaultValue.pembelajaran_id"
          placeholder="== Pilih Mata Pelajaran =="
          :items="mapelItems"
          clearable
          clear-icon="tabler-x"
          item-value="pembelajaran_id"
          item-title="nama_mata_pelajaran"
          :loading="props.loading.mapel"
          :disabled="props.loading.mapel || props.isKunci"
          :error-messages="props.errors.mata_pelajaran_id"
          return-object
          @update:model-value="changeMapel"
        />
      </VCol>
    </VRow>
  </VCol>
  <VCol
    v-if="props.showPd"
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
          :for="`app-autocomplete-${formId}-pd`"
        >Peserta Didik</label>
      </VCol>
      <VCol
        cols="12"
        md="9"
      >
        <AppAutocomplete
          :id="`${formId}-pd`"
          v-model="defaultValue.peserta_didik_id"
          placeholder="== Pilih Peserta Didik =="
          :items="props.arrayData.siswa"
          clearable
          clear-icon="tabler-x"
          item-value="peserta_didik_id"
          item-title="nama"
          :loading="props.loading.siswa"
          :disabled="props.loading.siswa"
          :error-messages="props.errors.peserta_didik_id"
          return-object
          @update:model-value="changePd"
        />
      </VCol>
    </VRow>
  </VCol>
</template>

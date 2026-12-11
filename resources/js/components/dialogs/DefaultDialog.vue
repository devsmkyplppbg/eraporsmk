<script setup>
const props = defineProps({
  isDialogVisible: {
    type: Boolean,
    required: true,
  },
  onDecision: {
    type: Function,
    required: true,
  },
  dialogTitle: {
    type: String,
    required: true,
  },
  dialogWith: {
    type: String,
    default: '90%',
  },
  isSubmitBtn: {
    type: Boolean,
    required: false,
    default: true,
  },
})
const confirmed = ref(false)
const gagal = ref(false)
const emit = defineEmits([
  'update:isDialogVisible',
])
const onConfirmation = async () => {
  if (confirmed.value) return
  confirmed.value = true
  gagal.value = false
  try {
    await props.onDecision(true)
  } catch {
    gagal.value = true
  } finally {
    confirmed.value = false
  }
}

const onCancel = () => {
  if (confirmed.value) return
  props.onDecision(false)
  emit('update:isDialogVisible', false)
}
watch(() => props.isDialogVisible, () => { gagal.value = false })
</script>

<template>
  <VDialog scrollable content-class="scrollable-dialog" :max-width="props.dialogWith"
    :model-value="props.isDialogVisible" :persistent="confirmed" @update:model-value="onCancel">
    <DialogCloseBtn :disabled="confirmed" @click="onCancel" />
    <VCard style="position: relative;">
      <VCardItem class="pb-5">
        <VCardTitle>{{ props.dialogTitle }}</VCardTitle>
      </VCardItem>
      <VDivider />
      <VCardText>
        <VAlert v-if="gagal" type="error" variant="tonal" class="mb-4" role="alert">Permintaan tidak selesai. Periksa isian dan koneksi, lalu coba lagi.</VAlert>
        <slot name="content" />
      </VCardText>
      <slot name="table" />
      <VDivider />
      <VCardText class="d-flex justify-end flex-wrap gap-3 pt-5 overflow-visible">
        <VBtn prepend-icon="tabler-x" color="secondary" variant="tonal" @click="onCancel" :loading="confirmed" :disabled="confirmed">
          Tutup
        </VBtn>
        <VBtn prepend-icon="tabler-device-floppy" variant="elevated" @click="onConfirmation" :loading="confirmed" :disabled="confirmed"
          v-if="props.isSubmitBtn">
          Simpan
        </VBtn>
      </VCardText>
      <v-overlay v-model="confirmed" contained persistent scroll-strategy="none" class="align-center justify-center">
        <v-progress-circular color="primary" size="64" indeterminate></v-progress-circular>
      </v-overlay>
    </VCard>
  </VDialog>
</template>

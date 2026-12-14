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

const emit = defineEmits([
  'update:isDialogVisible',
])

const confirmed = ref(false)
const gagal = ref(false)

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
  <VDialog
    scrollable
    content-class="scrollable-dialog"
    :max-width="props.dialogWith"
    :model-value="props.isDialogVisible"
    :persistent="confirmed"
    @update:model-value="onCancel"
  >
    <DialogCloseBtn
      :disabled="confirmed"
      @click="onCancel"
    />
    <VCard style="position: relative;">
      <VCardItem class="pb-5">
        <VCardTitle>{{ props.dialogTitle }}</VCardTitle>
      </VCardItem>
      <VDivider />
      <VCardText>
        <VAlert
          v-if="gagal"
          type="error"
          variant="tonal"
          class="mb-4"
          role="alert"
        >
          Permintaan tidak selesai. Periksa isian dan koneksi, lalu coba lagi.
        </VAlert>
        <slot name="content" />
      </VCardText>
      <VCardText
        v-if="$slots.table"
        class="pt-0"
        style="max-height: 55vh; overflow-y: auto;"
      >
        <slot name="table" />
      </VCardText>
      <VDivider />
      <VCardText class="d-flex justify-end flex-wrap gap-3 pt-5">
        <VBtn
          prepend-icon="tabler-x"
          color="secondary"
          variant="flat"
          :loading="confirmed"
          :disabled="confirmed"
          @click="onCancel"
        >
          Tutup
        </VBtn>
        <VBtn
          v-if="props.isSubmitBtn"
          prepend-icon="tabler-device-floppy"
          variant="elevated"
          :loading="confirmed"
          :disabled="confirmed"
          @click="onConfirmation"
        >
          Simpan
        </VBtn>
      </VCardText>
      <VOverlay
        v-model="confirmed"
        contained
        persistent
        scroll-strategy="none"
        class="align-center justify-center"
      >
        <VProgressCircular
          color="primary"
          size="64"
          indeterminate
        />
      </VOverlay>
    </VCard>
  </VDialog>
</template>

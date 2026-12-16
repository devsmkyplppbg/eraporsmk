<script setup>
const props = defineProps({
  confirmationQuestion: {
    type: String,
    required: true,
  },
  confirmationText: {
    type: String,
    required: true,
  },
  isDialogVisible: {
    type: Boolean,
    required: true,
  },
  isNotifVisible: {
    type: Boolean,
    required: true,
  },
  confirmTitle: {
    type: String,
    required: true,
  },
  confirmMsg: {
    type: String,
    required: true,
  },
  confirmColor: {
    type: String,
    required: true,
  },
  closeLoading: {
    type: Boolean,
    required: false,
    default: false,
  },
})

const emit = defineEmits([
  'update:isDialogVisible',
  'update:isNotifVisible',
  'confirm',
  'close',
])

const confirmed = ref(false)
const titleId = useId()

const updateModelValue = val => {
  emit('update:isDialogVisible', val)
}

const updateNotifValue = val => {
  emit('update:isNotifVisible', val)
}

const onConfirmation = () => {
  emit('confirm', true)
  updateModelValue(false)
  confirmed.value = true
}

const onCancel = () => {
  //emit('confirm', false)
  emit('update:isDialogVisible', false)
}

const closeConfirm = () => {
  updateNotifValue(false)
  confirmed.value = false
  emit('close', true)
}

watch(props, () => {
  if (props.closeLoading) {
    confirmed.value = false
  }
})
</script>

<template>
  <VDialog
    max-width="500"
    :aria-labelledby="titleId"
    :model-value="props.isDialogVisible"
    @update:model-value="updateModelValue"
  >
    <DialogCloseBtn @click="onCancel" />
    <VCard
      class="dialog-notice"
      data-tone="warning"
    >
      <header class="dialog-notice__head">
        <span
          class="dialog-notice__symbol"
          aria-hidden="true"
        ><VIcon
          icon="tabler-alert-triangle"
          size="26"
        /></span>
        <h2
          :id="titleId"
          class="dialog-notice__title"
        >
          {{ props.confirmationQuestion }}
        </h2>
      </header>
      <VCardText>{{ props.confirmationText }}</VCardText>
      <VCardActions>
        <VBtn
          prepend-icon="tabler-x"
          color="secondary"
          variant="flat"
          @click="onCancel"
        >
          Batal
        </VBtn>
        <VBtn
          prepend-icon="tabler-check"
          variant="elevated"
          color="error"
          @click="onConfirmation"
        >
          Yakin!
        </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>

  <VDialog
    v-model="confirmed"
    persistent
    width="300"
  >
    <VCard color="primary">
      <VCardText
        class="pt-3"
        role="status"
      >
        Mohon menunggu...
        <VProgressLinear
          indeterminate
          bg-color="rgba(var(--v-theme-surface), 0.1)"
          :height="8"
          class="mb-0 mt-4"
        />
      </VCardText>
    </VCard>
  </VDialog>
  <AlertDialog
    :is-dialog-visible="props.isNotifVisible"
    :confirm-color="props.confirmColor"
    :confirm-title="props.confirmTitle"
    :confirm-msg="props.confirmMsg"
    @confirm="closeConfirm"
  />
</template>

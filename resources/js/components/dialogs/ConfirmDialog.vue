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
    :model-value="props.isDialogVisible"
    @update:model-value="updateModelValue"
  >
    <DialogCloseBtn @click="onCancel" />
    <VCard class="text-center px-2 px-sm-10 py-6">
      <VCardText>
        <VAvatar
          color="warning"
          variant="outlined"
          size="88"
          class="my-4"
          aria-hidden="true"
        >
          <span class="text-5xl">!</span>
        </VAvatar>

        <h6 class="text-lg font-weight-medium">
          {{ props.confirmationQuestion }}
        </h6>
        <p>{{ props.confirmationText }}</p>
      </VCardText>

      <VCardText class="d-flex flex-wrap align-center justify-center gap-2">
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
      </VCardText>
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
  <VDialog
    :model-value="props.isNotifVisible"
    max-width="500"
    @update:model-value="closeConfirm"
  >
    <DialogCloseBtn @click="closeConfirm" />
    <VCard>
      <VCardText class="text-center px-5 px-sm-10 py-6">
        <VAvatar
          :color="props.confirmColor"
          variant="outlined"
          size="88"
          class="my-4"
          aria-hidden="true"
        >
          <VIcon
            :icon="props.confirmColor == 'success' ? 'tabler-checks' : 'tabler-alert-circle'"
            size="38"
          />
        </VAvatar>
        <h1 class="text-h4 mb-4">
          {{ props.confirmTitle }}
        </h1>
        <p>{{ props.confirmMsg }}</p>
        <VBtn
          prepend-icon="tabler-check"
          color="success"
          @click="closeConfirm"
        >
          Ok
        </VBtn>
      </VCardText>
    </VCard>
  </VDialog>
</template>

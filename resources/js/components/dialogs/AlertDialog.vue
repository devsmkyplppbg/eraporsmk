<script setup>
const props = defineProps({
  isDialogVisible: {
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
})

const emit = defineEmits([
  'update:isDialogVisible',
  'confirm',
])

const titleId = useId()

const tone = computed(() => {
  if (props.confirmColor === 'danger') return 'error'

  return ['success', 'error', 'warning'].includes(props.confirmColor) ? props.confirmColor : 'info'
})

const icons = { success: 'tabler-circle-check', error: 'tabler-alert-circle', warning: 'tabler-alert-triangle', info: 'tabler-info-circle' }

const updateModelValue = val => {
  emit('update:isDialogVisible', val)
}

const onConfirmation = () => {
  emit('confirm', true)
  updateModelValue(false)
}
</script>

<template>
  <VDialog
    :model-value="props.isDialogVisible"
    max-width="500"
    :aria-labelledby="titleId"
    @update:model-value="onConfirmation"
  >
    <DialogCloseBtn @click="onConfirmation" />
    <VCard
      class="dialog-notice"
      :data-tone="tone"
    >
      <header class="dialog-notice__head">
        <span
          class="dialog-notice__symbol"
          aria-hidden="true"
        ><VIcon
          :icon="icons[tone]"
          size="26"
        /></span>
        <h2
          :id="titleId"
          class="dialog-notice__title"
        >
          {{ props.confirmTitle }}
        </h2>
      </header>
      <VCardText>{{ props.confirmMsg }}</VCardText>
      <VCardActions>
        <VBtn
          color="primary"
          variant="flat"
          prepend-icon="tabler-check"
          @click="onConfirmation"
        >
          OK
        </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>
</template>

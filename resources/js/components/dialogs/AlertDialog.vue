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
    @update:model-value="onConfirmation"
  >
    <DialogCloseBtn @click="onConfirmation" />
    <VCard>
      <VCardText class="text-center px-5 px-sm-10 py-6">
        <VAvatar
          variant="outlined"
          :color="props.confirmColor"
          size="88"
          class="my-4"
          aria-hidden="true"
        >
          <VIcon
            :icon="(props.confirmColor == 'success') ? 'tabler-checks' : 'tabler-alert-circle'"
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
          @click="onConfirmation"
        >
          Ok
        </VBtn>
      </VCardText>
    </VCard>
  </VDialog>
</template>

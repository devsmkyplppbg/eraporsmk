<script setup>
const props = defineProps({
  isDialogVisible: {
    type: Boolean,
    required: true,
  },
})
</script>

<template>
  <VDialog
    :model-value="props.isDialogVisible"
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
</template>

<script setup>
const props = defineProps({
  icon: {
    type: String,
    required: false,
    default: 'tabler-x',
  },
  iconSize: {
    type: String,
    required: false,
    default: '24',
  },
})
</script>

<template>
  <IconBtn
    type="button"
    aria-label="Tutup dialog"
    title="Tutup"
    color="surface"
    variant="flat"
    size="44"
    class="v-dialog-close-btn"
  >
    <VIcon
      :icon="props.icon"
      :size="props.iconSize"
    />
  </IconBtn>
</template>

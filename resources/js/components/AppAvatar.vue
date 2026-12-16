<script setup>
import { avatarSource } from '@/utils/avatarSource'

const props = defineProps({
  photo: { type: String, default: null },
  name: { type: String, default: '' },
  sex: { type: String, default: '' },
  size: { type: [Number, String], default: 40 },
  rounded: { type: [Boolean, String], default: 'circle' },
})

const failedPhoto = ref('')
const src = computed(() => avatarSource(props.photo, props.sex, failedPhoto.value))

const onPhotoError = event => {
  const failed = event.currentTarget.getAttribute('src')
  if (typeof props.photo === 'string' && failed === props.photo.trim()) failedPhoto.value = failed
}
</script>

<template>
  <VAvatar
    :size="size"
    :rounded="rounded"
    class="person-avatar"
  >
    <img
      :key="src"
      :src="src"
      :alt="name || ''"
      decoding="async"
      @error="onPhotoError"
    >
    <slot />
  </VAvatar>
</template>

<style scoped>
.person-avatar {
  flex-shrink: 0;
  outline: 1px solid rgba(var(--v-theme-on-surface), var(--v-border-opacity));
  outline-offset: -1px;
}

.person-avatar img {
  display: block;
  block-size: 100%;
  inline-size: 100%;
  object-fit: cover;
}
</style>

<script setup>
const props = defineProps({
  item: {
    type: Object,
    default: null,
  },
})
</script>

<template>
  <div
    v-if="item"
    class="d-flex align-center gap-x-4"
  >
    <AppAvatar
      :photo="item.photo"
      :name="item.nama_lengkap"
      :sex="item.jenis_kelamin"
    />
    <div class="d-flex flex-column">
      <h6 class="text-base">
        {{ item.nama_lengkap }}
      </h6>
      <div class="text-sm">
        {{ item.email }}
      </div>
    </div>
  </div>
  <span
    v-else
    class="text-medium-emphasis"
  >Belum ditetapkan</span>
</template>

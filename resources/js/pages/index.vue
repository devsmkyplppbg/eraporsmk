<script setup>
import Administrator from '@/views/dashboard/Administrator.vue'
import Guru from '@/views/dashboard/Guru.vue'
import Siswa from '@/views/dashboard/Siswa.vue'

definePage({
  meta: {
    action: 'read',
    subject: 'Web',
    title: 'Beranda',
  },
})
</script>

<template>
  <div class="home-page">
    <h1 class="d-sr-only">
      Beranda
    </h1>
    <template v-if="$can('read', 'Administrator') || $can('read', 'TataUsaha')">
      <Administrator />
    </template>
    <template v-if="$can('read', 'Guru')">
      <Guru />
    </template>
    <template v-if="$can('read', 'Siswa')">
      <Siswa />
    </template>
    <p
      v-if="$semester?.nama"
      class="ma-0 text-body-2 text-medium-emphasis"
    >
      Semester: {{ $semester.nama }}
    </p>
  </div>
</template>

<style scoped>
.home-page { display: grid; gap: 1rem; grid-template-columns: minmax(0, 1fr); }
</style>

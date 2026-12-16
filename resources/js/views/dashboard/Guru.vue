<script setup>
import CardPembelajaran from './CardPembelajaran.vue'

defineProps({ showSubjects: { type: Boolean, default: true } })
</script>

<template>
  <section aria-label="Pembelajaran semester ini">
    <header class="teacher-heading">
      <h2 class="text-h5 mb-0">
        Pembelajaran semester ini
      </h2>
      <p
        v-if="$semester.nama"
        class="text-body-2 ma-0"
      >
        {{ $semester.nama }}
      </p>
    </header>
    <VRow>
      <VCol
        v-if="showSubjects"
        cols="12"
      >
        <CardPembelajaran
          card-title="Mata pelajaran yang diampu"
          card-url="/dashboard"
        />
      </VCol>
      <VCol
        v-if="$can('read', 'Wali')"
        cols="12"
      >
        <CardPembelajaran
          card-title="Rombongan belajar wali kelas"
          card-url="/dashboard/wali"
          card-sub-title
        />
      </VCol>
      <VCol
        v-if="$can('read', 'Pilihan')"
        cols="12"
      >
        <CardPembelajaran
          card-title="Rombongan belajar mata pelajaran pilihan"
          card-url="/dashboard/wali-matpil"
          card-sub-title
        />
      </VCol>
    </VRow>
  </section>
</template>

<style scoped>
.teacher-heading { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 0.375rem 1rem; margin-block-end: 1rem; }
.teacher-heading p { color: rgb(var(--v-action-primary)); }
</style>

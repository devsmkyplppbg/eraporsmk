<script setup>
import CardPembelajaran from './CardPembelajaran.vue'
import DashboardHeading from './DashboardHeading.vue'

defineProps({ showSubjects: { type: Boolean, default: true } })
</script>

<template>
  <section aria-label="Pembelajaran semester ini">
    <DashboardHeading
      title="Pembelajaran semester ini"
      :semester="showSubjects ? $semester.nama : ''"
      class="teacher-heading"
    />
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
.teacher-heading { border: var(--home-line); border-radius: var(--v-border-radius, 6px); margin-block-end: var(--home-gap); }
</style>

<script setup>
import CardPembelajaran from './CardPembelajaran.vue'
</script>

<template>
  <div>
    <VRow>
      <VCol cols="12">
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
  </div>
</template>

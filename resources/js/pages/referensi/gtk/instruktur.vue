<script setup>
import Ptk from '@/views/referensi/Ptk.vue'

definePage({
  meta: {
    action: 'read',
    subject: 'Ref_Guru',
    title: 'Data Instruktur',
  },
})
</script>

<template>
  <Ptk
    data="instruktur"
    title-card="Data Instruktur"
    add-btn
  />
</template>

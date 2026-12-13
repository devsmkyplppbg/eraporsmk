<script setup>
import Ptk from '@/views/referensi/Ptk.vue'

definePage({
  meta: {
    action: 'read',
    subject: 'Ref_Guru',
    title: 'Data Asesor',
  },
})
</script>

<template>
  <Ptk
    data="asesor"
    title-card="Data Asesor"
    add-btn
  />
</template>

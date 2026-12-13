<script setup>
import Administrator from '@/views/dashboard/Administrator.vue';
import Guru from '@/views/dashboard/Guru.vue';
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
    <header class="home-heading">
      <h1 class="text-h5"><VIcon icon="tabler-home" size="20" aria-hidden="true" />Beranda</h1>
      <span v-if="$semester?.nama" class="home-period text-body-2">
        <VIcon icon="tabler-calendar" size="16" aria-hidden="true" />{{ $semester.nama }}
      </span>
    </header>
    <template v-if="$can('read', 'Administrator') || $can('read', 'TataUsaha')">
      <Administrator />
    </template>
    <template v-if="$can('read', 'Guru')">
      <Guru />
    </template>
  </div>
</template>

<style scoped>
.home-page { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; }
.home-heading { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.25rem 1rem; }
.home-heading h1 { display: flex; align-items: center; gap: 0.625rem; margin: 0; }
.home-heading h1 .v-icon { color: rgb(var(--v-action-primary)); }
.home-period { display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; border-radius: var(--v-border-radius, 6px); background: rgba(var(--v-theme-primary), 0.075); color: rgb(var(--v-action-primary)); }
</style>

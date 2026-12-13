<script setup>
definePage({
  meta: {
    action: 'read',
    subject: 'Web',
    title: 'Pusat Unduhan',
  },
})
const loadingBody = ref(true)
const data = shallowRef(null)
async function fetchData() {
  loadingBody.value = true
  try {
    const response = await $api('/setting/unduhan')
    data.value = response.data
  } catch {
    data.value = null
  } finally {
    loadingBody.value = false
  }
}
onMounted(fetchData)
</script>
<template>
  <div>
    <VCard>
      <VCardItem class="pb-4">
        <VCardTitle>Pusat Unduhan</VCardTitle>
      </VCardItem>
      <VDivider />
      <VCardText v-if="loadingBody" role="status">
        <VProgressLinear indeterminate aria-label="Memuat daftar unduhan" />
      </VCardText>
      <VCardText v-else-if="data === null" role="alert">
        <p>Daftar unduhan belum dapat dimuat.</p>
        <VBtn variant="outlined" prepend-icon="tabler-refresh" @click="fetchData">Coba lagi</VBtn>
      </VCardText>
      <VCardText v-else class="unduhan-content" v-html="data" />
    </VCard>
  </div>
</template>

<style scoped>
.unduhan-content :deep(.download-section + .download-section) { margin-block-start: 1.5rem; }
.unduhan-content :deep(h2) { margin: 0 0 0.5rem; font-size: 1rem; line-height: 1.5; color: rgb(var(--area-ink)); }
.unduhan-content :deep(ul) { display: grid; margin: 0; padding: 0; list-style: none; }
.unduhan-content :deep(li) { min-inline-size: 0; border-block-start: thin solid var(--area-line); }
.unduhan-content :deep(a) { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; min-block-size: 2.75rem; padding: 0.5rem 0.25rem; color: rgb(var(--v-action-primary)); line-height: 1.45; overflow-wrap: anywhere; text-underline-offset: 0.18em; }
.unduhan-content :deep(a:is(:hover, :focus-visible)) { background: var(--area-wash); text-decoration: underline; }
.unduhan-content :deep(.tabler-external-link) { flex: none; inline-size: 1rem; block-size: 1rem; }
@media (min-width: 720px) {
  .unduhan-content :deep(ul) { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 1.5rem; }
}
</style>

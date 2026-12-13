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
      <VCardText
        v-if="loadingBody"
        role="status"
      >
        <VProgressLinear
          indeterminate
          aria-label="Memuat daftar unduhan"
        />
      </VCardText>
      <VCardText
        v-else-if="data === null"
        role="alert"
      >
        <p>Daftar unduhan belum dapat dimuat.</p>
        <VBtn
          variant="outlined"
          prepend-icon="tabler-refresh"
          @click="fetchData"
        >
          Coba lagi
        </VBtn>
      </VCardText>
      <VCardText
        v-else
        class="unduhan-content"
      >
        <!-- eslint-disable-next-line vue/no-v-html -- konten unduhan berasal dari server sendiri -->
        <div v-html="data" />
      </VCardText>
    </VCard>
  </div>
</template>

<style scoped>
.unduhan-content :deep(.download-section + .download-section) { margin-block-start: 1.5rem; }
.unduhan-content :deep(h2) { color: rgb(var(--area-ink)); font-size: 1rem; line-height: 1.5; margin-block: 0 0.5rem; margin-inline: 0; }
.unduhan-content :deep(ul) { display: grid; padding: 0; margin: 0; list-style: none; }
.unduhan-content :deep(li) { border-block-start: thin solid var(--area-line); min-inline-size: 0; }
.unduhan-content :deep(a) { display: flex; align-items: center; justify-content: space-between; color: rgb(var(--v-action-primary)); gap: 0.75rem; line-height: 1.45; min-block-size: 2.75rem; overflow-wrap: anywhere; padding-block: 0.5rem; padding-inline: 0.25rem; text-underline-offset: 0.18em; }
.unduhan-content :deep(a:is(:hover, :focus-visible)) { background: var(--area-wash); text-decoration: underline; }
.unduhan-content :deep(.tabler-external-link) { flex: none; block-size: 1rem; inline-size: 1rem; }

@media (min-width: 720px) {
  .unduhan-content :deep(ul) { column-gap: 1.5rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>

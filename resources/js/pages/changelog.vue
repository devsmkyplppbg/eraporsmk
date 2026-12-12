<script setup>
definePage({ meta: { action: 'read', subject: 'Web', title: 'Daftar Perubahan Aplikasi' } })

const repo = 'devsmkyplppbg/eraporsmk'
const repoUrl = `https://github.com/${repo}`
const perPage = 10
const currentTab = ref('changelog')
const page = ref(1)
const retry = ref(0)
const loading = ref(false)
const failed = ref(false)
const appChangelog = ref('')
const commits = shallowRef([])
const hasNext = ref(false)
const lastPullDate = ref('')
const dateFormat = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' })
const tabs = [
  { name: 'changelog', icon: 'tabler-brand-google-play', title: 'Aplikasi' },
  { name: 'github', icon: 'tabler-brand-github', title: 'GitHub' },
]

watch(currentTab, () => { page.value = 1 })
watch([currentTab, page, retry], async ([tab, currentPage], _, onCleanup) => {
  const request = new AbortController()
  onCleanup(() => request.abort())
  loading.value = true
  failed.value = false
  try {
    const result = await $api(`/setting/${tab}`, {
      query: tab === 'github' ? { page: currentPage, per_page: perPage } : undefined,
      signal: request.signal,
      retry: 0,
    })
    if (request.signal.aborted) return
    if (tab === 'github') {
      commits.value = result.data
      hasNext.value = result.has_next
    } else {
      appChangelog.value = result.data
    }
    lastPullDate.value = result.lastPullDate
  } catch {
    if (!request.signal.aborted) failed.value = true
  } finally {
    if (!request.signal.aborted) loading.value = false
  }
}, { immediate: true })
</script>

<template>
  <VCard>
    <VCardItem class="pb-4">
      <VCardTitle>Daftar Perubahan Aplikasi</VCardTitle>
      <template v-if="lastPullDate" #append>
        <span class="text-medium-emphasis text-subtitle-2">Git Pull terakhir: {{ lastPullDate }}</span>
      </template>
    </VCardItem>
    <VDivider />
    <VTabs v-model="currentTab" grow stacked>
      <VTab v-for="tab in tabs" :key="tab.name" :value="tab.name">
        <VIcon :icon="tab.icon" class="mb-2" />{{ tab.title }}
      </VTab>
    </VTabs>
    <VCardText v-if="currentTab === 'github'" class="pb-0">
      <a :href="`${repoUrl}/commits/main/`" target="_blank" rel="noopener noreferrer">{{ repo }}</a> · main
    </VCardText>
    <VCardText v-if="loading" class="text-center" role="status">
      <VProgressCircular indeterminate aria-label="Memuat riwayat perubahan" />
    </VCardText>
    <VCardText v-else-if="failed" role="alert">
      <p>{{ currentTab === 'github' ? 'Riwayat commit GitHub belum dapat dimuat.' : 'Daftar perubahan belum dapat dimuat.' }}</p>
      <VBtn variant="outlined" @click="retry++">Coba lagi</VBtn>
    </VCardText>
    <VCardText v-else-if="currentTab === 'changelog'" class="app-changelog" v-html="appChangelog" />
    <VTable v-else>
      <thead>
        <tr><th class="text-center">No.</th><th>Tanggal</th><th>Commit</th><th>Penulis</th></tr>
      </thead>
      <tbody>
        <tr v-for="(commit, index) in commits" :key="commit.sha">
          <td class="text-center">{{ (page - 1) * perPage + index + 1 }}</td>
          <td><time :datetime="commit.date">{{ dateFormat.format(new Date(commit.date)) }}</time></td>
          <td class="py-2">
            <a :href="`${repoUrl}/commit/${commit.sha}`" target="_blank" rel="noopener noreferrer">{{ commit.sha.slice(0, 7) }}</a>
            <div class="commit-message">{{ commit.message }}</div>
          </td>
          <td>{{ commit.author }}</td>
        </tr>
        <tr v-if="!commits.length"><td colspan="4" class="text-center">Tidak ada commit pada halaman ini.</td></tr>
      </tbody>
    </VTable>
    <VCardActions v-if="currentTab === 'github' && (page > 1 || (!failed && hasNext))" class="justify-center flex-wrap gap-2">
      <VBtn variant="text" prepend-icon="tabler-arrow-left" :disabled="loading || page <= 1" @click="page--">Sebelumnya</VBtn>
      <span class="text-body-2">Halaman {{ page }}</span>
      <VBtn variant="text" append-icon="tabler-arrow-right" :disabled="loading || failed || !hasNext" @click="page++">Berikutnya</VBtn>
    </VCardActions>
  </VCard>
</template>

<style scoped>
.commit-message { white-space: pre-line; overflow-wrap: anywhere; }
.app-changelog :deep(h3) { margin-block-end: 0.625rem; }
.app-changelog :deep(ol) { margin: 0 1.25rem 1.25rem; }
</style>

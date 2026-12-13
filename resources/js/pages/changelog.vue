<script setup>
definePage({ meta: { action: 'read', subject: 'Web', title: 'Daftar Perubahan Aplikasi' } })

const commitUrl = 'https://github.com/devsmkyplppbg/eraporsmk/commit/'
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
      commits.value = result.data.map(({ sha, message, date, author }) => {
        const split = message.indexOf('\n')
        
        return { sha, date, author, subject: split < 0 ? message : message.slice(0, split), body: split < 0 ? '' : message.slice(split + 1).trim() }
      })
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
      <template
        v-if="lastPullDate"
        #append
      >
        <span class="text-medium-emphasis text-subtitle-2">Git Pull terakhir: {{ lastPullDate }}</span>
      </template>
    </VCardItem>
    <VDivider />
    <VTabs
      v-model="currentTab"
      grow
      stacked
    >
      <VTab
        v-for="tab in tabs"
        :key="tab.name"
        :value="tab.name"
      >
        <VIcon
          :icon="tab.icon"
          class="mb-2"
        />{{ tab.title }}
      </VTab>
    </VTabs>
    <VCardText
      v-if="loading"
      class="text-center"
      role="status"
    >
      <VProgressCircular
        indeterminate
        aria-label="Memuat riwayat perubahan"
      />
    </VCardText>
    <VCardText
      v-else-if="failed"
      role="alert"
    >
      <p>{{ currentTab === 'github' ? 'Riwayat commit GitHub belum dapat dimuat.' : 'Daftar perubahan belum dapat dimuat.' }}</p>
      <VBtn
        variant="outlined"
        @click="retry++"
      >
        Coba lagi
      </VBtn>
    </VCardText>
    <VCardText
      v-else-if="currentTab === 'changelog'"
      class="app-changelog"
    >
      <!-- eslint-disable-next-line vue/no-v-html -- changelog berasal dari server sendiri -->
      <div v-html="appChangelog" />
    </VCardText>
    <ol
      v-else-if="commits.length"
      class="commit-feed"
      :start="(page - 1) * perPage + 1"
      aria-label="Riwayat commit GitHub"
    >
      <li
        v-for="commit in commits"
        :key="commit.sha"
      >
        <div class="commit-record">
          <p class="commit-subject">
            {{ commit.subject }}
          </p>
          <div class="commit-meta">
            <span>{{ commit.author }}</span>
            <time :datetime="commit.date">{{ dateFormat.format(new Date(commit.date)) }}</time>
          </div>
          <a
            class="commit-ref"
            :href="commitUrl + commit.sha"
            target="_blank"
            rel="noopener noreferrer"
            :aria-label="`Lihat commit ${commit.sha.slice(0, 7)} di GitHub`"
          >{{ commit.sha.slice(0, 7) }}</a>
          <details
            v-if="commit.body"
            class="commit-detail"
          >
            <summary>Rincian commit</summary>
            <p>{{ commit.body }}</p>
          </details>
        </div>
      </li>
    </ol>
    <VCardText v-else>
      Tidak ada commit pada halaman ini.
    </VCardText>
    <nav
      v-if="currentTab === 'github' && (page > 1 || (!failed && hasNext))"
      class="commit-pager"
      aria-label="Navigasi riwayat commit"
    >
      <VBtn
        variant="text"
        aria-label="Sebelumnya"
        :disabled="loading || page <= 1"
        @click="page--"
      >
        <VIcon
          icon="tabler-arrow-left"
          size="18"
        /><span class="commit-pager__label">Sebelumnya</span>
      </VBtn>
      <span aria-live="polite">Halaman {{ page }}</span>
      <VBtn
        variant="text"
        aria-label="Berikutnya"
        :disabled="loading || failed || !hasNext"
        @click="page++"
      >
        <span class="commit-pager__label">Berikutnya</span><VIcon
          icon="tabler-arrow-right"
          size="18"
        />
      </VBtn>
    </nav>
  </VCard>
</template>

<style scoped>
.commit-feed { margin: 0; padding-block: 0; padding-inline: calc(clamp(1rem, 3vw, 1.5rem) + 1.75rem) clamp(1rem, 3vw, 1.5rem); }
.commit-feed li { padding-block: 1rem; padding-inline: 0.375rem 0; }
.commit-feed li + li { border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }

.commit-feed li::marker,
 .commit-meta,
 .commit-pager > span { color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity)); font-size: 0.875rem; }
.commit-record { display: grid; align-items: start; gap: 0.25rem 1.25rem; grid-template-areas: "subject ref" "meta ref" "detail detail"; grid-template-columns: minmax(0, 1fr) auto; }
.commit-subject { margin: 0; color: rgb(var(--v-theme-on-surface)); font-weight: 600; grid-area: subject; line-height: 1.45; overflow-wrap: anywhere; }
.commit-meta { display: flex; flex-wrap: wrap; font-variant-numeric: tabular-nums; gap: 0.125rem 1rem; grid-area: meta; overflow-wrap: anywhere; }
.commit-ref { color: rgb(var(--v-action-primary)); font-family: ui-monospace, monospace; grid-area: ref; justify-self: end; text-decoration: underline; text-underline-offset: 0.2em; }
.commit-detail { grid-area: detail; min-inline-size: 0; }
.commit-detail summary { color: rgb(var(--v-action-primary)); cursor: pointer; font-size: 0.875rem; inline-size: fit-content; }
.commit-detail p { margin-block: 0.375rem 0; margin-inline: 0; overflow-wrap: anywhere; white-space: pre-line; }
.commit-pager { display: flex; align-items: center; justify-content: space-between; border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); gap: 0.5rem; padding-block: 0.5rem; padding-inline: 1rem; }
.commit-pager :deep(.v-btn__content) { gap: 0.5rem; }

@media (max-width: 599.98px) {
  .commit-record { align-items: center; column-gap: 0.5rem; grid-template-areas: "subject subject" "meta ref" "detail detail"; }

  .commit-ref,
 .commit-detail summary { line-height: 2.75rem; }
  .commit-pager .v-btn { min-block-size: 44px; min-inline-size: 44px; }
}

@media (max-width: 399.98px) { .commit-pager__label { display: none; } }
.app-changelog :deep(h3) { margin-block-end: 0.625rem; }
.app-changelog :deep(ol) { margin-block: 0 1.25rem; margin-inline: 1.25rem; }
</style>

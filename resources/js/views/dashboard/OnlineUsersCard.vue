<script setup>
const previewSize = 5
const presence = shallowRef(null)
const failed = ref(false)
const expanded = ref(false)
const listId = useId()
const users = computed(() => presence.value?.users ?? [])
const visibleUsers = computed(() => expanded.value || users.value.length <= previewSize ? users.value : users.value.slice(0, previewSize))
const loading = computed(() => !presence.value && !failed.value)
const controller = new AbortController()
let timer
let fetching = false

function initials(name) {
  const parts = (name || '').trim().split(/\s+/)
  
  return ((parts[0][0] || '') + (parts.length > 1 ? parts.at(-1)[0] : '')).toLocaleUpperCase('id-ID') || '?'
}

async function refresh() {
  if (fetching) return
  fetching = true
  try {
    const data = await $api('/presence', {
      query: { periode_aktif: $semester.nama, detail: 1 },
      signal: controller.signal,
    })

    presence.value = data
    failed.value = false
    if (users.value.length <= previewSize) expanded.value = false
  } catch {
    if (!controller.signal.aborted) failed.value = true
  } finally {
    fetching = false
  }
}

onMounted(() => {
  refresh()
  timer = setInterval(refresh, 10000)
})
onBeforeUnmount(() => {
  clearInterval(timer)
  controller.abort()
})
</script>

<template>
  <VCard
    tag="section"
    flat
    aria-label="Pengguna Online"
    class="presence-card"
    :class="{ 'has-activity': presence?.total > 0 && !failed, 'is-stale': failed }"
  >
    <header class="presence-head">
      <div>
        <h2 class="text-h5 mb-0">
          Pengguna Online
        </h2>
        <p class="presence-caption">
          <span
            class="presence-dot"
            aria-hidden="true"
          />{{
            loading ? 'Memuat aktivitas…' : failed ? 'Pembaruan tertunda' : 'Aktif dalam 90 detik terakhir'
          }}
        </p>
      </div>
      <span
        v-if="presence"
        class="presence-count"
      >{{ presence.total }} <small>pengguna</small></span>
    </header>

    <div
      :aria-busy="loading"
      class="presence-body"
    >
      <div
        v-if="loading"
        aria-hidden="true"
        class="presence-loading"
      >
        <VSkeletonLoader
          v-for="n in 2"
          :key="n"
          type="list-item-avatar-two-line"
        />
      </div>
      <template v-else-if="visibleUsers.length">
        <ul
          :id="listId"
          class="presence-list"
          aria-label="Daftar pengguna online"
        >
          <li
            v-for="person in visibleUsers"
            :key="person.user_id"
            class="presence-person"
          >
            <span
              class="presence-initials"
              aria-hidden="true"
            >{{ initials(person.name) }}</span>
            <span class="presence-name">{{ person.name || 'Pengguna tanpa nama' }}</span>
            <span class="presence-role">{{ person.role || 'Peran tidak tersedia' }}</span>
          </li>
        </ul>
        <p
          v-if="(expanded || users.length <= previewSize) && presence.total > users.length"
          class="presence-note"
        >
          Menampilkan {{ users.length }} dari {{ presence.total }} pengguna.
        </p>
      </template>
      <p
        v-else
        class="presence-message"
      >
        {{ failed && !presence ? 'Daftar pengguna belum tersedia.' : presence?.total ? 'Rincian pengguna tidak tersedia.' : 'Belum ada pengguna online.' }}
      </p>
    </div>
    <footer class="presence-footer">
      <span role="status">
        {{ failed
          ? `${presence ? 'Menampilkan data terakhir. ' : ''}Mencoba lagi setiap 10 detik.`
          : 'Diperbarui otomatis setiap 10 detik' }}
      </span>
      <VBtn
        v-if="users.length > previewSize"
        variant="text"
        size="small"
        :aria-expanded="expanded"
        :aria-controls="listId"
        append-icon="tabler-chevron-down"
        @click="expanded = !expanded"
      >
        {{ expanded ? 'Tampilkan lebih sedikit' : `Tampilkan ${users.length - previewSize} lainnya` }}
      </VBtn>
    </footer>
  </VCard>
</template>

<style scoped>
.presence-card {
  border: var(--home-line, thin solid rgba(var(--v-border-color), var(--v-border-opacity)));
  container-type: inline-size;

  --presence-inset: var(--home-inset, 1.25rem);
  --status-tone: var(--v-theme-secondary);
  --status-ink: var(--v-action-secondary);
}
.has-activity { --status-tone: var(--v-theme-success); --status-ink: var(--v-action-success); }
.is-stale { --status-tone: var(--v-theme-warning); --status-ink: var(--v-action-warning); }

.presence-head {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  padding: var(--presence-inset);
  border-block-end: var(--home-line);
  background-color: rgba(var(--status-tone), 0.13);
  gap: 0.5rem 1rem;
  min-block-size: var(--panel-header-min);
}

.presence-caption,
 .presence-role,
 .presence-note,
 .presence-footer {
  color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity));
  font-size: 0.8125rem;
  line-height: 1.4;
}

.presence-caption {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-block: 0.375rem 0;
  margin-inline: 0;
}

.presence-dot {
  flex: none;
  border-radius: 50%;
  background: rgb(var(--status-ink));
  block-size: 0.5rem;
  inline-size: 0.5rem;
}

.presence-footer [aria-expanded="true"] :deep(.v-btn__append .v-icon) { transform: rotate(180deg); }

@media (prefers-reduced-motion: no-preference) {
  .presence-footer [aria-expanded] :deep(.v-btn__append .v-icon) { transition: transform 160ms ease-out; }
  .has-activity .presence-dot { animation: presence-pulse 1.4s ease-out 2; }

  @keyframes presence-pulse { 50% { box-shadow: 0 0 0 0.1875rem rgba(var(--v-theme-success), 0.14); } }
}

.presence-count {
  color: rgb(var(--status-ink));
  font-size: 1.5rem;
  font-variant-numeric: tabular-nums;
  font-weight: 600;
  white-space: nowrap;
}
.presence-count small { font-size: 0.8125rem; font-weight: 400; }

.presence-body { padding-inline: var(--presence-inset); }
.presence-list { padding: 0; margin: 0; list-style: none; }

.presence-person {
  display: grid;
  align-items: center;
  gap: 0 0.75rem;
  grid-template-columns: auto minmax(0, 1fr) auto;
  min-block-size: 3.25rem;
  padding-block: 0.625rem;
}
.presence-person + .presence-person { border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }

.presence-initials {
  display: grid;
  border-radius: 50%;
  background: rgba(var(--v-theme-info), 0.1);
  block-size: 2.25rem;
  color: rgb(var(--v-action-info));
  font-size: 0.8125rem;
  font-weight: 600;
  inline-size: 2.25rem;
  place-items: center;
}
.presence-name { color: rgb(var(--v-theme-on-surface)); font-weight: 500; overflow-wrap: anywhere; }
.presence-role { max-inline-size: 9rem; overflow-wrap: anywhere; }

.presence-message,
 .presence-note { margin: 0; padding-block: 1rem; }
.presence-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  border-block-start: var(--home-line);
  gap: 0.375rem 1rem;
  padding-block: 0.625rem;
  padding-inline: var(--presence-inset);
}

@container (max-width: 26rem) {
  .presence-head {
    display: grid;
    align-content: center;
    gap: 0.25rem 0.5rem;
    grid-template-columns: minmax(0, 1fr) auto;
  }
  .presence-head > div { display: contents; }
  .presence-caption { grid-column: 1 / -1; grid-row: 2; margin: 0; }
  .presence-count { font-size: 1.25rem; grid-column: 2; grid-row: 1; line-height: 1.2; }
  .presence-person { grid-template-columns: auto minmax(0, 1fr); }
  .presence-initials { grid-row: span 2; }
  .presence-role { max-inline-size: none; }
}
</style>

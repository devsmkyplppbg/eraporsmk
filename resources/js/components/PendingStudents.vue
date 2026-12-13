<script setup>
const props = defineProps({
  lesson: { type: Object, required: true },
  semester: { type: Object, required: true },
})

const emit = defineEmits(['count'])
const siswa = ref([])
const loading = ref(true)
const failed = ref(false)
const controller = new AbortController()

async function load() {
  loading.value = true
  failed.value = false
  try {
    const data = await $api('/dashboard/siswa-belum-dinilai', {
      query: {
        pembelajaran_id: props.lesson.pembelajaran_id,
        rombongan_belajar_id: props.lesson.rombongan_belajar_id,
        semester_id: props.semester.semester_id,
      },
      signal: controller.signal,
      retry: 0,
    })

    if (!controller.signal.aborted) {
      siswa.value = data.siswa
      emit('count', data.siswa.length)
    }
  } catch {
    if (!controller.signal.aborted) failed.value = true
  } finally {
    loading.value = false
  }
}
onMounted(load)
onBeforeUnmount(() => controller.abort())
</script>

<template>
  <section
    class="pending-roster"
    :aria-labelledby="`judul-belum-${lesson.pembelajaran_id}`"
  >
    <h3
      :id="`judul-belum-${lesson.pembelajaran_id}`"
      class="text-subtitle-1"
    >
      Siswa yang belum dinilai
    </h3>
    <p class="pending-context">
      {{ lesson.rombel }} · {{ lesson.nama_mata_pelajaran }} · {{ semester.nama }}
    </p>
    <p
      v-if="loading"
      role="status"
    >
      <VProgressCircular
        indeterminate
        size="18"
        width="2"
        class="me-2"
      />Memuat daftar siswa…
    </p>
    <div v-else-if="failed">
      <p role="alert">
        Daftar siswa belum bisa dimuat.
      </p>
      <VBtn
        type="button"
        variant="text"
        color="primary"
        prepend-icon="tabler-refresh"
        @click="load"
      >
        Coba lagi
      </VBtn>
    </div>
    <ol v-else-if="siswa.length">
      <li
        v-for="pd in siswa"
        :key="pd.peserta_didik_id"
      >
        {{ pd.nama }}
      </li>
    </ol>
    <p
      v-else
      role="status"
    >
      Tidak ada siswa yang belum dinilai.
    </p>
  </section>
</template>

<style scoped>
.pending-roster { background-color: rgba(var(--v-theme-primary), 0.035); overflow-wrap: anywhere; padding-block: 0.875rem; padding-inline: 1rem; }

.pending-roster h3,
 .pending-roster p { margin: 0; }
.pending-roster .pending-context { color: rgb(var(--v-action-muted)); font-size: 0.8125rem; margin-block: 0.125rem 0.75rem; }
.pending-roster ol { margin: 0; padding-inline-start: 1.75rem; }
.pending-roster li { padding-block: 0.25rem; padding-inline: 0.25rem; }
.pending-roster li::marker { color: rgb(var(--v-action-muted)); font-variant-numeric: tabular-nums; }
</style>

<script setup>
const route = useRoute()
const daftar = ref([])
const terpilih = ref(null)
const menyimpan = ref(false)

const muat = async () => {
  const response = await useApi(createUrl('/walas/daftar-rombel', {
    query: {
      guru_id: $user.guru_id,
      sekolah_id: $user.sekolah_id,
      semester_id: $semester.semester_id,
    },
  }))

  const data = response.data.value

  daftar.value = (data.data ?? []).map(item => ({
    ...item,
    title: item.jenis_rombel === 16 ? `${item.nama} (Matpel Pilihan)` : item.nama,
  }))
  terpilih.value = data.terpilih ?? null
}


// Wali bisa mengampu beberapa kelas; pilihannya disimpan di session lalu halaman dimuat ulang
// supaya semua data (siswa, nilai, catatan) ikut berganti kelas.
const tampil = computed(() => route.path.startsWith('/walas') && !!$user.guru_id && daftar.value.length > 1)

const pilih = async id => {
  menyimpan.value = true
  try {
    await $api('/walas/pilih-rombel', {
      method: 'POST',
      body: {
        rombongan_belajar_id: id,
        guru_id: $user.guru_id,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
      },
    })
    window.location.reload()
  } finally {
    menyimpan.value = false
  }
}

onMounted(() => {
  if (route.path.startsWith('/walas') && $user.guru_id) muat()
})
watch(() => route.path, path => {
  if (path.startsWith('/walas') && $user.guru_id) muat()
})
</script>

<template>
  <VCard
    v-if="tampil"
    class="mb-4"
  >
    <VCardText class="d-flex flex-column flex-sm-row align-start align-sm-center gap-4">
      <span class="text-body-2 text-high-emphasis">Kelas yang diwalikan</span>
      <AppSelect
        class="pemilih-kelas"
        :model-value="terpilih"
        :items="daftar"
        item-title="title"
        item-value="rombongan_belajar_id"
        :loading="menyimpan"
        hide-details
        @update:model-value="pilih"
      />
    </VCardText>
  </VCard>
</template>

<style scoped>
.pemilih-kelas {
  inline-size: 100%;
  max-inline-size: 22rem;
}

@media (min-width: 600px) {
  .pemilih-kelas {
    inline-size: 22rem;
  }
}
</style>

<script setup>
import Administrator from '@/views/dashboard/Administrator.vue'
import Guru from '@/views/dashboard/Guru.vue'
import Siswa from '@/views/dashboard/Siswa.vue'

const ability = useAbility()
const router = useRouter()
const roles = useCookie('roles')


// Sama dengan urutan respons /dashboard untuk akun yang punya lebih dari satu peran.
const panel = computed(() => {
  if (ability.can('read', 'Administrator') || ability.can('read', 'TataUsaha')) return Administrator
  if (ability.can('read', 'Guru')) return Guru
  if (ability.can('read', 'Siswa')) return Siswa

  return null
})

const showAdditionalClasses = computed(() => panel.value === Administrator && ability.can('read', 'Guru')
  && (ability.can('read', 'Wali') || ability.can('read', 'Pilihan')))

const tugas = [
  ['monitoring-penilaian', 'Monitoring penilaian'],
  ['walas-catatan-walas', 'Catatan wali kelas'],
  ['walas-unduh-legger-matpil', 'Leger mata pelajaran pilihan'],
  ['ukk-perencanaan', 'Perencanaan UKK'],
  ['ukk-penilaian', 'Penilaian UKK'],
  ['projek-penilaian', 'Penilaian projek'],
  ['pkl-penilaian', 'Penilaian PKL'],
  ['nilai-akademik-ekstrakurikuler', 'Nilai ekstrakurikuler'],
]

const pintasan = computed(() => tugas.filter(([name]) => {
  const { action, subject } = router.resolve({ name }).meta

  return action && subject && ability.can(action, subject)
}))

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
    <h1 class="d-sr-only">
      Beranda
    </h1>
    <Component
      :is="panel"
      v-if="panel"
    />
    <Guru
      v-if="showAdditionalClasses"
      :show-subjects="false"
    />
    <VCard
      v-if="!panel || pintasan.length"
      tag="section"
      flat
      border
      class="home-access"
    >
      <h2 class="text-h5 mb-2">
        {{ panel ? 'Menu tugas' : 'Beranda akun' }}
      </h2>
      <template v-if="!panel">
        <p class="text-body-2 mb-3">
          {{ [Array.isArray(roles) ? roles.join(', ') : '', $semester.nama].filter(Boolean).join(' · ') }}
        </p>
        <p
          v-if="$user.peserta_didik_id"
          role="status"
        >
          Akses beranda siswa belum aktif untuk semester ini. Hubungi administrator sekolah untuk memeriksa peran akun.
        </p>
        <p v-else-if="!pintasan.length">
          Belum ada tugas khusus untuk akun ini pada semester yang dipilih. Profil Anda tetap dapat dibuka.
        </p>
      </template>
      <nav
        class="home-links"
        aria-label="Menu beranda"
      >
        <VBtn
          v-for="[name, label] in pintasan"
          :key="name"
          :to="{ name }"
          variant="tonal"
        >
          {{ label }}
        </VBtn>
        <VBtn
          v-if="!panel"
          :to="{ name: 'profile' }"
          variant="outlined"
          prepend-icon="tabler-user"
        >
          Profil pengguna
        </VBtn>
      </nav>
    </VCard>
  </div>
</template>

<style scoped>
.home-page { display: grid; gap: 1rem; grid-template-columns: minmax(0, 1fr); }
.home-access { padding: clamp(1rem, 2vw, 1.75rem); overflow-wrap: anywhere; }
.home-links { display: flex; flex-wrap: wrap; gap: 0.5rem; }
</style>

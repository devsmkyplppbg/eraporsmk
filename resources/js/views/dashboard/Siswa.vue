<script setup>
const dashboard = shallowRef(null)
const loading = shallowRef(true)
const failed = shallowRef(false)

const siswa = computed(() => dashboard.value?.siswa ?? null)
const tampil = value => value || '-'

async function fetchData() {
  loading.value = true
  failed.value = false

  try {
    dashboard.value = await $api('/dashboard', {
      method: 'POST',
      body: {
        periode_aktif: $semester.nama,
        sekolah_id: $user.sekolah_id,
        semester_id: $semester.semester_id,
      },
    })
  }
  catch {
    failed.value = true
  }
  finally {
    loading.value = false
  }
}

onMounted(fetchData)
</script>

<template>
  <VCard
    tag="section"
    flat
    class="student-profile"
    aria-label="Profil peserta didik"
    :aria-busy="loading"
  >
    <header class="profile-header">
      <AppAvatar
        v-if="siswa"
        :photo="siswa.photo"
        :name="siswa.nama"
        :sex="siswa.jenis_kelamin"
        :size="64"
      />
      <div class="profile-heading">
        <h2 class="text-h5 mb-0">
          {{ siswa?.nama || 'Profil peserta didik' }}
        </h2>
        <p v-if="siswa">
          {{ siswa.kelas || 'Kelas belum ditetapkan' }}<template v-if="siswa.sekolah?.nama">
            · {{ siswa.sekolah.nama }}
          </template>
        </p>
      </div>
      <span
        v-if="$semester.nama"
        class="profile-period"
      >{{ $semester.nama }}</span>
    </header>
    <div
      v-if="loading"
      class="pa-5"
      role="status"
    >
      <span class="d-sr-only">Memuat data peserta didik</span>
      <VSkeletonLoader type="paragraph" />
    </div>

    <VCardText
      v-else-if="failed"
      class="pa-5"
      role="alert"
    >
      <p class="ma-0">
        Data diri belum dapat dimuat.
      </p>
      <VBtn
        class="mt-3"
        variant="text"
        @click="fetchData"
      >
        Coba lagi
      </VBtn>
    </VCardText>

    <VCardText
      v-else-if="!siswa"
      class="pa-5"
      role="status"
    >
      <p class="ma-0">
        Akun ini belum terhubung ke data peserta didik. Hubungi administrator sekolah.
      </p>
    </VCardText>

    <VCardText
      v-else
      class="pa-5"
    >
      <section class="profile-section">
        <h3 class="text-subtitle-1">
          Identitas
        </h3>
        <dl class="profile-grid">
          <div>
            <dt class="text-caption text-medium-emphasis">
              NISN
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.nisn) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              NIS
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.nis) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              NIK
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.nik) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Jenis kelamin
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.jenis_kelamin_str) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Tempat, tanggal lahir
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.tempat_tanggal_lahir) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Agama
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.agama) }}
            </dd>
          </div>
        </dl>
      </section>

      <section class="profile-section">
        <h3 class="text-subtitle-1">
          Kontak dan alamat
        </h3>
        <dl class="profile-grid">
          <div>
            <dt class="text-caption text-medium-emphasis">
              Nomor HP
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.no_hp) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Telepon
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.no_telp) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Email
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.email) }}
            </dd>
          </div>
          <div class="profile-wide">
            <dt class="text-caption text-medium-emphasis">
              Alamat
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.alamat) }}
            </dd>
          </div>
        </dl>
      </section>

      <section class="profile-section">
        <h3 class="text-subtitle-1">
          Kelas dan sekolah
        </h3>
        <dl class="profile-grid">
          <div>
            <dt class="text-caption text-medium-emphasis">
              Kelas
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.kelas) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Wali kelas
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.wali_kelas) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Sekolah
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.sekolah?.nama) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              NPSN
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.sekolah?.npsn) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Diterima
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.diterima) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Sekolah asal
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.sekolah_asal) }}
            </dd>
          </div>
        </dl>
      </section>

      <details class="profile-section family-details">
        <summary class="text-subtitle-1">
          Orang tua dan wali
        </summary>
        <dl class="profile-grid">
          <div>
            <dt class="text-caption text-medium-emphasis">
              Nama ayah
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.ayah?.nama) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Pekerjaan ayah
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.ayah?.pekerjaan) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Nama ibu
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.ibu?.nama) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Pekerjaan ibu
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.ibu?.pekerjaan) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Nama wali
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.wali?.nama) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Pekerjaan wali
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.wali?.pekerjaan) }}
            </dd>
          </div>
          <div>
            <dt class="text-caption text-medium-emphasis">
              Telepon wali
            </dt>
            <dd class="text-body-2">
              {{ tampil(siswa.wali?.telepon) }}
            </dd>
          </div>
        </dl>
      </details>
    </VCardText>
  </VCard>
</template>

<style scoped>
.student-profile { border: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }
.profile-header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  padding: clamp(1rem, 2vw, 1.75rem);
  border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  background-color: rgba(var(--v-theme-primary), 0.055);
  gap: 0.75rem 1rem;
}
.profile-period { color: rgb(var(--v-action-primary)); font-size: 0.875rem; font-weight: 600; overflow-wrap: anywhere; }
.family-details summary { cursor: pointer; line-height: 2.75rem; }
.family-details summary:focus-visible { outline: 2px solid rgb(var(--v-action-primary)); outline-offset: 2px; }
.family-details[open] .profile-grid { margin-block-start: 0.75rem; }

.profile-heading { flex: 1 1 12rem; min-inline-size: 0; overflow-wrap: anywhere; }

.profile-heading h2 {
  margin: 0;
  overflow-wrap: anywhere;
}

.profile-heading p {
  margin: 0.15rem 0 0;
}

.profile-section + .profile-section {
  margin-block-start: 1.75rem;
}

.profile-section h3 {
  margin-block: 0 0.75rem;
}

.profile-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr));
  gap: 1rem 1.5rem;
  margin: 0;
}

.profile-grid > div {
  min-inline-size: 0;
}

.profile-grid dt {
  margin: 0;
}

.profile-grid dd {
  margin: 0.15rem 0 0;
  overflow-wrap: anywhere;
}

.profile-wide {
  grid-column: 1 / -1;
}

@media (max-width: 600px) {
  .profile-header {
    align-items: flex-start;
    padding: 1rem;
  }
}
</style>

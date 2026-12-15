<script setup>
import { fileUrl } from '@/utils/fileUrl'
import { groupRolesByPeriod } from '@/utils/groupRolesByPeriod'

definePage({
  meta: {
    action: 'read',
    subject: 'Administrator',
    title: 'Data Pengguna',
  },
})

const options = ref({
  page: 1,
  itemsPerPage: 10,
  searchQuery: '',
  selectedRole: null,
  sortby: 'name',
  sortbydesc: 'ASC',
})

const headers = [
  {
    title: 'Pengguna',
    key: 'name',
    nowrap: true,
  },
  {
    title: 'Jenis Pengguna',
    key: 'roles',
    sortable: false,
  },
  {
    title: 'Terakhir Login',
    key: 'login_terakhir',
    sortable: false,
  },
  {
    title: 'Password',
    key: 'password',
    sortable: false,
  },
  {
    title: 'Aksi',
    key: 'actions',
    align: 'center',
    sortable: false,
    nowrap: true,
  },
]

const users = ref([])
const totalUsers = ref(0)
const roles = ref([])
const loadingTable = ref(false)

onMounted(async () => {
  await fetchData()
})


// Dulu watch(options, {deep}) → fetch tiap ketikan + fetch ganda saat page direset. Kini pencarian ditunda
// 400 ms; ganti cari/jenis pengguna kembali ke halaman 1 dengan SATU permintaan.
const keHalamanPertama = () => {
  if (options.value.page !== 1) options.value.page = 1 // watcher halaman yang memuat ulang
  else fetchData()
}

let tundaCari = null
watch(() => options.value.searchQuery, () => {
  clearTimeout(tundaCari)
  tundaCari = setTimeout(keHalamanPertama, 400)
})
watch(() => options.value.selectedRole, keHalamanPertama)
watch(
  () => [options.value.page, options.value.itemsPerPage, options.value.sortby, options.value.sortbydesc],
  () => fetchData(),
)

const updateSortBy = val => {
  options.value.sortby = val[0]?.key
  options.value.sortbydesc = val[0]?.order
}

let nomorPermintaan = 0

const fetchData = async () => {
  const nomor = ++nomorPermintaan // jawaban permintaan lama (ketikan sebelumnya) diabaikan

  loadingTable.value = true
  try {
    const response = await useApi(createUrl('/setting/users', {
      query: {
        q: options.value.searchQuery,
        page: options.value.page,
        per_page: options.value.itemsPerPage,
        periode_aktif: $semester.nama,
        sekolah_id: $user.sekolah_id,
        role_id: options.value.selectedRole,
        sortby: options.value.sortby,
        sortbydesc: options.value.sortbydesc,
      },
    }))

    if (nomor !== nomorPermintaan) return
    let getData = response.data
    users.value = getData.value.data.data
    totalUsers.value = getData.value.data.total
    roles.value = getData.value.roles
  } catch (error) {
    console.error(error)
  } finally {
    if (nomor === nomorPermintaan) loadingTable.value = false
  }
}

const selectedRoles = ref([])

const allRoles = roles => {
  var names = roles.map(a => a.display_name)
  
  return names.join(", ")
}

const isSsoLinked = () => !!dialogBody.value.ssoEmail
const ssoDialog = ref(false)
const ssoEmail = ref('')
const ssoLoading = ref(false)

const openSsoDialog = () => {
  ssoEmail.value = dialogBody.value.ssoEmail || ''
  ssoDialog.value = true
}

const tautkanSso = async () => {
  ssoLoading.value = true
  await $api('/setting/tautkan-sso', {
    method: 'POST',
    body: {
      user_id: dialogBody.value.userId,
      email: ssoEmail.value,
    },
    onResponse({ response }) {
      const getData = response._data

      ssoDialog.value = false
      if (getData.sso_email !== undefined) dialogBody.value.ssoEmail = getData.sso_email
      notif.value.color = getData.color
      notif.value.title = getData.title
      notif.value.text = getData.text
      isAlertDialogVisible.value = true
    },
  }).finally(() => { ssoLoading.value = false })
}

const putuskanSso = async () => {
  ssoLoading.value = true
  await $api('/setting/putuskan-sso', {
    method: 'POST',
    body: { user_id: dialogBody.value.userId },
    onResponse({ response }) {
      const getData = response._data

      ssoLoading.value = false
      if (getData.sso_email !== undefined) dialogBody.value.ssoEmail = getData.sso_email
      notif.value.color = getData.color
      notif.value.title = getData.title
      notif.value.text = getData.text
      isAlertDialogVisible.value = true
    },
    onResponseError() {
      ssoLoading.value = false
    },
  })
}

const loading = ref(false)
const generatingPd = ref(false)
const generateProcessed = ref(0)
const generateTotal = ref(0)
const generateProgress = computed(() => generateTotal.value ? Math.round((generateProcessed.value / generateTotal.value) * 100) : 0)
const generateUserDialog = ref(false)
const dialogValue = ref()
const generateTitle = ref()

const generateUser = async val => {
  dialogValue.value = val
  if (val == 'new') {
    generateTitle.value = 'Generate Pengguna'
  } else {
    generateTitle.value = 'Unduh Pengguna'
  }
  generateUserDialog.value = true
}

const showGenerateResult = data => {
  generateUserDialog.value = false
  notif.value.color = data?.color ?? 'error'
  notif.value.title = data?.title ?? 'Gagal!'
  notif.value.text = data?.text ?? 'Gagal memproses permintaan.'
  isAlertDialogVisible.value = true
}

const generatePd = async () => {
  generatingPd.value = true
  generateProcessed.value = 0
  generateTotal.value = 0
  let offset = 0
  try {
    while (true) {
      const data = await $api('/setting/generate-pengguna', {
        method: 'POST',
        body: {
          aksi: 'pd',
          semester_id: $semester.semester_id,
          sekolah_id: $user.sekolah_id,
          periode_aktif: $semester.nama,
          offset,
          limit: 50,
        },
      })

      if (!data) throw new Error('Respons kosong')
      generateProcessed.value = data.processed ?? generateProcessed.value
      generateTotal.value = data.total ?? generateTotal.value
      if (data.done) {
        showGenerateResult(data)
        break
      }
      if (data.processed <= offset) throw new Error('Proses tidak berlanjut')
      offset = data.processed
    }
  } catch (error) {
    console.error('generatePd', error)
    showGenerateResult({
      color: 'error',
      title: 'Gagal!',
      text: 'Gagal memproses akun PD. Silakan coba lagi.',
    })
  } finally {
    generatingPd.value = false
    loading.value = false
  }
}

const confirmGenerate = async (val, jenis = null) => {
  if (dialogValue.value == 'new') {
    loading.value = true
    if (val == 'pd') {
      await generatePd()
      
      return
    }
    await $api('/setting/generate-pengguna', {
      method: 'POST',
      body: {
        aksi: val,
        jenis_gtk: jenis,
        semester_id: $semester.semester_id,
        sekolah_id: $user.sekolah_id,
        periode_aktif: $semester.nama,
      },
      onResponse({ response }) {
        showGenerateResult(response._data)
      },
    }).catch(() => {
      showGenerateResult()
    }).finally(() => { loading.value = false })
  } else {
    generateUserDialog.value = false
    window.open(fileUrl(`/downloads/pengguna/${val}/${$user.sekolah_id}/${$semester.semester_id}`), `_blank`)
  }
}


// Satu password default untuk semua akun PTK (guru/TU) — akun admin yang sedang login tidak ikut diubah.
const dialogPasswordPtk = ref(false)
const passwordPtk = ref('')
const lihatPasswordPtk = ref(false)
const loadingPasswordPtk = ref(false)

const bukaPasswordPtk = () => {
  passwordPtk.value = ''
  lihatPasswordPtk.value = true
  dialogPasswordPtk.value = true
}

const simpanPasswordPtk = async () => {
  if (!passwordPtk.value || loadingPasswordPtk.value) return
  loadingPasswordPtk.value = true
  await $api('/setting/password-ptk', {
    method: 'POST',
    body: {
      password: passwordPtk.value,
      semester_id: $semester.semester_id,
    },
    onResponse({ response }) {
      const res = response._data

      loadingPasswordPtk.value = false
      dialogPasswordPtk.value = false
      notif.value = {
        color: res?.color ?? 'error',
        title: res?.title ?? 'Gagal!',
        text: res?.text ?? 'Password default gagal diterapkan.',
      }
      isAlertDialogVisible.value = true
    },
  }).catch(() => { loadingPasswordPtk.value = false })
}

const loadings = ref([])
const isDialogVisible = ref(false)
const isConfirmDialogVisible = ref(false)
const isNotifVisible = ref(false)

const dialogBody = ref({
  userId: null,
  nama: null,
  email: null,
  ssoEmail: null,
  foto: null,
  passwordBawaan: false,
  defaultPassword: null,
  lastLogin: null,
})

const permissions = ref([])
const availableRoles = ref([])
const aksesPerPeriode = computed(() => groupRolesByPeriod(permissions.value, roles.value))

const detilUser = async user_id => {
  selectedRoles.value = []
  loadings.value[user_id] = true
  await $api('/setting/detil-user', {
    method: 'POST',
    body: {
      user_id: user_id,
      periode_aktif: $semester.nama,
    },
    onResponse({ request, response, options }) {
      let getData = response._data
      loadings.value[user_id] = false
      dialogBody.value.foto = getData.user.profile_photo_path
      dialogBody.value.userId = getData.user.user_id
      dialogBody.value.nama = getData.user.name
      dialogBody.value.email = getData.user.email
      dialogBody.value.ssoEmail = getData.user.sso_email
      dialogBody.value.passwordBawaan = getData.user.password_bawaan
      dialogBody.value.defaultPassword = getData.user.default_password
      dialogBody.value.lastLogin = getData.user.login_terakhir
      availableRoles.value = getData.roles
      isDialogVisible.value = true
      permissions.value = getData.permission
    },
  })
}

const hapusBerjalan = ref(null)

const aksesDelete = ref({
  user_id: null,
  role: null,
  periode_aktif: null,
})

const form = ref({
  aksi: null,
  user_id: null,
  role: null,
  periode_aktif: null,
})

const resetPassword = () => {
  isConfirmDialogVisible.value = true
  form.value = {
    aksi: 'reset-password',
    user_id: dialogBody.value.userId,
    role: null,
    periode_aktif: null,
  }
}

const hapusAkses = (role, periode_aktif) => {
  isConfirmDialogVisible.value = true
  form.value = {
    aksi: 'hapus-akses',
    user_id: dialogBody.value.userId,
    role: role,
    periode_aktif: periode_aktif,
  }
}

const notif = ref({
  color: null,
  title: null,
  text: null,
})

const role_guru = [7, 8, 9]

const confirmDelete = async val => {
  if (val) {
    if (form.value.aksi === 'hapus-akses')
      hapusBerjalan.value = `${form.value.role}-${form.value.periode_aktif}`
    await $api('/setting/update-user', {
      method: 'POST',
      body: form.value,
      onResponse({ request, response, options }) {
        let getData = response._data
        notif.value = getData
        isNotifVisible.value = true
      },
    }).finally(() => { hapusBerjalan.value = null })
  }
}

const isAlertDialogVisible = ref(false)

const onsubmit = async () => {
  await $api('/setting/update-akses', {
    method: 'POST',
    body: {
      user_id: dialogBody.value.userId,
      akses: selectedRoles.value,
      periode_aktif: $semester.nama,
    },
    onResponse({ request, response, options }) {
      let getData = response._data
      notif.value.color = getData.color
      notif.value.title = getData.title
      notif.value.text = getData.text
      isAlertDialogVisible.value = true
    },
  })
}

const confirmDialog = () => {
  isDialogVisible.value = false
  selectedRoles.value = []
  isNotifVisible.value = false
  setTimeout(() => {
    notif.value = {
      color: '',
      title: '',
      text: '',
    }
  }, 300)
  fetchData()
}

const confirmClose = async () => {
  await detilUser(dialogBody.value.userId)
}


// Masuk sebagai guru/siswa: sesi admin disimpan di localStorage "adminAsal" → tombol "Kembali ke Admin" di menu profil
const loadingMasuk = ref([])
const dialogMasuk = ref(false)
const targetMasuk = ref(null)

const tanyaMasuk = item => {
  targetMasuk.value = item
  dialogMasuk.value = true
}

const masukSebagai = async () => {
  const item = targetMasuk.value

  dialogMasuk.value = false
  loadingMasuk.value[item.user_id] = true
  await $api('/setting/login-sebagai', {
    method: 'POST',
    body: {
      user_id: item.user_id,
      semester_id: $semester.semester_id,
    },
    onResponse({ response }) {
      const res = response._data
      if (!response.ok || !res?.accessToken) {
        loadingMasuk.value[item.user_id] = false
        notif.value = { color: 'error', title: 'Gagal!', text: res?.text ?? 'Gagal masuk sebagai pengguna ini.' }
        isAlertDialogVisible.value = true
        
        return
      }

      // localStorage, bukan cookie: gabungan sesi admin bisa melewati batas 4 KB per cookie
      if (!localStorage.getItem('adminAsal')) {
        localStorage.setItem('adminAsal', JSON.stringify({
          accessToken: useCookie('accessToken').value,
          userData: useCookie('userData').value,
          userAbilityRules: useCookie('userAbilityRules').value,
          sekolah: useCookie('sekolah').value,
          semester: useCookie('semester').value,
          roles: useCookie('roles').value,
          profilePhotoPath: useCookie('profilePhotoPath').value,
        }))
      }
      useCookie('userAbilityRules').value = res.userAbility
      useCookie('userData').value = res.userData
      useCookie('accessToken').value = res.accessToken
      useCookie('sekolah').value = res.sekolah
      useCookie('semester').value = res.semester
      useCookie('roles').value = res.roles
      useCookie('profilePhotoPath').value = res.userData.profile_photo_path

      // muat ulang penuh: $user/$semester/$roles dibaca dari cookie saat aplikasi dimuat
      setTimeout(() => window.location.replace('/'), 100)
    },
  })
}
</script>

<template>
  <section>
    <VCard class="mb-6">
      <VCardItem class="pb-4">
        <VCardTitle>Akses Pengguna</VCardTitle>
        <template #append>
          <VBtn
            prepend-icon="tabler-file-type-xls"
            variant="outlined"
            color="on-surface"
            @click="generateUser('unduh')"
          >
            Unduh Pengguna
          </VBtn>
        </template>
      </VCardItem>
      <VDivider />
      <TableFilterBar
        v-model:items-per-page="options.itemsPerPage"
        v-model:search-query="options.searchQuery"
      >
        <AppSelect
          v-model="options.selectedRole"
          label="Filter hak akses"
          :items="roles"
          clearable
          clear-icon="tabler-x"
          class="table-filter-bar__filter"
          item-title="display_name"
          item-value="name"
        />
        <VBtn
          prepend-icon="tabler-bolt"
          @click="generateUser('new')"
        >
          Atur Ulang
        </VBtn>
        <VBtn
          prepend-icon="tabler-key"
          variant="outlined"
          color="on-surface"
          @click="bukaPasswordPtk"
        >
          Password Default PTK
        </VBtn>
      </TableFilterBar>

      <VDivider />

      <VDataTableServer
        :items="users"
        :server-items-length="totalUsers"
        :headers="headers"
        :options="options"
        :loading="loadingTable"
        @update:sort-by="updateSortBy"
      >
        <template #item.name="{ item }">
          <div class="d-flex align-center gap-x-4">
            <AppAvatar
              :photo="item.profile_photo_path"
              :name="item.name"
              :sex="item.jenis_kelamin"
            />
            <div class="d-flex flex-column">
              <h6 class="text-base">
                {{ item.name }}
              </h6>
              <div class="text-sm">
                {{ item.email }}
              </div>
            </div>
          </div>
        </template>
        <template #item.roles="{ item }">
          {{ allRoles(item.roles) }}
        </template>
        <template #item.password="{ item }">
          <template v-if="item.password_bawaan">
            {{ item.default_password }}
          </template>
          <template v-else>
            <VChip
              size="x-small"
              color="error"
            >
              Custom
            </VChip>
          </template>
        </template>
        <template #item.actions="{ item }">
          <div class="d-flex gap-2 justify-center">
            <VBtn
              :loading="loadings[item.user_id]"
              :disabled="loadings[item.user_id]"
              variant="text"
              color="on-surface"
              icon="tabler-eye"
              aria-label="Lihat detail pengguna"
              @click="detilUser(item.user_id)"
            />
            <VBtn
              v-if="item.guru_id || item.peserta_didik_id"
              :loading="loadingMasuk[item.user_id]"
              :disabled="loadingMasuk[item.user_id]"
              variant="text"
              color="on-surface"
              icon
              :aria-label="'Masuk sebagai ' + item.name"
              @click="tanyaMasuk(item)"
            >
              <VIcon icon="tabler-login-2" />
              <VTooltip
                activator="parent"
                location="top"
              >
                Masuk sebagai {{ item.name }}
              </VTooltip>
            </VBtn>
          </div>
        </template>

        <template #bottom>
          <TablePagination
            v-model:page="options.page"
            :items-per-page="options.itemsPerPage"
            :total-items="totalUsers"
          />
        </template>
      </VDataTableServer>
    </VCard>
    <VDialog
      v-model="isDialogVisible"
      max-width="840"
      scrollable
      aria-labelledby="detail-pengguna-nama"
    >
      <VCard class="detail-akses overflow-hidden">
        <header class="d-flex align-center gap-3 px-4 px-sm-6 py-4">
          <AppAvatar
            :photo="dialogBody.foto"
            :size="48"
            aria-hidden="true"
          />
          <div class="detail-identitas">
            <h2
              id="detail-pengguna-nama"
              class="text-h5"
            >
              {{ dialogBody.nama }}
            </h2>
            <p class="text-body-2 mb-0">
              {{ dialogBody.email }}
            </p>
          </div>
          <DialogCloseBtn @click="isDialogVisible = false" />
        </header>
        <VDivider />
        <VCardText class="detail-isi pa-0">
          <div class="detail-kolom">
            <div class="pa-4 pa-sm-6">
              <section aria-labelledby="judul-hak-akses">
                <h3
                  id="judul-hak-akses"
                  class="text-h6 mb-3"
                >
                  Hak Akses
                </h3>
                <p
                  v-if="!permissions.length"
                  class="text-body-2 mb-0"
                >
                  Belum ada hak akses yang tercatat.
                </p>
                <div
                  v-for="(peran, periode) in aksesPerPeriode"
                  :key="periode"
                  class="detail-periode"
                >
                  <h4 class="d-flex align-center gap-2 text-subtitle-2 text-primary">
                    <VIcon
                      icon="tabler-calendar"
                      size="18"
                      aria-hidden="true"
                    />
                    {{ periode }}
                  </h4>
                  <ul class="detail-peran">
                    <li
                      v-for="role in peran"
                      :key="role.id"
                      class="d-flex align-center justify-space-between gap-2"
                    >
                      <span>{{ role.display_name }}</span>
                      <VBtn
                        v-if="role.name && role_guru.includes(role.id)"
                        :loading="hapusBerjalan === `${role.name}-${periode}`"
                        :disabled="hapusBerjalan === `${role.name}-${periode}`"
                        :aria-label="`Hapus hak akses ${role.display_name}, ${periode}`"
                        icon="tabler-trash"
                        variant="text"
                        color="error"
                        size="small"
                        @click="hapusAkses(role.name, periode)"
                      />
                    </li>
                  </ul>
                </div>
              </section>
              <section
                v-if="availableRoles.length"
                class="border-t mt-5 pt-4"
                aria-labelledby="judul-tambah-akses"
              >
                <h3
                  id="judul-tambah-akses"
                  class="text-h6"
                >
                  Tambah Hak Akses
                </h3>
                <p class="text-body-2 mb-2">
                  Tahun pelajaran {{ $semester.nama }}
                </p>
                <VCheckbox
                  v-for="role in availableRoles"
                  :key="role.value"
                  v-model="selectedRoles"
                  :label="role.text"
                  :value="role.value"
                  class="detail-pilihan"
                  density="compact"
                  hide-details
                />
              </section>
            </div>
            <aside
              class="detail-akun pa-4 pa-sm-6"
              aria-labelledby="judul-info-akun"
            >
              <h3
                id="judul-info-akun"
                class="text-h6 mb-3"
              >
                Informasi Akun
              </h3>
              <dl>
                <div>
                  <dt>Email SSO</dt>
                  <dd>{{ dialogBody.ssoEmail || 'Belum ditautkan' }}</dd>
                  <dd class="mt-2">
                    <VBtn
                      v-if="isSsoLinked()"
                      :loading="ssoLoading"
                      :disabled="ssoLoading"
                      size="small"
                      variant="flat"
                      color="warning"
                      prepend-icon="tabler-unlink"
                      @click="putuskanSso"
                    >
                      Putuskan SSO
                    </VBtn>
                    <VBtn
                      v-else
                      size="small"
                      variant="flat"
                      prepend-icon="tabler-link"
                      @click="openSsoDialog"
                    >
                      Tautkan SSO
                    </VBtn>
                  </dd>
                </div>
                <div>
                  <dt>Password</dt>
                  <dd>{{ dialogBody.passwordBawaan ? dialogBody.defaultPassword : 'Custom' }}</dd>
                  <dd
                    v-if="!dialogBody.passwordBawaan"
                    class="mt-2"
                  >
                    <VBtn
                      size="small"
                      variant="flat"
                      color="error"
                      prepend-icon="tabler-restore"
                      @click="resetPassword"
                    >
                      Reset Password
                    </VBtn>
                  </dd>
                </div>
                <div>
                  <dt>Terakhir Login</dt>
                  <dd>{{ dialogBody.lastLogin || 'Belum tercatat' }}</dd>
                </div>
              </dl>
            </aside>
          </div>
        </VCardText>
        <VDivider />
        <VCardActions class="justify-end gap-2 px-4 px-sm-6 py-3">
          <VBtn
            variant="flat"
            color="secondary"
            @click="isDialogVisible = false"
          >
            Tutup
          </VBtn>
          <VBtn
            color="primary"
            variant="flat"
            prepend-icon="tabler-device-floppy"
            @click="onsubmit"
          >
            Simpan
          </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
    <ConfirmDialog
      v-model:is-dialog-visible="isConfirmDialogVisible"
      v-model:is-notif-visible="isNotifVisible"
      confirmation-question="Apakah Anda yakin?"
      confirmation-text="Tindakan ini tidak dapat dikembalikan!"
      :confirm-color="notif.color"
      :confirm-title="notif.title"
      :confirm-msg="notif.text"
      @confirm="confirmDelete"
      @close="confirmClose"
    />
    <AlertDialog
      v-model:is-dialog-visible="isAlertDialogVisible"
      :confirm-color="notif.color"
      :confirm-title="notif.title"
      :confirm-msg="notif.text"
      @confirm="confirmDialog"
    />
    <VDialog
      v-model="ssoDialog"
      max-width="500"
      :persistent="ssoLoading"
    >
      <DialogCloseBtn
        :disabled="ssoLoading"
        @click="ssoDialog = false"
      />
      <VCard>
        <VCardItem>
          <VCardTitle>Tautkan SSO</VCardTitle>
        </VCardItem>
        <VDivider />
        <VCardText>
          <AppTextField
            v-model="ssoEmail"
            label="Email SSO"
            type="email"
            placeholder="email@contoh.com"
          />
        </VCardText>
        <VCardText class="d-flex flex-wrap justify-end gap-3">
          <VBtn
            variant="flat"
            color="secondary"
            :disabled="ssoLoading"
            @click="ssoDialog = false"
          >
            Batal
          </VBtn>
          <VBtn
            color="primary"
            :loading="ssoLoading"
            :disabled="ssoLoading || !ssoEmail"
            @click="tautkanSso"
          >
            Tautkan
          </VBtn>
        </VCardText>
      </VCard>
    </VDialog>
    <VDialog
      v-model="dialogMasuk"
      max-width="500"
    >
      <DialogCloseBtn @click="dialogMasuk = false" />
      <VCard class="text-center px-2 px-sm-8 py-6">
        <VCardText>
          <VAvatar
            variant="outlined"
            color="primary"
            class="my-4"
            size="88"
            aria-hidden="true"
          >
            <VIcon
              icon="tabler-login-2"
              size="40"
            />
          </VAvatar>
          <h6 class="text-lg font-weight-medium">
            Masuk sebagai {{ targetMasuk?.name }}?
          </h6>
          <p class="mt-2">
            Anda akan melihat e-Rapor sebagai {{ targetMasuk?.peserta_didik_id ? 'siswa' : 'guru' }} ini.
            Untuk kembali, buka menu profil (pojok kanan atas) lalu klik <strong>Kembali ke Admin</strong>.
          </p>
        </VCardText>
        <VCardText class="d-flex flex-wrap align-center justify-center gap-2">
          <VBtn
            prepend-icon="tabler-login"
            variant="elevated"
            color="primary"
            @click="masukSebagai"
          >
            Masuk
          </VBtn>
          <VBtn
            prepend-icon="tabler-x"
            color="secondary"
            variant="flat"
            @click="dialogMasuk = false"
          >
            Batal
          </VBtn>
        </VCardText>
      </VCard>
    </VDialog>
    <VDialog
      v-model="dialogPasswordPtk"
      max-width="500"
      :persistent="loadingPasswordPtk"
    >
      <DialogCloseBtn
        :disabled="loadingPasswordPtk"
        @click="dialogPasswordPtk = false"
      />
      <VCard>
        <VCardItem class="pb-2">
          <VCardTitle>Password Default PTK</VCardTitle>
        </VCardItem>
        <VCardText>
          <p class="mb-4">
            Password ini akan diterapkan ke <strong>semua akun PTK</strong> (guru &amp; TU) tahun pelajaran
            {{ $semester.nama }}. Password lama mereka diganti, termasuk yang sudah diubah sendiri (Custom).
            Akun Anda sendiri tidak ikut diubah.
          </p>
          <AppTextField
            v-model="passwordPtk"
            label="Password Default"
            placeholder="Minimal 6 karakter, tanpa spasi"
            autofocus
            :type="lihatPasswordPtk ? 'text' : 'password'"
            :append-inner-icon="lihatPasswordPtk ? 'tabler-eye-off' : 'tabler-eye'"
            @click:append-inner="lihatPasswordPtk = !lihatPasswordPtk"
            @keyup.enter="simpanPasswordPtk"
          />
        </VCardText>
        <VCardText class="d-flex flex-wrap justify-end gap-2">
          <VBtn
            prepend-icon="tabler-x"
            color="secondary"
            variant="flat"
            :disabled="loadingPasswordPtk"
            @click="dialogPasswordPtk = false"
          >
            Batal
          </VBtn>
          <VBtn
            prepend-icon="tabler-device-floppy"
            color="warning"
            :loading="loadingPasswordPtk"
            :disabled="loadingPasswordPtk || passwordPtk.length < 6 || /\s/.test(passwordPtk)"
            @click="simpanPasswordPtk"
          >
            Simpan &amp; Terapkan
          </VBtn>
        </VCardText>
      </VCard>
    </VDialog>
    <VDialog
      v-model="generateUserDialog"
      max-width="500"
      :persistent="loading"
    >
      <DialogCloseBtn
        :disabled="loading"
        @click="generateUserDialog = false"
      />
      <VCard class="text-center px-2 px-sm-8 py-6">
        <VCardText>
          <VAvatar
            variant="outlined"
            color="warning"
            class="my-4"
            size="88"
            aria-hidden="true"
          >
            <VIcon
              icon="tabler-alert-circle"
              size="40"
            />
          </VAvatar>

          <h6 class="text-lg font-weight-medium">
            {{ generateTitle }}
          </h6>
          <p v-if="!generatingPd">
            Silahkan Pilih Jenis Akun
          </p>
          <p v-else>
            Mohon tunggu, akun sedang dibuat.
          </p>
        </VCardText>

        <VCardText
          v-if="generatingPd"
          class="px-0"
        >
          <VProgressLinear
            :model-value="generateProgress"
            :indeterminate="!generateTotal"
            color="primary"
            height="6"
            rounded
          />
          <p class="text-caption text-medium-emphasis mt-3 mb-0">
            {{ generateTotal ? `Memproses ${generateProcessed} dari ${generateTotal} akun...` : 'Menyiapkan data akun...' }}
          </p>
        </VCardText>

        <VCardText
          v-else
          class="d-flex flex-wrap align-center justify-center gap-2 px-0"
        >
          <VBtn
            prepend-icon="tabler-user-plus"
            variant="elevated"
            color="primary"
            :loading="loading"
            :disabled="loading"
            @click="confirmGenerate('ptk', 'guru')"
          >
            Akun Guru
          </VBtn>
          <VBtn
            prepend-icon="tabler-user-plus"
            variant="elevated"
            color="info"
            :loading="loading"
            :disabled="loading"
            @click="confirmGenerate('ptk', 'tendik')"
          >
            Akun Tendik
          </VBtn>
          <VBtn
            prepend-icon="tabler-user-plus"
            variant="elevated"
            color="error"
            :loading="loading"
            :disabled="loading"
            @click="confirmGenerate('pd')"
          >
            Akun PD
          </VBtn>
          <VBtn
            prepend-icon="tabler-x"
            color="secondary"
            variant="flat"
            :loading="loading"
            :disabled="loading"
            @click="generateUserDialog = false"
          >
            Batal
          </VBtn>
        </VCardText>
      </VCard>
    </VDialog>
  </section>
</template>

<style scoped>
.detail-akses {
  overflow-wrap: anywhere;
}

.detail-identitas {
  flex: 1;
  min-inline-size: 0;
}

.detail-isi {
  min-block-size: 0;
  overscroll-behavior: contain;
}

.detail-kolom {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
}

.detail-periode + .detail-periode {
  margin-block-start: 1rem;
}

.detail-peran {
  list-style: none;
  margin-block-start: 0.25rem;
  padding-inline-start: 1.625rem;
}

.detail-peran li {
  min-block-size: 2rem;
}

.detail-akun {
  background-color: rgba(var(--v-theme-on-surface), 0.04);
  border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
}

.detail-akun dl {
  display: grid;
  gap: 1rem;
}

.detail-akun dt {
  font-size: 0.8125rem;
}

.detail-akun dd {
  margin: 0;
  color: rgba(var(--v-theme-on-surface), var(--v-high-emphasis-opacity));
}

@media (min-width: 768px) {
  .detail-kolom {
    grid-template-columns: minmax(0, 3fr) minmax(0, 2fr);
  }

  .detail-akun {
    border-block-start: 0;
    border-inline-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  }
}

@media (pointer: coarse), (max-width: 599.98px) {
  .detail-akses :deep(.v-btn),
  .detail-pilihan :deep(.v-label) {
    min-block-size: 44px;
  }

  .detail-akses :deep(.v-btn--icon) {
    min-inline-size: 44px;
  }

  .detail-pilihan :deep(.v-label) {
    flex: 1;
  }
}
</style>

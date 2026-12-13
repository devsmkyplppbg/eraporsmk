<script setup>
import { useGenerateImageVariant } from "@core/composable/useGenerateImageVariant"
import authV2LoginIllustrationBorderedDark from "@images/pages/auth-v2-login-illustration-bordered-dark.png"
import authV2LoginIllustrationBorderedLight from "@images/pages/auth-v2-login-illustration-bordered-light.png"
import { default as authV2LoginIllustrationDark, default as authV2LoginIllustrationLight } from "@images/pages/bg_login.png"
import { themeConfig } from "@themeConfig"
import { notifyUser } from '@/utils/notifyUser'

const authThemeImg = useGenerateImageVariant(
  authV2LoginIllustrationLight,
  authV2LoginIllustrationDark,
  authV2LoginIllustrationBorderedLight,
  authV2LoginIllustrationBorderedDark,
  true,
)

definePage({
  meta: {
    layout: "blank",
    unauthenticatedOnly: true,
    title: 'Login',
  },
})

const refVForm = ref()

const form = ref({
  email: "",
  password: "",
  semester_id: "",
  remember: false,
})

const sso = ref({ enabled: false, label: 'Masuk dengan SSO' })
const route = useRoute()
const ability = useAbility()

const isPasswordVisible = ref(false)
const loadingButton = ref(false)

const login = async () => {
  loadingButton.value = true
  try {
    const res = await $api("/auth/login", {
      method: "POST",
      body: {
        email: form.value.email,
        password: form.value.password,
        semester_id: form.value.semester_id,
      },
      onResponseError({ response }) {
        const daftar = Object.values(response._data?.errors ?? {}).flat().filter(Boolean)

        notifyUser('error', 'Login gagal', daftar[0] || 'Email atau password salah.')
        loadingButton.value = false
      },
    })

    const { accessToken, userData, sekolah, semester, userAbility, roles } = res

    useCookie("userAbilityRules").value = userAbility
    ability.update(userAbility)
    useCookie("userData").value = userData
    useCookie("accessToken").value = accessToken
    useCookie("sekolah").value = sekolah
    useCookie("semester").value = semester
    useCookie("roles").value = roles
    useCookie("profilePhotoPath").value = userData.profile_photo_path
    localStorage.removeItem('adminAsal') // login biasa = buang sisa sesi "Masuk sebagai" yang basi
    sessionStorage.setItem('loginWelcome', JSON.stringify({ nama: userData.name, role: roles.join(', ') }))
    loadingButton.value = false

    // Muat ulang penuh: modul yang sudah dievaluasi sebelum login tidak boleh membawa state lama.
    await nextTick()
    window.location.replace(route.query.to ? String(route.query.to) : "/")
  } catch (err) {
    console.error(err)
  }
}

const onSubmit = () => {
  if (!form.value.email?.trim() || !form.value.password)
    return notifyUser('warning', 'Lengkapi formulir', 'Email dan password wajib diisi.')

  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) login()
  })
}

const loginSso = () => {
  const to = route.query.to ? String(route.query.to) : '/'
  const url = '/sso/redirect?to=' + encodeURIComponent(to)
  const popup = window.open(url, 'sso-login', 'width=520,height=640,menubar=no,toolbar=no,location=no,status=no')
  if (popup) popup.focus()
  else window.location.href = url
}

const pesanSso = {
  sso_disabled: 'Login SSO belum diaktifkan.',
  sso_config: 'Konfigurasi SSO belum lengkap atau penyedia tidak dapat dihubungi.',
  sso_state: 'Sesi login SSO kedaluwarsa. Silakan ulangi.',
  sso_token: 'Penyedia SSO menolak login. Silakan ulangi.',
  sso_email: 'Akun SSO tidak mengirim alamat email.',
  sso_user: 'Email akun SSO belum terdaftar atau tidak aktif di e-Rapor.',
  sso_batal: 'Login SSO dibatalkan.',
}

const allowRegister = ref(false)
const sekolah = ref(0)
const data_semester = ref([])
const bgLogin = ref()

onMounted(async () => {
  await fetchData()
  if (route.query.sso_error) {
    const pesan = route.query.sso_message
      ? String(route.query.sso_message)
      : (pesanSso[String(route.query.sso_error)] || 'Gagal masuk dengan SSO.')

    notifyUser('error', 'Login SSO gagal', pesan)
  }
})

const fetchData = async () => {
  try {
    const response = await useApi(createUrl('/auth/semester'))
    let getData = response.data.value
    data_semester.value = getData.semester
    form.value.semester_id = getData.semester_id
    allowRegister.value = getData.allowRegister
    if (!getData.sekolah) {
      allowRegister.value = true
    }
    bgLogin.value = getData.bg_login
    sso.value = getData.sso ?? sso.value
  } catch (error) {
    console.error(error)
  }
}
</script>

<template>
  <VRow
    no-gutters
    class="auth-wrapper login-page bg-surface"
  >
    <VCol
      v-if="$vuetify.display.mdAndUp"
      md="6"
      lg="8"
      class="login-scene bg-background"
    >
      <img
        class="login-illustration"
        :src="bgLogin || authThemeImg"
        alt=""
      >
      <div
        class="auth-logo d-flex align-center gap-x-3"
        aria-hidden="true"
      >
        <img
          :src="themeConfig.app.logo"
          alt=""
          height="24"
        >
        <span class="auth-title">{{ themeConfig.app.title }}</span>
      </div>
    </VCol>
    <VCol
      cols="12"
      md="6"
      lg="4"
      class="auth-card-v2 d-flex align-center justify-center"
    >
      <VCard
        flat
        :max-width="500"
        class="w-100 pa-1 pa-sm-6"
      >
        <VCardText class="text-center">
          <h1 class="text-h4 text-sm-h2 mb-1">
            <img
              :src="themeConfig.app.logo"
              alt=""
              height="28"
            > {{ themeConfig.app.title }}
          </h1>
          <p>Versi {{ themeConfig.app.version }}</p>
          <p class="mb-0">
            Silakan login untuk mengakses aplikasi.
          </p>
        </VCardText>
        <VCardText>
          <VForm
            ref="refVForm"
            @submit.prevent="onSubmit"
          >
            <VRow>
              <VCol cols="12">
                <AppTextField
                  v-model="form.email"
                  autofocus
                  autocomplete="username"
                  label="Email/NUPTK/NISN"
                  placeholder="Email/NUPTK/NISN"
                />
              </VCol>
              <VCol cols="12">
                <AppTextField
                  v-model="form.password"
                  label="Password"
                  placeholder="············"
                  autocomplete="current-password"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />
              </VCol>
              <VCol cols="12">
                <AppSelect
                  v-model="form.semester_id"
                  :items="data_semester"
                  item-title="nama"
                  item-value="semester_id"
                  label="Tahun Pelajaran"
                  placeholder="Pilih tahun pelajaran"
                />
                <div class="d-flex align-center flex-wrap justify-space-between my-6">
                  <VCheckbox
                    v-model="form.remember"
                    label="Simpan Login"
                  />
                  <RouterLink
                    class="text-primary"
                    :to="{ name: 'lupa-password' }"
                  >
                    Lupa Password?
                  </RouterLink>
                </div>
                <VBtn
                  prepend-icon="tabler-login"
                  block
                  type="submit"
                  :loading="loadingButton"
                  :disabled="loadingButton"
                >
                  Login
                </VBtn>
                <template v-if="sso.enabled">
                  <div class="d-flex align-center my-6">
                    <VDivider class="flex-grow-1" /><span class="text-body-2 text-medium-emphasis mx-4">atau</span><VDivider class="flex-grow-1" />
                  </div>
                  <VBtn
                    block
                    variant="flat"
                    color="secondary"
                    prepend-icon="tabler-fingerprint"
                    @click="loginSso"
                  >
                    {{ sso.label }}
                  </VBtn>
                </template>
              </VCol>
              <VCol
                v-if="allowRegister"
                cols="12"
                class="text-center"
              >
                Pengguna baru? <RouterLink
                  class="text-primary ms-1"
                  :to="{ name: 'register' }"
                >
                  Daftar di sini
                </RouterLink>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </VCol>
  </VRow>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth";

.login-page {
  .login-scene {
    position: sticky;
    display: grid;
    align-self: flex-start;
    block-size: 100vh;
    block-size: 100dvh;
    grid-template: minmax(0, 1fr) / minmax(0, 1fr);
    inset-block-start: 0;
    place-items: center;
  }

  .login-illustration {
    display: block;
    block-size: auto;
    inline-size: auto;
    max-block-size: calc(100% - 8rem);
    max-inline-size: min(90%, 38.3125rem);
    object-fit: contain;
  }
  .v-checkbox .v-selection-control { margin-inline-start: -6px; }
  a.text-primary { --v-theme-primary: var(--v-action-primary); }
  :is(a, button):focus-visible { outline: 2px solid rgb(var(--v-action-primary)); outline-offset: 2px; }
}
</style>

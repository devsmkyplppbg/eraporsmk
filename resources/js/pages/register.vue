<script setup>
import authV2RegisterIllustrationBorderedDark from '@images/pages/auth-v2-register-illustration-bordered-dark.png'
import authV2RegisterIllustrationBorderedLight from '@images/pages/auth-v2-register-illustration-bordered-light.png'
import { default as authV2RegisterIllustrationDark, default as authV2RegisterIllustrationLight } from '@images/pages/bg_login.png'
import authV2MaskDark from '@images/pages/misc-mask-dark.png'
import authV2MaskLight from '@images/pages/misc-mask-light.png'
import { themeConfig } from '@themeConfig'
import { notifyUser } from '@/utils/notifyUser'
import { VForm } from 'vuetify/components/VForm'

const imageVariant = useGenerateImageVariant(authV2RegisterIllustrationLight, authV2RegisterIllustrationDark, authV2RegisterIllustrationBorderedLight, authV2RegisterIllustrationBorderedDark, true)
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark)
const router = useRouter()

definePage({
  meta: {
    layout: 'blank',
    unauthenticatedOnly: true,
    title: 'Register',
  },
})
onBeforeMount(async () => {
  await fetchData()
})

const loadingBody = ref(true)
const availabilityFailed = ref(false)
const loadingButton = ref(false)

const fetchData = async () => {
  loadingBody.value = true
  availabilityFailed.value = false
  try {
    const { sekolah, allowRegister } = await $api('/auth/allow-register')
    if (sekolah && !allowRegister)
      await router.replace('/pages/misc/not-found/register')
  } catch {
    availabilityFailed.value = true
  } finally {
    loadingBody.value = false
  }
}

const refVForm = ref()

const form = ref({
  npsn: '',
  email: '',
  password: '',
})

const failed = ref({
  npsn: undefined,
  email: undefined,
  password: undefined,
})

const isPasswordVisible = ref(false)
const notify = () => notifyUser('success', 'Registrasi berhasil', 'Akun sudah siap digunakan untuk login.')

const register = async () => {
  loadingButton.value = true
  try {
    const res = await $api("/auth/register", {
      method: "POST",
      body: {
        npsn: form.value.npsn,
        email: form.value.email,
        password: form.value.password,
      },
      onResponseError({ response }) {
        failed.value = response._data.errors
        loadingButton.value = false
      },
    })

    const { error, errors, message } = res
    if (error) {
      loadingButton.value = false
      failed.value.npsn = errors.npsn?.join(', ')
      failed.value.email = errors.email?.join(', ')
      failed.value.password = errors.password?.join(', ')
    } else {
      loadingButton.value = false
      await nextTick(() => {
        router.replace('/login').then(() => {
          notify()
        })
      })
    }
  } catch (err) {
    console.error(err)
  }
}

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) register()
  })
}
</script>

<template>
  <RouterLink
    to="/"
    class="auth-logo d-none d-md-flex align-center gap-x-3"
  >
    <img
      :src="themeConfig.app.logo"
      alt=""
      height="24"
    >
    <span class="auth-title">{{ themeConfig.app.title }}</span>
  </RouterLink>
  <VRow
    v-if="loadingBody || availabilityFailed"
    no-gutters
    class="auth-wrapper bg-surface align-center text-center"
  >
    <VCol
      cols="12"
      class="pa-4"
    >
      <template v-if="availabilityFailed">
        <p role="alert">
          Status pendaftaran belum dapat dimuat.
        </p>
        <VBtn
          variant="outlined"
          @click="fetchData"
        >
          Coba lagi
        </VBtn>
      </template>
      <VProgressCircular
        v-else
        :size="36"
        indeterminate
        color="primary"
        aria-label="Memeriksa status pendaftaran"
      />
    </VCol>
  </VRow>
  <VRow
    v-else
    no-gutters
    class="auth-wrapper bg-surface"
  >
    <VCol
      md="6"
      lg="8"
      class="d-none d-md-flex"
    >
      <div class="position-relative bg-background w-100 me-0">
        <div
          class="d-flex align-center justify-center w-100 h-100"
          style="padding-inline: 100px;"
        >
          <VImg
            max-width="500"
            :src="imageVariant"
            class="auth-illustration mt-16 mb-2"
          />
        </div>

        <img
          class="auth-footer-mask"
          :src="authThemeMask"
          alt=""
          height="280"
          width="100"
        >
      </div>
    </VCol>

    <VCol
      cols="12"
      md="6"
      lg="4"
      class="auth-card-v2 d-flex align-center justify-center"
      style="background-color: rgb(var(--v-theme-surface));"
    >
      <VCard
        flat
        :max-width="500"
        class="w-100 pa-1 pa-sm-4"
      >
        <VCardText class="text-center">
          <h1 class="public-page-title mb-1">
            <img
              :src="themeConfig.app.logo"
              alt=""
              height="28"
            > {{ themeConfig.app.title }}
          </h1>
          <p>Versi {{ themeConfig.app.version }}</p>
          <p class="mb-0">
            Pendaftaran akun e-Rapor
          </p>
        </VCardText>

        <VCardText>
          <VForm
            ref="refVForm"
            @submit.prevent="onSubmit"
          >
            <VRow>
              <VCol cols="12">
                <VAlert
                  type="warning"
                  variant="tonal"
                >
                  Pendaftaran di halaman ini ditutup. Untuk mendaftar, unduh <a
                    href="https://s.id/eRaporSMK8154"
                    target="_blank"
                    rel="noopener noreferrer"
                  >Synchronizer v.2</a>.
                </VAlert>
              </VCol>
              <VCol
                cols="12"
                class="text-center text-base"
              >
                <span class="d-inline-block">Sudah punya akun?</span>
                <RouterLink
                  class="text-primary ms-1 d-inline-block"
                  :to="{ name: 'login' }"
                >
                  Login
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
</style>

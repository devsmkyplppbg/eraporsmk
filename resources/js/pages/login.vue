<script setup>
import { useGenerateImageVariant } from "@core/composable/useGenerateImageVariant";
import authV2LoginIllustrationBorderedDark from "@images/pages/auth-v2-login-illustration-bordered-dark.png";
import authV2LoginIllustrationBorderedLight from "@images/pages/auth-v2-login-illustration-bordered-light.png";
import { default as authV2LoginIllustrationDark, default as authV2LoginIllustrationLight } from "@images/pages/bg_login.png";
import authV2MaskDark from "@images/pages/misc-mask-dark.png";
import authV2MaskLight from "@images/pages/misc-mask-light.png";
import { themeConfig } from "@themeConfig";
import { notifyUser } from '@/utils/notifyUser';
const authThemeImg = useGenerateImageVariant(
  authV2LoginIllustrationLight,
  authV2LoginIllustrationDark,
  authV2LoginIllustrationBorderedLight,
  authV2LoginIllustrationBorderedDark,
  true
);
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark);
definePage({
  meta: {
    layout: "blank",
    unauthenticatedOnly: true,
    title: 'Login',
  },
});
const refVForm = ref();
const form = ref({
  email: "",
  password: "",
  semester_id: "",
  remember: false,
});
const sso = ref({ enabled: false, label: 'Masuk dengan SSO' })
const route = useRoute();
const ability = useAbility();

const isPasswordVisible = ref(false);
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
    });

    const { accessToken, userData, sekolah, semester, userAbility, roles } = res;
    useCookie("userAbilityRules").value = userAbility;
    ability.update(userAbility);
    useCookie("userData").value = userData;
    useCookie("accessToken").value = accessToken;
    useCookie("sekolah").value = sekolah;
    useCookie("semester").value = semester;
    useCookie("roles").value = roles;
    useCookie("profilePhotoPath").value = userData.profile_photo_path;
    localStorage.removeItem('adminAsal'); // login biasa = buang sisa sesi "Masuk sebagai" yang basi
    sessionStorage.setItem('loginWelcome', JSON.stringify({ nama: userData.name, role: roles.join(', ') }))
    loadingButton.value = false
    // Muat ulang penuh: modul yang sudah dievaluasi sebelum login tidak boleh membawa state lama.
    await nextTick()
    window.location.replace(route.query.to ? String(route.query.to) : "/")
  } catch (err) {
    console.error(err);
  }
};

const onSubmit = () => {
  if (!form.value.email?.trim() || !form.value.password)
    return notifyUser('warning', 'Lengkapi formulir', 'Email dan password wajib diisi.');

  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) login();
  });
};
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
  await fetchData();
  if (route.query.sso_error) {
    const pesan = route.query.sso_message
      ? String(route.query.sso_message)
      : (pesanSso[String(route.query.sso_error)] || 'Gagal masuk dengan SSO.')
    notifyUser('error', 'Login SSO gagal', pesan)
  }
});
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
    console.error(error);
  }
}
</script>

<template>
  <div class="auth-logo login-brand d-none d-md-flex align-center gap-x-2">
    <img :src="themeConfig.app.logo" alt="" height="20" />
    <span class="auth-title">{{ themeConfig.app.title }}</span>
  </div>

  <VRow no-gutters class="auth-wrapper login-page bg-surface">
    <VCol md="6" lg="8" class="d-none d-md-flex">
      <div class="position-relative bg-background w-100 me-0">
        <div class="login-art d-flex align-center justify-center" style="padding-inline: 6.25rem">
          <VImg max-width="613" :src="bgLogin" class="auth-illustration mt-16 mb-2" v-if="bgLogin" />
          <VImg max-width="613" :src="authThemeImg" class="auth-illustration mt-16 mb-2" v-else />
        </div>

        <img class="auth-footer-mask flip-in-rtl" :src="authThemeMask" alt="" height="280" width="100" />
      </div>
    </VCol>

    <VCol cols="12" md="6" lg="4" class="auth-card-v2 d-flex align-center justify-center">
      <VCard flat :max-width="500" class="login-card w-100 px-1 px-sm-6">
        <VCardText class="login-heading text-center">
          <h1 class="mb-1">
            <img :src="themeConfig.app.logo" alt="" height="22" /> {{ themeConfig.app.title }}
          </h1>
          <p class="login-version">Versi {{ themeConfig.app.version }}</p>
          <p class="login-intro mb-0">Silahkan login untuk dapat mengakses Aplikasi</p>
        </VCardText>
        <VCardText>
          <VForm ref="refVForm" @submit.prevent="onSubmit">
            <VRow no-gutters class="login-fields">
              <VCol cols="12" class="login-credential">
                <AppTextField v-model="form.email" autofocus autocomplete="username"
                  label="Email/NUPTK/NISN" placeholder="Email/NUPTK/NISN" />
              </VCol>

              <VCol cols="12" class="login-credential">
                <AppTextField v-model="form.password" label="Password"
                  placeholder="············" :type="isPasswordVisible ? 'text' : 'password'" autocomplete="current-password"
                  :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible" />
              </VCol>
              <VCol cols="12">
                <AppSelect :items="data_semester" item-title="nama" item-value="semester_id" label="Tahun Pelajaran"
                  v-model="form.semester_id" placeholder="Select Item" />
                <div class="login-options d-flex align-center flex-wrap justify-space-between">
                  <VCheckbox v-model="form.remember" label="Simpan Login" />
                  <RouterLink class="text-primary" :to="{ name: 'lupa-password' }">
                    Lupa Password?
                  </RouterLink>
                </div>

                <div class="login-actions">
                  <VBtn prepend-icon="tabler-login" block type="submit" :loading="loadingButton" :disabled="loadingButton"> Login </VBtn>
                  <template v-if="sso.enabled">
                    <div class="login-divider d-flex align-center">
                      <VDivider class="flex-grow-1" />
                      <span class="text-body-2 text-medium-emphasis mx-4">atau</span>
                      <VDivider class="flex-grow-1" />
                    </div>
                    <VBtn block variant="flat" color="secondary" prepend-icon="tabler-fingerprint" @click="loginSso">
                      {{ sso.label }}
                    </VBtn>
                  </template>
                </div>
              </VCol>
              <VCol cols="12" class="text-center" v-if="allowRegister">
                <span>Pengguna Baru?</span>
                <RouterLink class="text-primary ms-1" :to="{ name: 'register' }">
                  Register Disini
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

html:has(.login-page) { overflow-y: auto; }
.login-brand .auth-title { font-size: 1.0625rem; line-height: 1.35; }

.login-page {
  --login-gap: clamp(0.5rem, calc(6dvh - 1.75rem), 1.5rem);

  .login-heading h1 { display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: clamp(1.25rem, 2vw, 1.5rem); line-height: 1.3; }
  .login-version { margin-block-end: 0.625rem; font-size: 0.8125rem; }
  .login-intro { font-size: 0.8125rem; line-height: 1.5; }
  .login-art { position: absolute; inset: 0; }
  .auth-illustration { max-block-size: calc(100% - 4.5rem); }
  .auth-footer-mask { max-block-size: 100%; }
  .login-card, .v-card-text { padding-block: var(--login-gap); }
  .login-fields { row-gap: var(--login-gap); }
  .login-options { margin-block: var(--login-gap); }
  .login-actions { display: grid; gap: var(--login-gap); }
}

@media (min-width: 40rem) and (max-height: 34rem) {
  .login-page {
    .login-heading { display: flex; align-items: baseline; justify-content: center; flex-wrap: wrap; column-gap: 0.5rem; }
    .login-heading p { margin: 0; }
    .login-heading p:last-child { flex-basis: 100%; }
    .login-fields { column-gap: 1rem; }
    .login-credential { flex: 1 1 calc(50% - 0.5rem); min-inline-size: 0; }
    .login-actions:has(.login-divider) { grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); align-items: center; }
    .login-divider .mx-4 { margin-inline: 0 !important; }
    .login-actions .v-btn { height: auto; min-height: var(--v-btn-height); white-space: normal; }
  }
}

.login-page a.text-primary {
  --v-theme-primary: var(--v-action-primary);
}

// Kotak centang digeser 6px ke kiri agar sejajar dengan tepi kiri kolom password.
.auth-card-v2 .v-checkbox .v-selection-control {
  margin-inline-start: -6px;
}
</style>

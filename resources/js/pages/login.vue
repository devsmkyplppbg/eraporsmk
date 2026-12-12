<script setup>
import { useGenerateImageVariant } from "@core/composable/useGenerateImageVariant";
import authV2LoginIllustrationBorderedDark from "@images/pages/auth-v2-login-illustration-bordered-dark.png";
import authV2LoginIllustrationBorderedLight from "@images/pages/auth-v2-login-illustration-bordered-light.png";
import { default as authV2LoginIllustrationDark, default as authV2LoginIllustrationLight } from "@images/pages/bg_login.png";
import AuthPageLayout from '@/components/AuthPageLayout.vue';
import { themeConfig } from "@themeConfig";
import { notifyUser } from '@/utils/notifyUser';
const authThemeImg = useGenerateImageVariant(
  authV2LoginIllustrationLight,
  authV2LoginIllustrationDark,
  authV2LoginIllustrationBorderedLight,
  authV2LoginIllustrationBorderedDark,
  true
);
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
  <AuthPageLayout class="login-page" :illustration="bgLogin || authThemeImg">
    <VCard flat class="login-card">
      <header class="login-heading">
        <div class="login-identity">
          <h1><img :src="themeConfig.app.logo" alt="" height="22">{{ themeConfig.app.title }}</h1>
          <span class="login-version">Versi {{ themeConfig.app.version }}</span>
        </div>
        <p class="login-intro">Silakan login untuk mengakses aplikasi.</p>
      </header>
      <VForm ref="refVForm" class="login-form" @submit.prevent="onSubmit">
        <div class="login-fields">
          <AppTextField v-model="form.email" autofocus autocomplete="username" label="Email/NUPTK/NISN" />
          <AppTextField v-model="form.password" label="Password" :type="isPasswordVisible ? 'text' : 'password'" autocomplete="current-password"
            :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'" @click:append-inner="isPasswordVisible = !isPasswordVisible" />
          <AppSelect v-model="form.semester_id" class="login-semester" :items="data_semester" item-title="nama" item-value="semester_id"
            label="Tahun Pelajaran" placeholder="Pilih tahun pelajaran" />
        </div>
        <div class="login-options">
          <VCheckbox v-model="form.remember" label="Simpan Login" />
          <RouterLink :to="{ name: 'lupa-password' }">Lupa Password?</RouterLink>
        </div>
        <div class="login-actions">
          <VBtn prepend-icon="tabler-login" block type="submit" :loading="loadingButton" :disabled="loadingButton">Login</VBtn>
          <template v-if="sso.enabled">
            <div class="login-divider"><VDivider /><span>atau</span><VDivider /></div>
            <VBtn block variant="flat" color="secondary" prepend-icon="tabler-fingerprint" @click="loginSso">{{ sso.label }}</VBtn>
          </template>
        </div>
        <p v-if="allowRegister" class="login-register">Pengguna baru? <RouterLink :to="{ name: 'register' }">Daftar di sini</RouterLink></p>
      </VForm>
    </VCard>
  </AuthPageLayout>
</template>

<style lang="scss">
.login-page {
  --field-gap: clamp(1rem, 3.5dvh, 1.75rem);
  --group-gap: clamp(1rem, 2.8dvh, 1.5rem);
  .login-card { inline-size: min(100%, 28rem); overflow: visible; }
  .login-heading { margin-block-end: clamp(1.5rem, 4dvh, 2.25rem); }
  .login-identity, .login-heading h1 { display: flex; align-items: center; gap: 0.625rem; }
  .login-identity { flex-wrap: wrap; gap: 0.25rem 0.875rem; }
  .login-heading h1 { margin: 0; font-size: clamp(1.25rem, 2vw, 1.5rem); line-height: 1.3; }
  .login-intro, .login-version, .login-register, .login-divider { color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity)); }
  .login-intro, .login-version { font-size: 0.8125rem; line-height: 1.5; }
  .login-intro { margin: 0.5rem 0 0; }
  .login-form, .login-fields, .login-actions { display: grid; min-inline-size: 0; }
  .login-form { gap: var(--group-gap); }
  .login-fields { gap: var(--field-gap) 1.25rem; }
  .login-fields > * { min-inline-size: 0; display: grid; align-content: start; row-gap: 0.25rem; }
  .login-fields .v-field__input { min-block-size: 2.75rem; }
  .login-options { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0 1rem; }
  .login-options .v-selection-control { margin-inline-start: -6px; }
  .login-options a, .login-options .v-selection-control, .login-actions .v-btn { min-block-size: 2.75rem; }
  .login-options a { display: inline-flex; align-items: center; }
  a { color: rgb(var(--v-action-primary)); text-underline-offset: 0.2em; }
  a:hover { text-decoration: underline; }
  :is(a, button):focus-visible { outline: 2px solid rgb(var(--v-action-primary)); outline-offset: 2px; }
  .login-actions { gap: 0.625rem; }
  .login-divider { display: flex; align-items: center; gap: 0.875rem; font-size: 0.8125rem; line-height: 1.25; }
  .login-register { margin: 0; text-align: center; font-size: 0.875rem; }
}
@media (max-height: 40rem) {
  .login-page { --group-gap: 0.625rem; }
  .login-page .login-heading { margin-block-end: 1.125rem; }
}
@media (min-width: 40rem) and (max-height: 34rem) {
  .login-page {
    .login-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .login-semester { grid-column: 1 / -1; }
    .login-actions:has(.login-divider) { grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); align-items: center; }
    .login-divider hr { display: none; }
    .login-actions .v-btn { height: auto; white-space: normal; }
  }
}
</style>

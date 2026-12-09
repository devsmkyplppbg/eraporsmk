<script setup>
import authIllustration from "@images/pages/bg_login.png";
import { themeConfig } from "@themeConfig";
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';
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
});
const route = useRoute();
const router = useRouter();
const ability = useAbility();

const errors = ref({
  email: undefined,
  password: undefined,
});

const isPasswordVisible = ref(false);
const role = ref([])
const namaUser = ref('')
const notify = () => {
  toast(
    `<strong>Selamat Datang ${namaUser.value}</strong>
    <br>Anda telah berhasil masuk sebagai <strong>${role.value}</strong>. Sekarang Anda dapat mulai berselancar di Aplikasi e-Rapor SMK!`, {
    closeOnClick: false,
    autoClose: 5000,
    position: toast.POSITION.TOP_RIGHT,
    dangerouslyHTMLString: true,
  });
}
const loadingButton = ref(false)
const login = async () => {
  loadingButton.value = true
  let authFailed = false
  try {
    const res = await $api("/auth/login", {
      method: "POST",
      body: {
        email: form.value.email,
        password: form.value.password,
        semester_id: form.value.semester_id,
      },
      onResponseError({ response }) {
        authFailed = true;
        errors.value = response._data.errors || {};
        const message = errors.value.password?.[0] || errors.value.email?.[0] || errors.value.username?.[0] || 'Email atau password salah.';
        toast.error(message, { position: toast.POSITION.TOP_RIGHT });
        loadingButton.value = false
      },
    });

    const { accessToken, userData, sekolah, semester, userAbility, roles } = res;
    namaUser.value = userData.name
    useCookie("userAbilityRules").value = userAbility;
    ability.update(userAbility);
    useCookie("userData").value = userData;
    useCookie("accessToken").value = accessToken;
    useCookie("sekolah").value = sekolah;
    useCookie("semester").value = semester;
    useCookie("roles").value = roles;
    useCookie("profilePhotoPath").value = userData.profile_photo_path;
    role.value = roles.join(', ')
    loadingButton.value = false
    await nextTick(() => {
      router.replace(route.query.to ? String(route.query.to) : "/").then(() => {
        notify()
      });
    });
  } catch (err) {
    if (!authFailed) {
      toast.error('Tidak dapat terhubung ke server. Coba lagi.', { position: toast.POSITION.TOP_RIGHT });
    }
    loadingButton.value = false;
  }
};

const ssoLogin = () => {
  window.location.href = `/sso/redirect?semester_id=${encodeURIComponent(form.value.semester_id || "")}`;
};

const consumeSso = async (key) => {
  loadingButton.value = true;
  try {
    const res = await $api(`/auth/sso/consume/${key}`);
    const { accessToken, userData, sekolah, semester, userAbility, roles } = res;
    namaUser.value = userData.name;
    useCookie("userAbilityRules").value = userAbility;
    ability.update(userAbility);
    useCookie("userData").value = userData;
    useCookie("accessToken").value = accessToken;
    useCookie("sekolah").value = sekolah;
    useCookie("semester").value = semester;
    useCookie("roles").value = roles;
    useCookie("profilePhotoPath").value = userData.profile_photo_path;
    await router.replace("/");
    notify();
  } catch (err) {
    console.error(err);
    toast("Login SSO gagal. Silakan coba lagi.", { position: toast.POSITION.TOP_RIGHT });
  } finally {
    loadingButton.value = false;
  }
};

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) login();
  });
};
const allowRegister = ref(false)
const data_semester = ref([])
const bgLogin = ref()
const loginIllustration = computed(() => bgLogin.value || authIllustration)
onMounted(async () => {
  await fetchData();
  if (route.query.sso) {
    await consumeSso(String(route.query.sso));
  } else if (route.query.sso_error) {
    toast("Login SSO gagal: akun SSO tidak terhubung ke akun e-Rapor.", { position: toast.POSITION.TOP_RIGHT });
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
  } catch (error) {
    console.error(error);
  }
}
</script>

<template>
  <main class="auth-shell">
    <section class="auth-showcase">
      <div class="auth-brand">
        <img class="auth-brand-logo" :src="themeConfig.app.logo" alt="e-Rapor SMK" />
        <div>
          <p class="auth-brand-name">{{ themeConfig.app.title }}</p>
          <p class="auth-brand-sub">SMK YPLP Perwira Purbalingga · Versi {{ themeConfig.app.version }}</p>
        </div>
      </div>

      <div class="auth-showcase-media">
        <img class="auth-illustration" :src="loginIllustration" alt="" />
      </div>
    </section>

    <section class="auth-panel">
      <div class="auth-form-inner">
        <header class="auth-heading">
          <h1>Masuk ke akun</h1>
          <p>Gunakan akun e-Rapor atau SSO sekolah.</p>
        </header>

        <VForm ref="refVForm" @submit.prevent="onSubmit">
          <AppTextField id="login-email" v-model="form.email" :error-messages="errors.email || errors.username"
            autofocus autocomplete="username" density="comfortable" label="Email / NUPTK / NISN"
            placeholder="nama@sekolah.sch.id" :rules="[requiredValidator]" class="mb-4" />

          <AppTextField id="login-password" v-model="form.password" :error-messages="errors.password" label="Password"
            placeholder="Masukkan password" density="comfortable" :type="isPasswordVisible ? 'text' : 'password'"
            autocomplete="current-password" :rules="[requiredValidator]" class="mb-4">
            <template #append-inner>
              <VBtn icon variant="text" size="small" :aria-label="isPasswordVisible ? 'Sembunyikan password' : 'Tampilkan password'"
                @click="isPasswordVisible = !isPasswordVisible">
                <VIcon :icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'" size="20" />
              </VBtn>
            </template>
          </AppTextField>

          <AppSelect id="login-semester" :items="data_semester" item-title="nama" item-value="semester_id"
            label="Tahun Pelajaran" aria-label="Tahun Pelajaran" density="comfortable" v-model="form.semester_id"
            placeholder="Pilih tahun pelajaran" class="mb-3" />

          <div class="login-options">
            <RouterLink class="auth-link" :to="{ name: 'lupa-password' }">
              Lupa password?
            </RouterLink>
          </div>

          <VBtn block type="submit" size="large" color="accent" class="auth-submit" :loading="loadingButton"
            :disabled="loadingButton">
            Masuk
          </VBtn>

          <div class="auth-divider"><span>atau</span></div>

          <VBtn block type="button" variant="outlined" size="large" color="accent" class="sso-btn" :disabled="loadingButton"
            @click.prevent="ssoLogin">
            <VIcon icon="ph-lock-key-duotone" class="me-2" size="20" />
            Masuk dengan SSO
          </VBtn>

          <div v-if="allowRegister" class="auth-register">
            Belum punya akun?
            <RouterLink class="auth-link ms-1" :to="{ name: 'register' }">Daftar di sini</RouterLink>
          </div>

          <p class="auth-help">Kendala masuk? Hubungi operator sekolah.</p>
        </VForm>
      </div>
    </section>
  </main>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth";
</style>

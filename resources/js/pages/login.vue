<script setup>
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
  remember: false,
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
  try {
    const res = await $api("/auth/login", {
      method: "POST",
      body: {
        email: form.value.email,
        password: form.value.password,
        semester_id: form.value.semester_id,
      },
      onResponseError({ response }) {
        errors.value = response._data.errors || {};
        toast.error(response._data.message || 'Email atau password salah.', { position: toast.POSITION.TOP_RIGHT });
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
    toast.error('Tidak dapat terhubung ke server. Coba lagi.', { position: toast.POSITION.TOP_RIGHT });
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
const sekolah = ref(0)
const data_semester = ref([])
const bgLogin = ref()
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
    <div class="auth-orb auth-orb-one" aria-hidden="true"></div>
    <div class="auth-orb auth-orb-two" aria-hidden="true"></div>

    <VCard flat class="auth-panel">
      <VCardText class="text-center pb-2">
        <div class="brand-line">
          <div class="brand-mark">
            <img :src="themeConfig.app.logo" alt="e-Rapor SMK" />
          </div>
          <h1 class="brand-title">{{ themeConfig.app.title }}</h1>
          <span class="brand-version">Versi {{ themeConfig.app.version }}</span>
        </div>
      </VCardText>

      <VCardText class="pt-4">
        <div class="auth-heading">
          <h2>Masuk ke akun Anda</h2>
          <p>Gunakan akun e-Rapor atau SSO sekolah.</p>
        </div>


        <VForm ref="refVForm" @submit.prevent="onSubmit">
          <AppTextField v-model="form.email" :error-messages="errors.email || errors.username" autofocus
            autocomplete="username" density="comfortable" label="Email / NUPTK / NISN"
            placeholder="nama@sekolah.sch.id" :rules="[requiredValidator]" class="mb-3" />

          <AppTextField v-model="form.password" :error-messages="errors.password" label="Password"
            placeholder="Masukkan password" density="comfortable"
            :type="isPasswordVisible ? 'text' : 'password'" autocomplete="current-password"
            :rules="[requiredValidator]" class="mb-3">
            <template #append-inner>
              <VBtn icon variant="text" size="small"
                :aria-label="isPasswordVisible ? 'Sembunyikan password' : 'Tampilkan password'"
                @click="isPasswordVisible = !isPasswordVisible">
                <VIcon :icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'" size="20" />
              </VBtn>
            </template>
          </AppTextField>

          <AppSelect :items="data_semester" item-title="nama" item-value="semester_id" label="Tahun Pelajaran"
            density="comfortable" v-model="form.semester_id" placeholder="Pilih tahun pelajaran" class="mb-1" />

          <div class="login-options">
            <VCheckbox v-model="form.remember" label="Ingat saya" density="compact" hide-details />
            <RouterLink class="text-primary text-body-2" :to="{ name: 'lupa-password' }">
              Lupa password?
            </RouterLink>
          </div>

          <VBtn block type="submit" size="large" :loading="loadingButton" :disabled="loadingButton">
            Masuk
          </VBtn>

          <div class="auth-divider"><span>atau</span></div>

          <VBtn block type="button" variant="outlined" size="large" class="sso-btn" :disabled="loadingButton"
            @click.prevent="ssoLogin">
            <VIcon icon="ph-lock-key-duotone" class="me-2" size="20" />
            Masuk dengan SSO
          </VBtn>

          <div v-if="allowRegister" class="auth-register">
            Belum punya akun?
            <RouterLink class="text-primary ms-1" :to="{ name: 'register' }">Daftar di sini</RouterLink>
          </div>
        </VForm>
      </VCardText>
    </VCard>

    <p class="auth-copyright">SMK YPLP Perwira Purbalingga</p>
  </main>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth";
</style>

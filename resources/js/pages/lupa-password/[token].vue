<script setup>
import AccountRecoveryPanel from '@/components/AccountRecoveryPanel.vue'
import { notifyUser } from '@/utils/notifyUser'

definePage({ meta: { layout: 'blank', public: true, title: 'Buat Kata Sandi Baru' } })

const route = useRoute()
const router = useRouter()
const recoveryForm = ref(null)
const account = shallowRef(null)
const linkState = ref('loading')
const password = ref('')
const confirmation = ref('')
const showPassword = ref(false)
const showConfirmation = ref(false)
const errors = ref({})
const busy = ref(false)
const filled = computed(() => Boolean(password.value?.trim() && confirmation.value?.trim()))

async function loadAccount(token) {
  linkState.value = 'loading'
  account.value = null
  password.value = confirmation.value = ''
  errors.value = {}
  try {
    const data = await $api('/auth/get-email', { method: 'POST', body: { token } })
    if (token !== route.params.token) return
    if (data?.token === token && data.email) {
      account.value = data
      linkState.value = 'ready'
    } else {
      linkState.value = 'invalid'
    }
  } catch {
    if (token === route.params.token) linkState.value = 'failed'
  }
}
watch(() => route.params.token, loadAccount, { immediate: true })

async function savePassword() {
  if (busy.value || !filled.value || linkState.value !== 'ready' || account.value?.token !== route.params.token) return
  busy.value = true
  errors.value = {}
  try {
    if (!(await recoveryForm.value.validate()).valid) return

    const data = await $api('/auth/reset-password', { method: 'POST', body: {
      email: account.value.email, token: account.value.token, password: password.value, password_confirmation: confirmation.value,
    } })

    if (data.error) {
      linkState.value = 'invalid'
      
      return
    }
    if (data.error !== false || data.color !== 'success') {
      notifyUser('error', 'Pembaruan belum terkonfirmasi', 'Respons server tidak dapat dibaca. Coba login atau minta tautan baru.')
      
      return
    }
    await router.replace({ name: 'login' })
    notifyUser('success', 'Kata sandi diperbarui', 'Silakan login menggunakan kata sandi baru.')
  } catch (error) {
    errors.value = error.data?.errors ?? {}
    if (!Object.keys(errors.value).length) notifyUser('error', 'Kata sandi belum disimpan', 'Periksa koneksi Anda, lalu coba lagi.')
  } finally {
    busy.value = false
  }
}
</script>

<template>
  <AccountRecoveryPanel
    title="Buat kata sandi baru"
    description="Gunakan minimal 6 karakter untuk kata sandi akun e-Rapor Anda."
  >
    <p
      v-if="linkState === 'loading'"
      role="status"
    >
      Memeriksa tautan pemulihan…
    </p>
    <div v-else-if="linkState === 'invalid'">
      <p
        role="alert"
        class="mb-3"
      >
        Tautan ini tidak berlaku atau sudah digunakan.
      </p>
      <VBtn
        :to="{ name: 'lupa-password' }"
        prepend-icon="tabler-mail"
      >
        Minta tautan baru
      </VBtn>
    </div>
    <div v-else-if="linkState === 'failed'">
      <p
        role="alert"
        class="mb-3"
      >
        Tautan belum dapat diperiksa. Periksa koneksi Anda.
      </p>
      <VBtn
        variant="outlined"
        @click="loadAccount(route.params.token)"
      >
        Coba lagi
      </VBtn>
    </div>
    <VForm
      v-else
      ref="recoveryForm"
      validate-on="submit"
      @submit.prevent="savePassword"
    >
      <AppTextField
        :model-value="account.email"
        label="Email akun"
        type="email"
        readonly
        autocomplete="username"
        :error-messages="errors.email"
      />
      <AppTextField
        v-model="password"
        label="Kata sandi baru"
        :type="showPassword ? 'text' : 'password'"
        autocomplete="new-password"
        :append-inner-icon="showPassword ? 'tabler-eye-off' : 'tabler-eye'"
        :error-messages="errors.password"
        aria-required="true"
        :rules="[v => !v || v.length >= 6 || 'Gunakan minimal 6 karakter.']"
        @click:append-inner="showPassword = !showPassword"
        @update:model-value="errors.password = undefined"
      />
      <AppTextField
        v-model="confirmation"
        label="Konfirmasi kata sandi baru"
        :type="showConfirmation ? 'text' : 'password'"
        autocomplete="new-password"
        :append-inner-icon="showConfirmation ? 'tabler-eye-off' : 'tabler-eye'"
        :error-messages="errors.password_confirmation"
        aria-required="true"
        :rules="[v => !v || confirmedValidator(v, password)]"
        @click:append-inner="showConfirmation = !showConfirmation"
        @update:model-value="errors.password_confirmation = undefined"
      />
      <VBtn
        block
        type="submit"
        prepend-icon="tabler-device-floppy"
        :loading="busy"
        :disabled="busy || !filled"
      >
        Simpan kata sandi
      </VBtn>
    </VForm>
  </AccountRecoveryPanel>
</template>

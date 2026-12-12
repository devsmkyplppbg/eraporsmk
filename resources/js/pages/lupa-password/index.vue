<script setup>
import AccountRecoveryPanel from '@/components/AccountRecoveryPanel.vue'
import { notifyUser } from '@/utils/notifyUser'

definePage({ meta: { layout: 'blank', public: true, title: 'Lupa Password' } })

const email = ref('')
const emailErrors = ref([])
const sentTo = ref('')
const busy = ref(false)
const recoveryForm = ref(null)

async function sendLink() {
  if (busy.value) return
  busy.value = true
  emailErrors.value = []
  try {
    const { valid } = await recoveryForm.value.validate()
    if (!valid) return
    const address = email.value.trim()
    await $api('/auth/reset-password', { method: 'POST', body: { email: address } })
    sentTo.value = address
    notifyUser('success', 'Tautan terkirim', 'Periksa kotak masuk atau folder spam Anda.')
  } catch (error) {
    emailErrors.value = error.data?.errors?.email ?? ['Tautan belum terkirim. Periksa koneksi Anda dan coba lagi.']
  } finally {
    busy.value = false
  }
}
</script>

<template>
  <AccountRecoveryPanel :title="sentTo ? 'Periksa email Anda' : 'Lupa kata sandi?'"
    :description="sentTo ? `Tautan untuk mengatur ulang kata sandi telah dikirim ke ${sentTo}.` : 'Masukkan email yang terdaftar di e-Rapor. Kami akan mengirimkan tautan untuk membuat kata sandi baru.'"
    :icon="sentTo ? 'tabler-mail-opened' : 'tabler-key'">
    <VForm v-if="!sentTo" ref="recoveryForm" @submit.prevent="sendLink">
      <AppTextField v-model="email" type="email" label="Email akun" autocomplete="email" autofocus
        :rules="[requiredValidator, emailValidator]" :error-messages="emailErrors" @update:model-value="emailErrors = []" />
      <VBtn block type="submit" prepend-icon="tabler-send" :loading="busy" :disabled="busy">Kirim tautan reset</VBtn>
    </VForm>
    <VBtn v-else variant="text" @click="sentTo = ''; email = ''">Gunakan email lain</VBtn>
  </AccountRecoveryPanel>
</template>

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
  const address = email.value?.trim()
  if (busy.value || !address) return
  busy.value = true
  emailErrors.value = []
  try {
    const { valid } = await recoveryForm.value.validate()
    if (!valid) return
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
  <AccountRecoveryPanel
    :title="sentTo ? 'Periksa email Anda' : 'Lupa Password'"
    :description="sentTo ? `Tautan pemulihan dikirim ke ${sentTo}.` : ''"
  >
    <VForm
      v-if="!sentTo"
      ref="recoveryForm"
      validate-on="submit"
      @submit.prevent="sendLink"
    >
      <AppTextField
        v-model.trim="email"
        type="email"
        label="Email akun"
        prepend-inner-icon="tabler-mail"
        autocomplete="email"
        aria-required="true"
        :rules="[emailValidator]"
        :error-messages="emailErrors"
        @update:model-value="emailErrors = []"
      />
      <VBtn
        block
        type="submit"
        prepend-icon="tabler-send"
        :loading="busy"
        :disabled="busy || !email?.trim()"
      >
        Kirim tautan pemulihan
      </VBtn>
    </VForm>
    <VBtn
      v-else
      variant="text"
      @click="sentTo = ''; email = ''"
    >
      Gunakan email lain
    </VBtn>
  </AccountRecoveryPanel>
</template>
